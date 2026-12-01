<?php

namespace App\Http\Controllers;

use App\Models\KontenTentang;
use App\Models\Peserta;
use Illuminate\Http\Request;

class ReviewAlumniController extends Controller
{
    public function store(Request $request)
    {
        // Hanya akun yang terhubung ke peserta berstatus alumni yang boleh mengisi.
        $alumni = Peserta::where('user_id', $request->user()->getKey())
            ->where('status', 'alumni')
            ->first();

        abort_unless($alumni, 403, 'Review hanya dapat diisi oleh akun alumni.');

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'isi'    => ['required', 'string', 'min:20', 'max:600'],
        ], [
            'rating.required' => 'Pilih nilai bintang dulu.',
            'rating.between'  => 'Nilai harus 1 sampai 5.',
            'isi.required'    => 'Ceritakan pengalamanmu dulu.',
            'isi.min'         => 'Review minimal 20 karakter.',
            'isi.max'         => 'Review maksimal 600 karakter.',
        ]);

        // Satu alumni satu review: kirim ulang berarti memperbarui. Status "tampil" tidak ditimpa.
        KontenTentang::updateOrCreate(
            ['jenis' => 'review', 'peserta_id' => $alumni->getKey()],
            $data
        );

        return redirect(route('tentang') . '#review')
            ->with('review_ok', 'Terima kasih, review kamu sudah tersimpan.');
    }
}