<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRegister(): RedirectResponse
    {
        return redirect()
            ->route('login')
            ->withErrors(['login' => 'Registrasi siswa hanya dapat dilakukan oleh admin.']);
    }

    public function register(Request $request): RedirectResponse
    {
        return redirect()
            ->route('login')
            ->withErrors(['login' => 'Registrasi siswa hanya dapat dilakukan oleh admin.']);
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['siswa', 'admin'])],
            'identitas' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($data['role'] === 'siswa') {
            $query = Siswa::query()
                ->where('nis', $data['identitas'])
                ->orWhere('nisn', $data['identitas']);

            if (Schema::hasColumn('siswa', 'email')) {
                $query->orWhere('email', $data['identitas']);
            }

            $siswa = $query->first();

            if (!$siswa || !Hash::check($data['password'], $siswa->password)) {
                return back()->withErrors(['login' => 'NIS/NISN atau password siswa tidak valid.'])->withInput();
            }

            $request->session()->regenerate();
            $request->session()->put([
                'role' => 'siswa',
                'siswa_nis' => $siswa->nis,
                'siswa_nama' => $siswa->nama,
            ]);

            return redirect()->route('siswa.dashboard');
        }

        $admin = Admin::where('username', $data['identitas'])->first();

        if (!$admin || !Hash::check($data['password'], $admin->password)) {
            return back()->withErrors(['login' => 'Username admin atau password tidak valid.'])->withInput();
        }

        $request->session()->regenerate();
        $request->session()->put([
            'role' => 'admin',
            'admin_id' => $admin->id,
            'admin_username' => $admin->username,
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('sukses', 'Anda berhasil logout.');
    }
}
