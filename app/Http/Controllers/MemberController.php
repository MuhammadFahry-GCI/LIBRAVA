<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $members = User::where('role', 'member')
            ->when($search, fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members', 'search'));
    }

    public function create(): View
    {
        return view('members.form', ['member' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['role'] = 'member';
        User::create($data);

        return redirect()->route('members.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(User $member): RedirectResponse
    {
        return redirect()->route('members.edit', $member);
    }

    public function edit(User $member): View
    {
        abort_unless($member->role === 'member', 404);

        return view('members.form', compact('member'));
    }

    public function update(Request $request, User $member): RedirectResponse
    {
        abort_unless($member->role === 'member', 404);
        $member->update($this->validatedData($request, $member));

        return redirect()->route('members.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(User $member): RedirectResponse
    {
        abort_unless($member->role === 'member', 404);

        if ($member->loans()->exists()) {
            return back()->with('error', 'Anggota yang memiliki riwayat transaksi tidak dapat dihapus.');
        }

        $member->delete();

        return back()->with('success', 'Anggota berhasil dihapus.');
    }

    /**
     * @return array{name: string, username: string, nim: string|null, email: string|null, phone: string|null, address: string|null, password?: string}
     */
    private function validatedData(Request $request, ?User $member = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($member)],
            'nim' => ['nullable', 'string', 'max:50', Rule::unique('users', 'nim')->ignore($member)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($member)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'password' => [$member ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ]);
    }
}
