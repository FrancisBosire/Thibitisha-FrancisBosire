<?php

namespace App\Http\Controllers;

use App\Models\Practitioner;
use App\Models\VerificationLog;
use Illuminate\Support\Facades\DB;
use illuminate\support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // General Practitioners = speciality_id is NULL
        $generalPractitioners = Practitioner::whereHas('speciality', function ($query) {
            $query->where('name', '=', 'UNKNOWN');
        })
            ->whereHas('status', function ($query) {
                $query->where('name', 'ACTIVE');
            })
            ->count();

        // Specialist Practitioners = speciality_id is NOT NULL
        $specialistPractitioners = Practitioner::whereHas('speciality', function ($query) {
            $query->where('name', '!=', 'UNKNOWN');
        })
            ->whereHas('status', function ($query) {
                $query->where('name', 'ACTIVE');
            })
            ->count();

        //successful verifications
        $successfulVerifications = VerificationLog::where('is_valid', true)->count();
        //failed verifications
        $failedVerifications = VerificationLog::where('is_valid', false)->count();

        //practitioner distribution by status
        $practitionerDistributionByStatus = Practitioner::with('status')->select('status_id', DB::raw('count(*) as count'))->groupBy('status_id')->with('status')->get();

        $practitionerDistributionByStatus = $practitionerDistributionByStatus
            ->mapWithKeys(function ($item) {
                $statusName = $item->status?->name ?? 'Unknown'; // null-safe
                return [$statusName => $item->count];
            })
            ->toArray();

        $verificationSummary = VerificationLog::selectRaw("DATE_FORMAT(verified_at, '%b-%Y') as month, count(*) as count")
            ->where('verified_at', '>=', Carbon::now()->subYear())
            ->groupBy('month')
            ->orderBy('count', 'desc')
            ->get();

        $verificationSummary = $verificationSummary
            ->mapWithKeys(function ($item) {
                return [$item->month => $item->count];
            })
            ->toArray();

        $specialistDistribution = Practitioner::selectRaw('speciality_id, count(*) as count')
            ->whereHas('speciality', function ($query) {
                $query->where('name', '!=', 'UNKNOWN');
            })
            ->whereHas('status', function ($query) {
                $query->where('name', 'ACTIVE');
            })->groupBy('speciality_id')
            ->orderBy('count', 'desc')
            ->with('speciality')
            ->get();

         $specialistDistributionBySpeciality = $specialistDistribution
            ->mapWithKeys(function ($item) {
                $specialityName = $item->speciality?->name ?? 'Unknown'; // null-safe
                return [$specialityName => $item->count];
            })
            ->toArray();   

        return view('dashboard.index', compact(
            'generalPractitioners',
            'specialistPractitioners', 
            'successfulVerifications', 
            'failedVerifications', 
            'practitionerDistributionByStatus', 
            'verificationSummary', 
            'specialistDistributionBySpeciality'));
    }
}
