<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\StudentEmployee;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        $users = User::with(['studentEmployee.department'])
            ->where('status', 1)
            ->latest('userid')
            ->paginate(20);

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        $departments = Department::orderBy('department_id')->get();

        return view('users.create', compact('departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(true));
        $role = $validated['role'] ?? (($validated['usertype'] ?? null) === 'admin' ? 'admin' : 'user');
        $userType = $this->userType($validated['usertype'] ?? null, $role);

        $user = User::create([
            'username' => $validated['username'],
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => $role,
            'usertype' => $userType,
            'status' => 1,
        ]);

        $this->saveStudentEmployee($user, $validated);

        return redirect()->route('users.index')->with('success', 'User account added.');
    }

    public function edit(int $userid): View
    {
        $user = User::with('studentEmployee')->findOrFail($userid);
        $departments = Department::orderBy('department_id')->get();

        return view('users.edit', compact('user', 'departments'));
    }

    public function update(Request $request, int $userid): RedirectResponse
    {
        $user = User::findOrFail($userid);
        $validated = $request->validate($this->rules(false, $user));
        $role = $validated['role'] ?? (($validated['usertype'] ?? null) === 'admin' ? 'admin' : $user->role);

        if ((int) $user->userid === (int) Auth::id() && $role !== 'admin') {
            return back()->with('danger', 'You cannot remove administrator access from your own account.');
        }

        $userType = $this->userType($validated['usertype'] ?? $user->usertype, $role);
        $attributes = [
            'username' => $validated['username'],
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'role' => $role,
            'usertype' => $userType,
        ];

        if (!empty($validated['password'])) {
            $attributes['password'] = Hash::make($validated['password']);
        }

        $user->update($attributes);
        $this->saveStudentEmployee($user, $validated);

        return redirect()->route('users.index')->with('success', 'User account updated.');
    }

    public function destroy(int $userid): RedirectResponse
    {
        $user = User::findOrFail($userid);

        if ((int) $user->userid === (int) Auth::id()) {
            return back()->with('danger', 'You cannot delete your own account.');
        }

        if ($user->adoptionRequests()->exists()) {
            return back()->with('danger', 'Users with adoption history cannot be deleted. Deactivate the account instead.');
        }

        if ($user->isAdmin() && User::where('status', 1)->where(function ($query): void {
            $query->where('role', 'admin')->orWhere('usertype', 'admin');
        })->count() <= 1) {
            return back()->with('danger', 'The last active administrator cannot be deleted.');
        }

        DB::transaction(function () use ($user): void {
            $user->studentEmployee()->delete();
            $user->delete();
        });

        return redirect()->route('users.index')->with('success', 'User account deleted.');
    }

    public function remove(int $userid): RedirectResponse
    {
        $user = User::findOrFail($userid);

        if ((int) $user->userid === (int) Auth::id()) {
            return back()->with('danger', 'You cannot deactivate your own account.');
        }

        if ($user->isAdmin() && User::where('status', 1)->where(function ($query): void {
            $query->where('role', 'admin')->orWhere('usertype', 'admin');
        })->count() <= 1) {
            return back()->with('danger', 'The last active administrator cannot be deactivated.');
        }

        $user->update(['status' => 0]);

        return redirect()->route('users.index')->with('success', 'User account deactivated.');
    }

    public function archived(): View
    {
        $users = User::with(['studentEmployee.department'])
            ->where('status', 0)
            ->latest('userid')
            ->paginate(20);

        return view('users.archived', compact('users'));
    }

    public function restore(int $userid): RedirectResponse
    {
        User::findOrFail($userid)->update(['status' => 1]);

        return redirect()->route('users.archived')->with('success', 'User account activated.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(bool $creating, ?User $user = null): array
    {
        $usernameRule = 'unique:users,username';
        $emailRule = 'unique:users,email';

        if ($user) {
            $usernameRule .= ',' . $user->userid . ',userid';
            $emailRule .= ',' . $user->userid . ',userid';
        }

        return [
            'username' => ['required', 'string', 'max:255', $usernameRule],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', $emailRule],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:2000'],
            'password' => $creating
                ? ['required', 'string', 'min:8']
                : ['nullable', 'string', 'min:8'],
            'role' => ['nullable', 'in:user,admin'],
            'usertype' => ['nullable', 'in:student,employee,admin'],
            'student_id' => ['nullable', 'required_with:department_id,last_name', 'string', 'max:255', 'unique:student_employees,student_id,' . ($user?->studentEmployee?->id ?? 'NULL') . ',id'],
            'last_name' => ['nullable', 'required_with:student_id,department_id', 'string', 'max:255'],
            'middlename' => ['nullable', 'string', 'max:255'],
            'department_id' => ['nullable', 'required_with:student_id,last_name', 'exists:departments,id'],
        ];
    }

    /**
     * @param array<string, mixed> $validated
     */
    private function saveStudentEmployee(User $user, array $validated): void
    {
        if (empty($validated['student_id']) || empty($validated['department_id']) || empty($validated['last_name'])) {
            return;
        }

        StudentEmployee::updateOrCreate(
            ['userid' => $user->userid],
            [
                'student_id' => $validated['student_id'],
                'name' => $validated['name'],
                'last_name' => $validated['last_name'],
                'middlename' => $validated['middlename'] ?? null,
                'department_id' => $validated['department_id'],
            ]
        );
    }

    private function userType(?string $requestedType, string $role): string
    {
        if ($role === 'admin') {
            return 'admin';
        }

        return in_array($requestedType, ['student', 'employee'], true) ? $requestedType : 'student';
    }
}
