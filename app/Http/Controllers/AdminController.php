<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Category;
use Illuminate\View\View;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Borrowing::class);

        $status = $request->string('status')->toString();
        $category = $request->string('kategori')->toString();

        $borrowingsQuery = Borrowing::with(['tool.category', 'user'])
            ->where('status', '!=', Borrowing::STATUS_SELESAI)
            ->latest('created_at');

        if ($status !== '') {
            $borrowingsQuery->where('status', $status);
        }

        if ($category !== '') {
            $borrowingsQuery->whereHas('tool.category', fn ($query) => $query->where('name', $category));
        }

        return view('admin.index', [
            'borrowings' => $borrowingsQuery->get(),
            'categories' => Category::orderBy('name')->get(),
            'selectedStatus' => $status,
            'selectedCategory' => $category,
            'tools' => \App\Models\Tool::with('category')->orderBy('category_id')->orderBy('name')->get(),
        ]);
    }
}
