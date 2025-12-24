<?php

namespace App\Http\Controllers;

use App\Models\TicketCategory;
use Illuminate\Http\Request;

class TicketCategoryController extends Controller
{


    /**
     * Helper: hanya admin yang boleh akses.
     */
    private function ensureAdmin(): void
    {
        if (! auth()->check() || ! auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    /**
     * Tampilkan list kategori.
     */
    public function index()
    {
        $this->ensureAdmin();

        $categories = TicketCategory::orderBy('code')->paginate(10);

        return view('ticket_categories.index', compact('categories'));
    }

    /**
     * Form tambah kategori.
     */
    public function create()
    {
        $this->ensureAdmin();

        return view('ticket_categories.create');
    }

    /**
     * Simpan kategori baru.
     */
    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'code'        => 'required|string|max:10|unique:ticket_categories,code',
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
            'is_active'   => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        TicketCategory::create($validated);

        return redirect()
            ->route('ticket-categories.index')
            ->with('success', 'Kategori ticket berhasil ditambahkan.');
    }

    /**
     * Form edit kategori.
     */
    public function edit(TicketCategory $ticketCategory)
    {
        $this->ensureAdmin();

        return view('ticket_categories.edit', [
            'category' => $ticketCategory,
        ]);
    }

    /**
     * Update kategori.
     */
    public function update(Request $request, TicketCategory $ticketCategory)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'code'        => 'required|string|max:10|unique:ticket_categories,code,' . $ticketCategory->id,
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
            'is_active'   => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $ticketCategory->update($validated);

        return redirect()
            ->route('ticket-categories.index')
            ->with('success', 'Kategori ticket berhasil diperbarui.');
    }

    /**
     * Hapus kategori.
     */
    public function destroy(TicketCategory $ticketCategory)
    {
        $this->ensureAdmin();

        $ticketCategory->delete();

        return redirect()
            ->route('ticket-categories.index')
            ->with('success', 'Kategori ticket berhasil dihapus.');
    }
}
