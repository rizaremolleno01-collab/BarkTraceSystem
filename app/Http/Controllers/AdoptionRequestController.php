<?php

namespace App\Http\Controllers;

use App\Models\AdoptionRequest;
use App\Models\Dog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdoptionRequestController extends Controller
{
    public function mine(Request $request): View
    {
        $requests = AdoptionRequest::with('dog')
            ->where('user_id', $request->user()->userid)
            ->latest()
            ->paginate(15);

        return view('adoptions.mine', compact('requests'));
    }

    public function store(Request $request, Dog $dog): RedirectResponse
    {
        $validated = $request->validate([
            'applicant_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'contact_number' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:2000'],
            'reason' => ['required', 'string', 'max:5000'],
        ]);

        $result = DB::transaction(function () use ($request, $dog, $validated): string {
            $lockedDog = Dog::query()->lockForUpdate()->findOrFail($dog->getKey());

            if ($lockedDog->status !== 1 || $lockedDog->dog_status !== 'available') {
                return 'unavailable';
            }

            $hasActiveRequest = AdoptionRequest::where('user_id', $request->user()->userid)
                ->where('dog_id', $lockedDog->id)
                ->whereIn('status', [
                    AdoptionRequest::STATUS_PENDING,
                    AdoptionRequest::STATUS_APPROVED,
                ])
                ->exists();

            if ($hasActiveRequest) {
                return 'duplicate';
            }

            $request->user()->adoptionRequests()->create($validated + [
                'dog_id' => $lockedDog->id,
                'status' => AdoptionRequest::STATUS_PENDING,
            ]);

            return 'created';
        });

        if ($result === 'unavailable') {
            return back()->with('danger', 'This dog is no longer available for adoption.');
        }

        if ($result === 'duplicate') {
            return back()->with('danger', 'You already have an active application for this dog.');
        }

        return redirect()->route('adoptions.mine')->with('success', 'Your adoption application has been submitted.');
    }

    public function adminIndex(): View
    {
        $requests = AdoptionRequest::with(['dog', 'user'])
            ->latest()
            ->paginate(20);

        return view('adoptions.admin-index', compact('requests'));
    }

    public function approve(AdoptionRequest $adoptionRequest): RedirectResponse
    {
        $approved = DB::transaction(function () use ($adoptionRequest): bool {
            $dog = Dog::query()->lockForUpdate()->findOrFail($adoptionRequest->dog_id);
            $lockedRequest = AdoptionRequest::query()
                ->lockForUpdate()
                ->findOrFail($adoptionRequest->id);

            if ($lockedRequest->dog_id !== $dog->id
                || $lockedRequest->status !== AdoptionRequest::STATUS_PENDING
                || $dog->status !== 1
                || $dog->dog_status !== 'available') {
                return false;
            }

            $lockedRequest->update(['status' => AdoptionRequest::STATUS_APPROVED]);
            AdoptionRequest::where('dog_id', $dog->id)
                ->where('id', '!=', $lockedRequest->id)
                ->where('status', AdoptionRequest::STATUS_PENDING)
                ->update(['status' => AdoptionRequest::STATUS_REJECTED]);
            $dog->update(['dog_status' => 'adopted']);

            return true;
        });

        if (!$approved) {
            return back()->with('danger', 'This request can no longer be approved.');
        }

        return back()->with('success', 'Application approved. The dog is now marked as adopted.');
    }

    public function reject(AdoptionRequest $adoptionRequest): RedirectResponse
    {
        $rejected = DB::transaction(function () use ($adoptionRequest): bool {
            $lockedRequest = AdoptionRequest::query()
                ->lockForUpdate()
                ->findOrFail($adoptionRequest->id);

            if ($lockedRequest->status !== AdoptionRequest::STATUS_PENDING) {
                return false;
            }

            $lockedRequest->update(['status' => AdoptionRequest::STATUS_REJECTED]);

            return true;
        });

        if (!$rejected) {
            return back()->with('danger', 'Only pending applications can be rejected.');
        }

        return back()->with('success', 'Application rejected.');
    }

    public function records(): View
    {
        $requests = AdoptionRequest::with(['dog', 'user'])
            ->where('status', AdoptionRequest::STATUS_APPROVED)
            ->latest()
            ->paginate(20);

        return view('adoptions.records', compact('requests'));
    }
}