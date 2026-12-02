<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use App\Models\Transaction;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::where('role', 'user')->count();

        $totalCategories = Category::count();

        $totalTransactions = Transaction::count();

        $totalIncome = Transaction::where('type', 'income')
            ->sum('amount');

        $totalExpense = Transaction::where('type', 'expense')
            ->sum('amount');

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCategories',
            'totalTransactions',
            'totalIncome',
            'totalExpense'
        ));
    }
}
