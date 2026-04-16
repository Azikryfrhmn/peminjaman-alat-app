<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Carbon;

class PetugasController extends Controller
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

        $borrowings = $borrowingsQuery->get();
        $today = Carbon::today();

        $borrowings->each(function (Borrowing $borrowing) use ($today) {
            $borrowing->is_due_soon = $borrowing->status === Borrowing::STATUS_DIPINJAM
                && $borrowing->tanggal_kembali !== null
                && $borrowing->tanggal_kembali->betweenIncluded($today, $today->copy()->addDays(3));
        });

        return view('petugas.index', [
            'borrowings' => $borrowings,
            'categories' => Category::orderBy('name')->get(),
            'selectedStatus' => $status,
            'selectedCategory' => $category,
        ]);
    }
}
