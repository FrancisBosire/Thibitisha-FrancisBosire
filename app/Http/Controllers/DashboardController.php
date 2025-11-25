<?php

namespace App\Http\Controllers;

use App\Models\Practitioner;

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

        return view('dashboard.index', compact(
            'generalPractitioners',
            'specialistPractitioners'
        ));
    }
}
