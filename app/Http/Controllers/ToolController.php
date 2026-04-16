<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ToolController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Tool::class);
        $tools = Tool::with('category')->latest()->get();
        return view('admin.tools.index', compact('tools'));
    }

    public function create(): View
    {
        $this->authorize('create', Tool::class);
        $categories = Category::orderBy('name')->get();
        return view('admin.tools.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Tool::class);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);
        Tool::create($validated);
        return redirect()->route('admin.tools.index')->with('status', 'Alat berhasil ditambahkan.');
    }

    public function edit(Tool $tool): View
    {
        $this->authorize('update', $tool);
        $categories = Category::orderBy('name')->get();
        return view('admin.tools.edit', compact('tool', 'categories'));
    }

    public function update(Request $request, Tool $tool): RedirectResponse
    {
        $this->authorize('update', $tool);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);
        $tool->update($validated);
        return redirect()->route('admin.tools.index')->with('status', 'Alat berhasil diperbarui.');
    }

    public function destroy(Tool $tool): RedirectResponse
    {
        $this->authorize('delete', $tool);
        $tool->delete();
        return redirect()->route('admin.tools.index')->with('status', 'Alat berhasil dihapus.');
    }
}
