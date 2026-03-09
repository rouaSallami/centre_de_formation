<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApprenantController extends Controller
{
    public function dashboard()
    {
        return view('apprenant.dashboard');
    }
}
