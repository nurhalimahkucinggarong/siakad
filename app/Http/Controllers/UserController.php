<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!in_array(auth()->user()->role, ['admin', 'kepala_sekolah'])) {
                abort(403, 'Akses ditolak.');
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = User::query();

        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('name',     'like', "%{$search}%")
                  ->orWhere('email',    'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($role = $request->role) {
            $query->where('role', $role);
        }

        if ($request->status !== null && $request->status !== '') {
            $query->where('is_active', (bool) $request->status);
        }

        $users     = $query->latest()->paginate(10);
        $guruList  = \App\Models\Guru::orderBy('nama')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $siswaList = \App\Models\Siswa::with('kelas')->orderBy('nama_lengkap')->get();

        return view('kelolaakses', compact('users', 'guruList', 'kelasList', 'siswaList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'username'  => 'nullable|string|max:100|unique:users,username',
            'email'     => 'required|email|unique:users,email',
            'role'      => 'required|in:admin,guru,wali_kelas,kepala_sekolah,wali_murid',
            'is_active' => 'boolean',
            'password'  => 'required|string|min:8|confirmed',
            'kelas_id'  => 'nullable|exists:kelas,id',
            'siswa_id'  => 'nullable|exists:siswa,id',
        ]);

        $user = User::create([
            'name'      => $request->name,
            'username'  => $request->username,
            'email'     => $request->email,
            'role'      => $request->role,
            'is_active' => $request->boolean('is_active', true),
            'password'  => Hash::make($request->password),
            'guru_id'   => in_array($request->role, ['guru', 'wali_kelas'])
                            ? $request->guru_id : null,
            'siswa_id'  => $request->role === 'wali_murid'
                            ? $request->siswa_id : null,
        ]);

        $user->syncRoles([$request->role]);

        if ($request->role === 'wali_kelas' && $request->kelas_id && $request->guru_id) {
            Kelas::where('wali_kelas_id', $request->guru_id)->update(['wali_kelas_id' => null]);
            Kelas::find($request->kelas_id)->update(['wali_kelas_id' => $request->guru_id]);
        }

        return redirect()->route('kelolaakses.index')
            ->with('success', "User {$request->name} berhasil ditambahkan.");
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'username'  => ['nullable', 'string', 'max:100', Rule::unique('users', 'username')->ignore($user->id)],
            'email'     => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'role'      => 'required|in:admin,guru,wali_kelas,kepala_sekolah,wali_murid',
            'is_active' => 'boolean',
            'password'  => 'nullable|string|min:8|confirmed',
            'kelas_id'  => 'nullable|exists:kelas,id',
            'siswa_id'  => 'nullable|exists:siswa,id',
        ]);

        $data = [
            'name'      => $request->name,
            'username'  => $request->username,
            'email'     => $request->email,
            'role'      => $request->role,
            'is_active' => $request->boolean('is_active', $user->is_active),
            'guru_id'   => in_array($request->role, ['guru', 'wali_kelas'])
                            ? $request->guru_id : null,
            'siswa_id'  => $request->role === 'wali_murid'
                            ? $request->siswa_id : null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $user->syncRoles([$request->role]);

        if ($request->role === 'wali_kelas' && $request->kelas_id && $request->guru_id) {
            Kelas::where('wali_kelas_id', $request->guru_id)->update(['wali_kelas_id' => null]);
            Kelas::find($request->kelas_id)->update(['wali_kelas_id' => $request->guru_id]);
        } elseif ($request->role !== 'wali_kelas') {
            Kelas::where('wali_kelas_id', $user->guru_id)->update(['wali_kelas_id' => null]);
        }

        return redirect()->route('kelolaakses.index')
            ->with('success', "User {$user->name} berhasil diperbarui.");
    }

    public function toggle(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('kelolaakses.index')
            ->with('success', "User {$user->name} berhasil {$status}.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        Kelas::where('wali_kelas_id', $user->guru_id)->update(['wali_kelas_id' => null]);

        $name = $user->name;
        $user->delete();

        return redirect()->route('kelolaakses.index')
            ->with('success', "User {$name} berhasil dihapus.");
    }
}