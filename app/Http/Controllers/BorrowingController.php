<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Borrowing;
use App\Models\Tool;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class BorrowingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tool_id' => ['required', 'exists:tools,id'],
            'nama_peminjam' => ['required', 'string', 'max:255'],
            'tanggal_pinjam' => ['required', 'date_format:Y-m-d'],
            'tanggal_kembali' => ['required', 'date_format:Y-m-d', 'after_or_equal:tanggal_pinjam'],
        ]);

        $tool = Tool::findOrFail($validated['tool_id']);

        if ($tool->stock < 1) {
            return back()->withErrors([
                'tool_id' => 'Stok alat habis.',
            ])->withInput();
        }

        Borrowing::create([
            'user_id' => $request->user()->id,
            'nama_peminjam' => $validated['nama_peminjam'],
            'tool_id' => $tool->id,
            'status' => Borrowing::STATUS_MENUNGGU,
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali' => $validated['tanggal_kembali'],
            'tanggal_pengajuan' => now(),
        ]);

        ActivityLog::record($request->user()->id, 'Mengajukan peminjaman alat: ' . $tool->name);

        return back()->with('status', 'Pengajuan berhasil dikirim. Silakan menunggu persetujuan admin/petugas.');
    }

    public function approve(Borrowing $borrowing): RedirectResponse
    {
        $this->authorize('update', $borrowing);
        if (! $borrowing->canTransitionTo(Borrowing::STATUS_DIPINJAM)) {
            return back()->withErrors(['status' => 'Pengajuan ini tidak bisa disetujui.']);
        }

        $borrowing->load('tool');

        if ($borrowing->tool->stock < 1) {
            return back()->withErrors(['status' => 'Stok alat habis.']);
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->load('tool');
            $tool = $borrowing->tool;

            $tool->decrement('stock');

            $borrowing->update([
                'status' => Borrowing::STATUS_DIPINJAM,
                'tanggal_disetujui' => now(),
            ]);

            ActivityLog::record(auth()->id(), 'Menyetujui peminjaman alat: ' . $tool->name . ' | status berubah ' . Borrowing::STATUS_MENUNGGU . ' -> ' . Borrowing::STATUS_DIPINJAM);
            ActivityLog::record(auth()->id(), 'Stok berkurang untuk alat: ' . $tool->name . ' | stok sekarang: ' . $tool->fresh()->stock);
        });

        return redirect()->route('petugas.index')->with('status', 'Peminjaman berhasil disetujui.');
    }

    public function reject(Request $request, Borrowing $borrowing): RedirectResponse
    {
        $this->authorize('update', $borrowing);
        if (! $borrowing->canTransitionTo(Borrowing::STATUS_DITOLAK)) {
            return back()->withErrors(['status' => 'Pengajuan ini tidak bisa ditolak.']);
        }

        $validated = $request->validate([
            'alasan_ditolak' => ['required', 'string', 'max:1000'],
        ]);

        $borrowing->update([
            'status' => Borrowing::STATUS_DITOLAK,
            'tanggal_ditolak' => now(),
            'alasan_ditolak' => $validated['alasan_ditolak'],
        ]);

        ActivityLog::record(auth()->id(), 'Menolak peminjaman alat: ' . $borrowing->tool->name . ' | alasan: ' . $validated['alasan_ditolak']);

        return redirect()->route('petugas.index')->with('status', 'Peminjaman ditolak. Pemohon akan melihat status tidak disetujui beserta alasannya.');
    }

    public function requestReturn(Request $request, Borrowing $borrowing): RedirectResponse
    {
        if ($borrowing->user_id !== $request->user()->id) {
            abort(403);
        }
        if (! $borrowing->canTransitionTo(Borrowing::STATUS_PENGEMBALIAN)) {
            return back()->withErrors(['status' => 'Pengembalian hanya bisa diajukan saat status dipinjam.']);
        }

        if ($borrowing->tanggal_disetujui === null) {
            return back()->withErrors(['status' => 'Tanggal persetujuan belum tercatat.']);
        }

        if (now()->lt($borrowing->tanggal_disetujui)) {
            return back()->withErrors(['status' => 'Tanggal pengembalian tidak boleh sebelum tanggal pinjam.']);
        }

        $borrowing->update([
            'status' => Borrowing::STATUS_PENGEMBALIAN,
            'tanggal_pengembalian_diajukan' => now(),
        ]);

        ActivityLog::record($request->user()->id, 'Mengajukan pengembalian alat: ' . $borrowing->tool->name);

        return back()->with('status', 'Pengajuan pengembalian berhasil dikirim. Silakan menunggu konfirmasi petugas.');
    }

    public function cancel(Request $request, Borrowing $borrowing): RedirectResponse
    {
        if ($borrowing->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($borrowing->status !== Borrowing::STATUS_MENUNGGU) {
            return back()->withErrors(['status' => 'Pengajuan hanya bisa dibatalkan saat masih menunggu persetujuan.']);
        }

        $borrowing->update([
            'status' => Borrowing::STATUS_DITOLAK,
            'tanggal_ditolak' => now(),
            'alasan_ditolak' => 'Dibatalkan oleh peminjam sebelum disetujui.',
        ]);

        ActivityLog::record($request->user()->id, 'Membatalkan pengajuan peminjaman alat: ' . $borrowing->tool->name);

        return back()->with('status', 'Pengajuan berhasil dibatalkan.');
    }

    public function complete(Borrowing $borrowing): RedirectResponse
    {
        $this->authorize('update', $borrowing);
        if (! $borrowing->canTransitionTo(Borrowing::STATUS_SELESAI)) {
            return back()->withErrors(['status' => 'Peminjaman ini belum siap diselesaikan.']);
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->load('tool');

            $borrowing->tool->increment('stock');

            ActivityLog::record(auth()->id(), 'Menerima pengembalian alat: ' . $borrowing->tool->name);
            ActivityLog::record(auth()->id(), 'Stok bertambah untuk alat: ' . $borrowing->tool->name . ' | stok sekarang: ' . $borrowing->tool->fresh()->stock);

            $borrowing->delete();
        });

        return redirect()->route('petugas.index')->with('status', 'Peminjaman selesai dan data transaksi dihapus.');
    }
}
