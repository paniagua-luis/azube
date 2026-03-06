<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileSetupController extends Controller
{
    public function show()
    {
        return redirect()->route('home');
    }

    public function store(Request $request)
    {
        return redirect()->route('home');
    }
}
