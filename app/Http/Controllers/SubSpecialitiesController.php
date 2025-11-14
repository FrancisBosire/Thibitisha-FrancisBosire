<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubSpeciality;

class SubSpecialitiesController extends Controller
{
    public function index()
    {
        return view('subspecialities.index');
    }
}
