<?php

namespace App\Http\Controllers;

use App\Models\Dog;
use App\Models\AdoptionRequest;
use App\Services\DogQrCodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DogController extends Controller
{
    public function welcome(): View|RedirectResponse
    {
        $user = auth()->user();

        if ($user !== null) {
            return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'user.home');
        }

        $featuredDogs = Dog::where('status', 1)
            ->where('dog_status', 'available')
            ->latest()
            ->limit(3)
            ->get();
        $availableDogCount = Dog::where('status', 1)
            ->where('dog_status', 'available')
            ->count();

        return view('welcome', compact('featuredDogs', 'availableDogCount'));
    }

    public function index(): View
    {
        $dogs = Dog::where('status', 1)->latest()->paginate(15);

        return view('dogs.index', compact('dogs'));
    }

    public function available(): View
    {
        $dogs = Dog::where('status', 1)
            ->where('dog_status', 'available')
            ->latest()
            ->paginate(12);

        return view('dogs.available', compact('dogs'));
    }

    public function showAvailable(Dog $dog): View
    {
        abort_unless($dog->status === 1 && $dog->dog_status === 'available', 404);

        return view('dogs.show', compact('dog'));
    }

    public function create(): View
    {
        return view('dogs.create');
    }

    public function qrCode(Dog $dog, DogQrCodeGenerator $qrCodeGenerator): Response
    {
        return response(
            $qrCodeGenerator->generate(route('dogs.edit', $dog->id)),
            200,
            ['Content-Type' => 'image/svg+xml'],
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->dogRules());
        $imagePath = $this->storeDogImage($request);

        Dog::create($this->dogAttributes($validated, $imagePath) + [
            'qr_code' => 'BT-' . Str::upper(Str::random(12)),
            'status' => 1,
        ]);

        return redirect()->route('dogs.index')->with('success', 'Dog record added and its QR code is ready.');
    }

    public function edit(int $id): View
    {
        $dog = Dog::findOrFail($id);

        return view('dogs.edit', compact('dog'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $dog = Dog::findOrFail($id);
        $validated = $request->validate($this->dogRules());
        $attributes = $this->dogAttributes($validated);

        $newImagePath = $this->storeDogImage($request);

        if ($newImagePath !== null) {
            $attributes['image'] = $newImagePath;
        }

        $oldImage = $dog->image;

        DB::transaction(function () use ($dog, $attributes): void {
            $lockedDog = Dog::query()->lockForUpdate()->findOrFail($dog->id);

            if ($lockedDog->dog_status === 'adopted'
                && $attributes['dog_status'] !== 'adopted'
                && $lockedDog->adoptionRequests()->where('status', AdoptionRequest::STATUS_APPROVED)->exists()) {
                throw ValidationException::withMessages([
                    'dog_status' => 'A dog with an approved adoption record cannot be marked available again.',
                ]);
            }

            $lockedDog->update($attributes);

            if ($attributes['dog_status'] !== 'available') {
                AdoptionRequest::where('dog_id', $lockedDog->id)
                    ->where('status', AdoptionRequest::STATUS_PENDING)
                    ->update(['status' => AdoptionRequest::STATUS_REJECTED]);
            }
        });

        if ($request->hasFile('image') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('dogs.index')->with('success', 'Dog record updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $dog = Dog::findOrFail($id);

        if ($dog->adoptionRequests()->exists()) {
            return back()->with('danger', 'Dogs with adoption history cannot be deleted.');
        }

        $image = $dog->image;
        $dog->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('dogs.index')->with('success', 'Dog record deleted.');
    }

    public function remove(int $id): RedirectResponse
    {
        DB::transaction(function () use ($id): void {
            $dog = Dog::query()->lockForUpdate()->findOrFail($id);
            $dog->update(['status' => 0]);

            AdoptionRequest::where('dog_id', $dog->id)
                ->where('status', AdoptionRequest::STATUS_PENDING)
                ->update(['status' => AdoptionRequest::STATUS_REJECTED]);
        });

        return redirect()->route('dogs.index')->with('success', 'Dog record archived.');
    }

    public function archived(): View
    {
        $inactiveDogs = Dog::where('status', 0)->latest()->paginate(15);

        return view('dogs.archived', compact('inactiveDogs'));
    }

    public function restore(int $id): RedirectResponse
    {
        Dog::findOrFail($id)->update(['status' => 1]);

        return redirect()->route('dogs.index')->with('success', 'Dog record restored.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function dogRules(): array
    {
        return [
            'dog_name' => ['required', 'string', 'max:255'],
            'breed' => ['required', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:0', 'max:100'],
            'gender' => ['required', 'in:Male,Female,Unknown'],
            'color' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:25600'],
            'date_impounded' => ['required', 'date'],
            'location_found' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'dog_status' => ['required', 'in:impounded,available,adopted'],
        ];
    }

    private function storeDogImage(Request $request): ?string
    {
        $image = $request->file('image');

        if ($image === null) {
            return null;
        }

        $imagePath = $image->store('dogs', 'public');

        if (!is_string($imagePath)) {
            throw ValidationException::withMessages([
                'image' => 'The dog image could not be saved. Please try again.',
            ]);
        }

        return $imagePath;
    }

    /**
     * @param array<string, mixed> $validated
     * @return array<string, mixed>
     */
    private function dogAttributes(array $validated, ?string $imagePath = null): array
    {
        $dateImpounded = $validated['date_impounded'];
        $locationFound = $validated['location_found'];

        $attributes = [
            'dog_name' => $validated['dog_name'],
            'breed' => $validated['breed'],
            'age' => $validated['age'] ?? null,
            'gender' => $validated['gender'],
            'color' => $validated['color'],
            'date_impounded' => $dateImpounded,
            'location_found' => $locationFound,
            'description' => $validated['description'] ?? null,
            'dog_status' => $validated['dog_status'],
            'capture_location' => $locationFound,
            'apprehension_date' => $dateImpounded,
        ];

        if ($imagePath !== null) {
            $attributes['image'] = $imagePath;
        }

        return $attributes;
    }
}
