<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StatusesController extends Controller
{
    public function index()
    {
        // Logic to retrieve and display statuses
        return view('statuses.index');
    }
}
