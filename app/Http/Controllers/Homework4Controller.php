<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Homework4Controller extends Controller
{
    public function index()
    {
        $products = DB::table('products')->get();
        return view('homework4', compact('products'));
    }

    public function products()
    {
        $products = DB::table('products')->get();
        return view('homework41', compact('products'));
    }

    public function create()
    {
        return view('homework41_create');
    }

    public function edit($id)
    {
        $product = DB::table('products')->where('id', $id)->firstOrFail();
        return view('homework41_edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'photo_url' => 'nullable|url|max:2048',
        ]);

        $updateData = [
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'updated_at' => now(),
        ];

        if ($request->filled('photo_url')) {
            $updateData['photo'] = $request->photo_url;
        } elseif ($request->hasFile('photo')) {
            $updateData['photo'] = $request->file('photo')->store('products', 'public');
        }

        DB::table('products')->where('id', $id)->update($updateData);

        return redirect('/homework41')->with('success', 'Product updated successfully!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'photo_url' => 'nullable|url|max:2048',
        ]);

        $photo = null;
        if ($request->filled('photo_url')) {
            $photo = $request->photo_url;
        } elseif ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('products', 'public');
        }

        DB::table('products')->insert([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'photo' => $photo,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/homework41')->with('success', 'Product created successfully!');
    }
}
