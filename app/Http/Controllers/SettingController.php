<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        // Sample settings array
        $settings = [
            ['key' => 'site_name', 'value' => 'Thibitisha'],
            ['key' => 'timezone', 'value' => 'Africa/Nairobi'],
            ['key' => 'currency', 'value' => 'KES'],
            ['key' => 'maintenance_mode', 'value' => 'Off'],
        ];

        return view('settings.index', compact('settings'));
    }
}
