<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    /**
     * Menampilkan daftar peserta.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = User::query()
            ->where('role', 'user')
            ->withCount('registrations')
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    /**
     * Menampilkan halaman tambah peserta.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Menyimpan peserta baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = new User();

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->role = 'user';

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Peserta berhasil ditambahkan.');
    }

    /**
     * Menampilkan halaman edit peserta.
     */
    public function edit(User $user)
    {
        $this->ensureParticipant($user);

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Memperbarui data peserta.
     */
    public function update(Request $request, User $user)
    {
        $this->ensureParticipant($user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data peserta berhasil diperbarui.');
    }

    /**
     * Menghapus akun peserta.
     */
    public function destroy(User $user)
    {
        $this->ensureParticipant($user);

        // Lindungi peserta yang memiliki riwayat pendaftaran.
        if ($user->registrations()->exists()) {
            return redirect()
                ->route('admin.users.index')
                ->with(
                    'error',
                    'Peserta tidak dapat dihapus karena masih memiliki riwayat pendaftaran.'
                );
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Peserta berhasil dihapus.');
    }

    /**
     * Memastikan akun yang dikelola adalah peserta,
     * bukan akun administrator.
     */
    private function ensureParticipant(User $user): void
    {
        abort_if(
            $user->role !== 'user',
            403,
            'Akun Admin tidak dapat dikelola melalui halaman peserta.'
        );
    }
}
