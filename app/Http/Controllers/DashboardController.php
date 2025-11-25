<?php

namespace App\Http\Controllers;

use App\Models\Practitioner;
use App\Models\VerificationLog;

class DashboardController extends Controller
{
    public function index()
    {
        // General Practitioners = speciality_id is NULL
        $generalPractitioners = Practitioner::whereHas('speciality',function($query){
            $query->where('name','=','UNKNOWN');
        })
        ->whereHas('status',function($query){
            $query->where('name','ACTIVE');
        })
        ->count();

        // Specialist Practitioners = speciality_id is NOT NULL
        $specialistPractitioners = Practitioner::whereHas('speciality',function($query){
            $query->where('name','!=','UNKNOWN');
        })
        ->whereHas('status',function($query){
            $query->where('name','ACTIVE');
        })
        ->count();

        //successful verifications
        $successfulVerifications = VerificationLog::where('is_valid', true)->count();
        $failedVerifications = VerificationLog::where('is_valid', false)->count();

        return view('dashboard.index', compact(
            'generalPractitioners',
            'specialistPractitioners',
            'successfulVerifications',
            'failedVerifications'
        ));
    }
}
