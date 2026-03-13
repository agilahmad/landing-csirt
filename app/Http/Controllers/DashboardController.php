<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\PedomanTeknis;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalNews = News::count();
        $totalPedoman = PedomanTeknis::count();
        $totalUsers = User::count();

        return view('dashboard', compact('totalNews', 'totalPedoman', 'totalUsers'));
    }
}