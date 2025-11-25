<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PractitionerController extends Controller
{
    public function index()
    {
        return view('practitioners.index');
    }
}
