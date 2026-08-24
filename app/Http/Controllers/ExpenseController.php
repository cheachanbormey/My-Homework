<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Category;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('category')->latest()->paginate(10);
        return view('quiz.expenses.index', compact('expenses'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('quiz.expenses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'amount'      => 'required|numeric|min:0',
            'status'      => 'required|boolean',
        ]);

        Expense::create($request->only('category_id', 'name', 'amount', 'status'));

        return redirect()->route('quiz.expenses.index')->with('success', 'Expense created successfully!');
    }

    public function edit(Expense $expense)
    {
        $categories = Category::orderBy('name')->get();
        return view('quiz.expenses.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'amount'      => 'required|numeric|min:0',
            'status'      => 'required|boolean',
        ]);

        $expense->update($request->only('category_id', 'name', 'amount', 'status'));

        return redirect()->route('quiz.expenses.index')->with('success', 'Expense updated successfully!');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('quiz.expenses.index')->with('success', 'Expense deleted successfully!');
    }
}
