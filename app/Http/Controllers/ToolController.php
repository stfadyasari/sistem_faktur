<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use App\Models\Category;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function index()
    {
        $tools = Tool::with('category')->latest()->paginate(5);
        return view('tools.index', compact('tools'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('tools.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'condition' => 'nullable|string',
            'fine' => 'required|integer|min:0'
        ]);

        Tool::create($request->all());

        return redirect()->route('tools.index')
            ->with('success', 'Alat berhasil ditambahkan');
    }

    public function edit(Tool $tool)
    {
        $categories = Category::all();
        return view('tools.edit', compact('tool', 'categories'));
    }

    public function update(Request $request, Tool $tool)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'condition' => 'nullable|string',
            'fine' => 'required|integer|min:0'
        ]);

        $tool->update($request->all());

        return redirect()->route('tools.index')
            ->with('success', 'Alat berhasil diperbarui');
    }

    public function destroy(Tool $tool)
    {
        $tool->delete();

        return redirect()->route('tools.index')
            ->with('success', 'Alat berhasil dihapus');
    }
}
