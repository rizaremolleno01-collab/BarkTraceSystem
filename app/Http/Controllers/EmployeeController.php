<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display the list of employees (visible ONLY to admin).
     */
    public function index(Request $request)
    {
        $query = User::with(['studentEmployee.department'])
            ->where('usertype', 'employee');

        // Filter by Department
        if ($request->filled('department_id')) {
            $query->whereHas('studentEmployee', function ($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        // Filter by Status (1 = Active, 0 = Inactive)
        if ($request->filled('status') && in_array($request->status, ['0', '1'])) {
            $query->where('status', (int)$request->status);
        }

        // Search by keyword (name, employee id, username)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                  ->orWhereHas('studentEmployee', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%")
                         ->orWhere('middlename', 'like', "%{$search}%")
                         ->orWhere('student_id', 'like', "%{$search}%");
                  });
            });
        }

        $employees = $query->orderBy('userid', 'desc')->get();
        $departments = Department::orderBy('department_id', 'asc')->get();

        $totalEmployees = User::where('usertype', 'employee')->count();
        $activeEmployees = User::where('usertype', 'employee')->where('status', 1)->count();
        $inactiveEmployees = User::where('usertype', 'employee')->where('status', 0)->count();

        return view('employees.index', compact(
            'employees',
            'departments',
            'totalEmployees',
            'activeEmployees',
            'inactiveEmployees'
        ));
    }
}
