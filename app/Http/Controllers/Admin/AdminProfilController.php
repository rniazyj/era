<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;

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

    // Mengubah informasi akun admin (termasuk upload/ganti atau hapus foto profil)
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

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'hapus_foto' => [
                'nullable',
                'boolean',
            ],
        ], [
            'foto.image' => 'File foto profil harus berupa gambar.',
            'foto.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $dataToUpdate = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_telepon' => $validated['no_telepon'] ?? null,
        ];

        $hapusFoto = $request->boolean('hapus_foto');

        if ($request->hasFile('foto')) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $dataToUpdate['foto'] = $request->file('foto')->store('avatars/admin', 'public');
        } elseif ($hapusFoto) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $dataToUpdate['foto'] = null;
        }

        $user->update($dataToUpdate);

        return redirect()
            ->route('admin.profil')
            ->with('success', 'Informasi akun berhasil diperbarui.');
    }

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