<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Income;
use App\Models\Expense;

class QuizController extends Controller
{
    public function dashboard()
    {
        $totalCategories = Category::count();
        $totalIncome = Income::sum('amount');
        $totalExpense = Expense::sum('amount');
        $balance = $totalIncome - $totalExpense;

        $recentIncomes = Income::with('category')->latest()->limit(5)->get();
        $recentExpenses = Expense::with('category')->latest()->limit(5)->get();

        return view('quiz.dashboard', compact(
            'totalCategories',
            'totalIncome',
            'totalExpense',
            'balance',
            'recentIncomes',
            'recentExpenses'
        ));
    }
}
