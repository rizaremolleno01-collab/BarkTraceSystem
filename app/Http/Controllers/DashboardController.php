<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Dog;
use App\Models\AdoptionRequest;
use App\Models\ImpoundRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalDogs = Dog::where('status', 1)->count();
        $impoundedDogs = Dog::where('status', 1)->where('dog_status', 'impounded')->count();
        $availableDogs = Dog::where('status', 1)->where('dog_status', 'available')->count();
        $adoptedDogs = Dog::where('status', 1)->where('dog_status', 'adopted')->count();
        $pendingRequests = AdoptionRequest::where('status', AdoptionRequest::STATUS_PENDING)->count();
        $totalUsers = User::where('role', 'user')->count();

        return view('Admin.dashboard', compact(
            'totalDogs',
            'impoundedDogs',
            'availableDogs',
            'adoptedDogs',
            'pendingRequests',
            'totalUsers',
        ));
    }

    public function reports(Request $request): View
    {
        return view('Admin.reports', $this->reportData($request));
    }

    public function downloadReport(Request $request): Response
    {
        $reportData = $this->reportData($request);
        $filename = sprintf(
            'barktrace-%s-report-%s.pdf',
            $reportData['period'],
            $reportData['selectedDate'],
        );

        return Pdf::loadView('Admin.reports-pdf', $reportData)
            ->setPaper('a4')
            ->download($filename);
    }

    /**
     * @return array{
     *     period: string,
     *     selectedDate: string,
     *     reportTitle: string,
     *     dateRangeLabel: string,
     *     totalDogsAdded: int,
     *     totalImpoundRecords: int,
     *     totalApplications: int,
     *     pendingApplications: int,
     *     approvedApplications: int,
     *     rejectedApplications: int
     * }
     */
    private function reportData(Request $request): array
    {
        $validated = $request->validate([
            'period' => ['nullable', 'in:week,month'],
            'date' => ['nullable', 'date'],
        ]);

        $period = $validated['period'] ?? 'month';
        $date = CarbonImmutable::parse($validated['date'] ?? now()->toDateString());
        $periodStart = $period === 'week' ? $date->startOfWeek() : $date->startOfMonth();
        $periodEnd = $period === 'week' ? $date->endOfWeek() : $date->endOfMonth();
        $createdAtRange = [$periodStart->startOfDay(), $periodEnd->endOfDay()];

        $totalDogsAdded = Dog::query()
            ->whereBetween('created_at', $createdAtRange)
            ->count();
        $totalImpoundRecords = ImpoundRecord::query()
            ->whereBetween('date_impounded', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->count();
        $applicationsByStatus = AdoptionRequest::query()
            ->whereBetween('created_at', $createdAtRange)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalApplications = (int) $applicationsByStatus->sum();
        $pendingApplications = (int) $applicationsByStatus->get(AdoptionRequest::STATUS_PENDING, 0);
        $approvedApplications = (int) $applicationsByStatus->get(AdoptionRequest::STATUS_APPROVED, 0);
        $rejectedApplications = (int) $applicationsByStatus->get(AdoptionRequest::STATUS_REJECTED, 0);
        $reportTitle = $period === 'week' ? 'Weekly Summary' : 'Monthly Summary';
        $dateRangeLabel = $periodStart->format('F d, Y') . ' – ' . $periodEnd->format('F d, Y');
        $selectedDate = $date->toDateString();

        return compact(
            'period',
            'selectedDate',
            'reportTitle',
            'dateRangeLabel',
            'totalDogsAdded',
            'totalImpoundRecords',
            'totalApplications',
            'pendingApplications',
            'approvedApplications',
            'rejectedApplications',
        );
    }

    public function home(): View|RedirectResponse
    {
        $user = auth()->user();

        if ($user === null) {
            return redirect()->route('home');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $dogs = Dog::where('status', 1)
            ->where('dog_status', 'available')
            ->latest()
            ->limit(6)
            ->get();

        return view('home', compact('dogs'));
    }
}
