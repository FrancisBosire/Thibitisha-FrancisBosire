<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(env('PAGINATION_COUNT', 10));
        return view('users.index', compact('users'));
    }
}
