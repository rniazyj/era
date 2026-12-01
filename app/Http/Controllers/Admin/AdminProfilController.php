<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
<<<<<<< HEAD
use Illuminate\Validation\Rules\Password as PasswordRule;
=======
use App\Models\LogAktivitas;
>>>>>>> vina

class AdminProfilController extends Controller
{
    // Menampilkan halaman profil admin
    public function show()
    {
        $user = Auth::user();
        $logAkun = LogAktivitas::where('id_pengguna', $user->id)
            ->orderByDesc('waktu')
            ->limit(20)
            ->get();

        return view('admin.profil', compact('user', 'logAkun'));
    }

    // Mengubah informasi akun admin
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'no_telepon' => [
                'nullable',
                'string',
                'max:20',
            ],
        ]);

        $user->update($validated);

        return redirect()
            ->route('admin.profil')
            ->with('success', 'Informasi akun berhasil diperbarui.');
    }

    // Mengubah password admin
    // Mengubah password admin
public function updatePassword(Request $request)
{
    $user = Auth::user();

    $validated = $request->validate([
        'password_lama' => [
            'required',
            'current_password',
        ],

        'password_baru' => [
            'required',
            'string',
            'confirmed',
            'different:password_lama',
            PasswordRule::min(8)
                ->mixedCase()
                ->numbers()
                ->symbols(),
        ],
    ], [
        'password_lama.required' =>
            'Password saat ini wajib diisi.',

        'password_lama.current_password' =>
            'Password saat ini tidak sesuai.',

        'password_baru.required' =>
            'Password baru wajib diisi.',

        'password_baru.confirmed' =>
            'Konfirmasi password baru tidak cocok.',

        'password_baru.different' =>
            'Password baru harus berbeda dari password saat ini.',

        'password_baru.min' =>
            'Password baru minimal 8 karakter.',

        'password_baru.mixed' =>
            'Password harus mengandung huruf besar dan huruf kecil.',

        'password_baru.numbers' =>
            'Password harus mengandung minimal satu angka.',

        'password_baru.symbols' =>
            'Password harus mengandung minimal satu simbol.',
    ]);

    $user->update([
        'password' => Hash::make($validated['password_baru']),
    ]);

    return redirect()
        ->route('admin.profil')
        ->with('success_password', 'Password berhasil diperbarui.');
}
}