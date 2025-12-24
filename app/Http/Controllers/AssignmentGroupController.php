<?php

namespace App\Http\Controllers;

use App\Models\AssignmentGroup;
use App\Models\User;
use Illuminate\Http\Request;

class AssignmentGroupController extends Controller
{
    /**
     * Pastikan user adalah admin.
     */
    private function ensureAdmin(): void
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Hanya admin yang boleh mengakses menu ini.');
        }
    }

    public function index()
    {
        $this->ensureAdmin();

        $groups = AssignmentGroup::withCount('users')
            ->orderBy('code')
            ->paginate(15);

        return view('assignment-groups.index', compact('groups'));
    }

    public function create()
    {
        $this->ensureAdmin();

        $engineers = User::where('role', 'engineer')
            ->orderBy('name')
            ->get();

        return view('assignment-groups.create', compact('engineers'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'code'        => 'required|string|max:20|unique:assignment_groups,code',
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
            'is_active'   => 'nullable|boolean',
            'users'       => 'array',
            'users.*'     => 'exists:users,id',
        ]);

        $group = AssignmentGroup::create([
            'code'        => $validated['code'],
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        $group->users()->sync($validated['users'] ?? []);

        return redirect()
            ->route('assignment-groups.index')
            ->with('success', 'Assignment group berhasil dibuat.');
    }

    public function edit(AssignmentGroup $assignmentGroup)
    {
        $this->ensureAdmin();

        $engineers = User::where('role', 'engineer')
            ->orderBy('name')
            ->get();

        $selectedUsers = $assignmentGroup->users()->pluck('users.id')->toArray();

        return view('assignment-groups.edit', [
            'group'         => $assignmentGroup,
            'engineers'     => $engineers,
            'selectedUsers' => $selectedUsers,
        ]);
    }

    public function update(Request $request, AssignmentGroup $assignmentGroup)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'code'        => 'required|string|max:20|unique:assignment_groups,code,' . $assignmentGroup->id,
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
            'is_active'   => 'nullable|boolean',
            'users'       => 'array',
            'users.*'     => 'exists:users,id',
        ]);

        $assignmentGroup->update([
            'code'        => $validated['code'],
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        $assignmentGroup->users()->sync($validated['users'] ?? []);

        return redirect()
            ->route('assignment-groups.index')
            ->with('success', 'Assignment group berhasil diupdate.');
    }

    public function destroy(AssignmentGroup $assignmentGroup)
    {
        $this->ensureAdmin();

        $assignmentGroup->delete();

        return redirect()
            ->route('assignment-groups.index')
            ->with('success', 'Assignment group berhasil dihapus.');
    }
}
