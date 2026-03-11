<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AstrologerDashboardController extends Controller
{
    public function index()
    {
        return view('pages.astrologer-dashboard.astrologer-dashboard');
    }
}
