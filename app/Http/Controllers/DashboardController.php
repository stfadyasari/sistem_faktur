<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tool;
use App\Models\Loan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalCategories' => Category::count(),
            'totalTools' => Tool::count(),
            'totalLoans' => Loan::count(),
            'totalUsers' => User::count(),
            'latestLoans' => Loan::with('user')->latest()->take(5)->get(),
        ]);
    }
}
