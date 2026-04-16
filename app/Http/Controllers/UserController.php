<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Tool;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $toolCategory = $request->string('kategori')->toString();
        $borrowingStatus = $request->string('status')->toString();
        $toolSearch = $request->string('q')->toString();

        $toolsQuery = Tool::with('category')->orderBy('category_id')->orderBy('name');
        if ($toolCategory !== '') {
            $toolsQuery->whereHas('category', fn ($query) => $query->where('name', $toolCategory));
        }

        if ($toolSearch !== '') {
            $toolsQuery->where(function ($query) use ($toolSearch) {
                $query->where('name', 'like', '%' . $toolSearch . '%')
                    ->orWhere('description', 'like', '%' . $toolSearch . '%')
                    ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', '%' . $toolSearch . '%'));
            });
        }

        $borrowingsQuery = Borrowing::with(['tool.category', 'user'])
            ->where('user_id', $request->user()->id)
            ->where('status', '!=', Borrowing::STATUS_SELESAI)
            ->latest('created_at');

        if ($borrowingStatus !== '') {
            $borrowingsQuery->where('status', $borrowingStatus);
        }

        $borrowedToolIds = Borrowing::where('user_id', $request->user()->id)
            ->whereIn('status', [
                Borrowing::STATUS_MENUNGGU,
                Borrowing::STATUS_DIPINJAM,
                Borrowing::STATUS_PENGEMBALIAN,
            ])
            ->pluck('tool_id')
            ->unique()
            ->values()
            ->all();

        return view('user.index', [
            'tools' => $toolsQuery->get(),
            'categories' => Category::withCount('tools')->orderBy('name')->get(),
            'borrowings' => $borrowingsQuery->get(),
            'borrowedToolIds' => $borrowedToolIds,
            'selectedCategory' => $toolCategory,
            'selectedStatus' => $borrowingStatus,
            'toolSearch' => $toolSearch,
        ]);
    }
}
