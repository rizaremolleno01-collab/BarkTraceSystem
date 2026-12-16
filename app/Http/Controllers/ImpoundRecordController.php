<?php

namespace App\Http\Controllers;

use App\Models\Dog;
use App\Models\AdoptionRequest;
use App\Models\ImpoundRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ImpoundRecordController extends Controller
{
    public function index(): View
    {
        $records = ImpoundRecord::with('dog')->latest('date_impounded')->paginate(20);

        return view('impounds.index', compact('records'));
    }

    public function create(): View
    {
        $dogs = Dog::where('status', 1)->orderBy('dog_name')->get();

        return view('impounds.create', compact('dogs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        DB::transaction(function () use ($validated): void {
            if ($validated['dog_id']) {
                $dog = Dog::query()->lockForUpdate()->findOrFail($validated['dog_id']);

                if ($dog->dog_status === 'adopted') {
                    throw ValidationException::withMessages([
                        'dog_id' => 'An adopted dog cannot be impounded again.',
                    ]);
                }

                $validated['dog_name'] = $dog->dog_name ?: $validated['dog_name'];
            }

            $record = ImpoundRecord::create($validated);

            if ($record->dog_id) {
                $dog->update([
                    'date_impounded' => $record->date_impounded,
                    'location_found' => $record->location_found,
                    'capture_location' => $record->location_found,
                    'apprehension_date' => $record->date_impounded,
                    'dog_status' => 'impounded',
                ]);
                AdoptionRequest::where('dog_id', $dog->id)
                    ->where('status', AdoptionRequest::STATUS_PENDING)
                    ->update(['status' => AdoptionRequest::STATUS_REJECTED]);
            }
        });

        return redirect()->route('impounds.index')->with('success', 'Impound record added.');
    }

    public function edit(ImpoundRecord $impoundRecord): View
    {
        $dogs = Dog::where('status', 1)->orderBy('dog_name')->get();
        $record = $impoundRecord;

        return view('impounds.edit', compact('record', 'dogs'));
    }

    public function update(Request $request, ImpoundRecord $impoundRecord): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        DB::transaction(function () use ($impoundRecord, $validated): void {
            if ($validated['dog_id']) {
                $dog = Dog::query()->lockForUpdate()->findOrFail($validated['dog_id']);

                if ($dog->dog_status === 'adopted') {
                    throw ValidationException::withMessages([
                        'dog_id' => 'An adopted dog cannot be impounded again.',
                    ]);
                }

                $validated['dog_name'] = $dog->dog_name ?: $validated['dog_name'];
            }

            $impoundRecord->update($validated);

            if ($impoundRecord->dog_id) {
                $dog->update([
                    'date_impounded' => $impoundRecord->date_impounded,
                    'location_found' => $impoundRecord->location_found,
                    'capture_location' => $impoundRecord->location_found,
                    'apprehension_date' => $impoundRecord->date_impounded,
                    'dog_status' => 'impounded',
                ]);
                AdoptionRequest::where('dog_id', $dog->id)
                    ->where('status', AdoptionRequest::STATUS_PENDING)
                    ->update(['status' => AdoptionRequest::STATUS_REJECTED]);
            }
        });

        return redirect()->route('impounds.index')->with('success', 'Impound record updated.');
    }

    public function destroy(ImpoundRecord $impoundRecord): RedirectResponse
    {
        $impoundRecord->delete();

        return redirect()->route('impounds.index')->with('success', 'Impound record deleted.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'dog_id' => ['nullable', 'integer', 'exists:dogs,id'],
            'dog_name' => ['required', 'string', 'max:255'],
            'date_impounded' => ['required', 'date'],
            'location_found' => ['required', 'string', 'max:255'],
            'reason_for_impoundment' => ['required', 'string', 'max:5000'],
            'remarks' => ['nullable', 'string', 'max:5000'],
        ];
    }
}