<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Category;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function index()
    {
        $incomes = Income::with('category')->latest()->paginate(10);
        return view('quiz.incomes.index', compact('incomes'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('quiz.incomes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'amount'      => 'required|numeric|min:0',
            'status'      => 'required|boolean',
        ]);

        Income::create($request->only('category_id', 'name', 'amount', 'status'));

        return redirect()->route('quiz.incomes.index')->with('success', 'Income created successfully!');
    }

    public function edit(Income $income)
    {
        $categories = Category::orderBy('name')->get();
        return view('quiz.incomes.edit', compact('income', 'categories'));
    }

    public function update(Request $request, Income $income)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'amount'      => 'required|numeric|min:0',
            'status'      => 'required|boolean',
        ]);

        $income->update($request->only('category_id', 'name', 'amount', 'status'));

        return redirect()->route('quiz.incomes.index')->with('success', 'Income updated successfully!');
    }

    public function destroy(Income $income)
    {
        $income->delete();
        return redirect()->route('quiz.incomes.index')->with('success', 'Income deleted successfully!');
    }
}
