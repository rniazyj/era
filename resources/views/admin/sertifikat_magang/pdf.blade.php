{{-- resources/views/admin/sertifikat_magang/pdf.blade.php --}}

@php
    /*
    |--------------------------------------------------------------------------
    | Format tanggal Bahasa Indonesia
    |--------------------------------------------------------------------------
    */
    $bulanIndonesia = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $formatTanggal = function ($tanggal) use ($bulanIndonesia) {
        $tanggal = \Carbon\Carbon::parse($tanggal);
        return $tanggal->day . ' ' . $bulanIndonesia[$tanggal->month] . ' ' . $tanggal->year;
    };

    /*
    |--------------------------------------------------------------------------
    | Helper path font (taruh file .ttf di public/fonts)
    |--------------------------------------------------------------------------
    */
    $font = fn ($file) => str_replace('\\', '/', public_path('fonts/' . $file));

    /*
    |--------------------------------------------------------------------------
    | Logo perusahaan & tanda tangan
    |--------------------------------------------------------------------------
    */
    $logoCandidates = [
        public_path('storage/surat/logoEWF.png'),
        public_path('images/logoEWF.png'),
        public_path('logoEWF.png'),
        storage_path('app/public/logoEWF.png'),
    ];
    $logoPath = null;
    foreach ($logoCandidates as $candidate) {
        if (file_exists($candidate)) { $logoPath = $candidate; break; }
    }

    $ttdCandidates = [
        public_path('storage/ttd-mentor.png'),
        public_path('images/ttd-mentor.png'),
        public_path('ttd-mentor.png'),
        storage_path('app/public/ttd-mentor.png'),
    ];
    $ttdPath = null;
    foreach ($ttdCandidates as $candidate) {
        if (file_exists($candidate)) { $ttdPath = $candidate; break; }
    }

    /*
    | Tanda tangan: area transparan/putih di sekeliling dipotong presisi sampai ke goresan tinta,
    | lalu diperbesar sampai tinggi maks 33mm / lebar maks 68mm tepat di atas garis.
    */
    $ttdMaxTinggiMm = 33;  // <-- UBAH DI SINI: tinggi maksimal tanda tangan (mm)
    $ttdMaxLebarMm  = 68;  // <-- UBAH DI SINI: lebar maksimal tanda tangan (mm)
    $ttdSrc = $ttdPath;
    $ttdWmm = 0;
    $ttdHmm = 0;
    $ttdBawahMm = 173.2; // posisi bawah tanda tangan (garis ada di 173.4mm)
    if ($ttdPath && function_exists('imagecreatefromstring')) {
        try {
            $gd = @imagecreatefromstring(file_get_contents($ttdPath));
            if ($gd) {
                if (!imageistruecolor($gd)) {
                    imagepalettetotruecolor($gd);
                }
                $origW = imagesx($gd);
                $origH = imagesy($gd);
                $minX = $origW;
                $minY = $origH;
                $maxX = -1;
                $maxY = -1;

                // Cari batas terluar piksel tinta (abaikan area transparan & putih/abu-abu sangat muda)
                for ($y = 0; $y < $origH; $y++) {
                    for ($x = 0; $x < $origW; $x++) {
                        $rgba = imagecolorat($gd, $x, $y);
                        $alpha = ($rgba >> 24) & 0x7F;
                        if ($alpha >= 110) {
                            continue;
                        }
                        $r = ($rgba >> 16) & 0xFF;
                        $g = ($rgba >> 8) & 0xFF;
                        $b = $rgba & 0xFF;
                        if ($r > 235 && $g > 235 && $b > 235) {
                            continue;
                        }
                        if ($x < $minX) $minX = $x;
                        if ($x > $maxX) $maxX = $x;
                        if ($y < $minY) $minY = $y;
                        if ($y > $maxY) $maxY = $y;
                    }
                }

                $crop = $gd;
                if ($maxX >= $minX && $maxY >= $minY) {
                    $cropped = @imagecrop($gd, [
                        'x' => $minX,
                        'y' => $minY,
                        'width' => $maxX - $minX + 1,
                        'height' => $maxY - $minY + 1,
                    ]);
                    if ($cropped !== false) {
                        $crop = $cropped;
                    }
                }

                imagesavealpha($crop, true);
                $pxW = imagesx($crop);
                $pxH = imagesy($crop);
                ob_start();
                imagepng($crop);
                $ttdSrc = 'data:image/png;base64,' . base64_encode(ob_get_clean());
                $ttdHmm = $ttdMaxTinggiMm;
                $ttdWmm = $ttdHmm * $pxW / max($pxH, 1);
                if ($ttdWmm > $ttdMaxLebarMm) {
                    $ttdWmm = $ttdMaxLebarMm;
                    $ttdHmm = $ttdWmm * $pxH / max($pxW, 1);
                }
            }
        } catch (\Throwable $e) {
            // abaikan, pakai gambar asli
        }
    }
    if ($ttdPath && $ttdHmm == 0) { // fallback tanpa GD: pakai gambar asli, ukuran lebih besar
        $ttdHmm = 52;
        $ttdWmm = 0;
    }

    // wrapper dilebarkan mengikuti ukuran ttd dan tetap berpusat di atas garis (pusat garis = 132.45mm)
    $ttdWrapW = max(66.7, $ttdWmm + 4);
    $ttdWrapL = 132.45 - $ttdWrapW / 2;

    $periodeMagang = $formatTanggal($tanggalMulai) . ' – ' . $formatTanggal($tanggalSelesai);
    $tanggalTerbitFormatted = $formatTanggal($tanggalTerbit);

    /*
    | Ukuran font nama peserta mengecil otomatis kalau namanya panjang,
    | supaya tidak keluar dari garis emas.
    */
    $maxLebarNamaMm = 138;  // lebar maksimal nama (garis emas = 142.5mm)
    $ukuranNamaMaks = 72;   // ukuran font normal (pt)
    $ukuranNamaMin  = 38;   // di bawah ini nama dianggap terlalu kecil -> disingkat

    // Hitung lebar teks (dalam satuan em) dari metrik font Great Vibes yang asli
    $lebarEm = null;
    try {
        $gv    = \FontLib\Font::load($font('GreatVibes-Regular.ttf'));
        $gv->parse();
        $upm   = $gv->getData('head', 'unitsPerEm');
        $cmap  = $gv->getUnicodeCharMap();
        $hmtx  = $gv->getData('hmtx');
        $lebarEm = function (string $teks) use ($upm, $cmap, $hmtx) {
            $total = 0;
            foreach (preg_split('//u', $teks, -1, PREG_SPLIT_NO_EMPTY) as $ch) {
                $gid = $cmap[mb_ord($ch)] ?? null;
                if ($gid !== null && isset($hmtx[$gid])) {
                    $total += is_array($hmtx[$gid]) ? $hmtx[$gid][0] : $hmtx[$gid];
                } else {
                    $total += $upm * 0.4;
                }
            }
            return $total / $upm;
        };
    } catch (\Throwable $e) {
        $lebarEm = fn (string $teks) => mb_strlen($teks) * 0.42; // perkiraan kasar
    }

    // ukuran font (pt) agar teks muat di lebar maksimal (0.3528 mm = 1 pt)
    $hitungUkuran = fn (string $teks) => ($maxLebarNamaMm * 0.90) / ($lebarEm($teks) * 0.3528);

    $namaTampil = trim(preg_replace('/\s+/', ' ', $namaPeserta));
    $ukuranNama = $hitungUkuran($namaTampil);

    // Terlalu panjang -> singkat nama tengah jadi inisial: "Rania Tabiyah Tsabitah Putri" => "Rania T. T. Putri"
    $kata = explode(' ', $namaTampil);
    if ($ukuranNama < $ukuranNamaMin && count($kata) > 2) {
        $tengah = array_map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)) . '.', array_slice($kata, 1, -1));
        $namaTampil = $kata[0] . ' ' . implode(' ', $tengah) . ' ' . end($kata);
        $ukuranNama = $hitungUkuran($namaTampil);
    }
    // Masih terlalu panjang -> hanya kata pertama + kata terakhir
    if ($ukuranNama < $ukuranNamaMin && count($kata) > 2) {
        $namaTampil = $kata[0] . ' ' . end($kata);
        $ukuranNama = $hitungUkuran($namaTampil);
    }

    $ukuranNama = round(min($ukuranNamaMaks, $ukuranNama), 1);

    // Posisi vertikal: baseline nama dikunci di 101.7mm berapa pun ukuran fontnya
    $emNamaMm   = $ukuranNama * 0.3528;
    $lhNamaMm   = 30;
    $baselineNamaMm = 101.7; // ubah angka ini untuk geser nama (kecil = naik, besar = turun)
    $topNamaMm  = round($baselineNamaMm - $lhNamaMm / 2 - 0.87 * $emNamaMm, 2);

    /*
    |--------------------------------------------------------------------------
    | Gradasi bingkai (disusun dari potongan rect solid, aman untuk DomPDF)
    |--------------------------------------------------------------------------
    | Warna: oranye -> emas -> putih kemilau di tengah -> emas -> oranye
    */
    $lerp = function (array $stops, float $t) {
        for ($i = 0; $i < count($stops) - 1; $i++) {
            [$p1, $c1] = $stops[$i];
            [$p2, $c2] = $stops[$i + 1];
            if ($t >= $p1 && $t <= $p2) {
                $k = ($t - $p1) / max($p2 - $p1, 0.0001);
                return sprintf('#%02x%02x%02x',
                    round($c1[0] + ($c2[0] - $c1[0]) * $k),
                    round($c1[1] + ($c2[1] - $c1[1]) * $k),
                    round($c1[2] + ($c2[2] - $c1[2]) * $k));
            }
        }
        $c = end($stops)[1];
        return sprintf('#%02x%02x%02x', $c[0], $c[1], $c[2]);
    };

    // gradasi horizontal (garis atas & bawah)
    $stopsH = [
        [0.00, [247, 181, 0]],
        [0.22, [247, 184, 0]],
        [0.50, [255, 252, 240]],
        [0.75, [249, 185, 0]],
        [1.00, [255, 150, 0]],
    ];
    // gradasi vertikal (garis kanan)
    $stopsV = [
        [0.00, [255, 150, 0]],
        [0.22, [249, 185, 0]],
        [0.50, [255, 252, 240]],
        [0.78, [249, 185, 0]],
        [1.00, [255, 150, 0]],
    ];

    $steps = 120;
    $strips = '';

    // atas (y 37..66) & bawah (y 1347..1377), x 50..1950
    $sw = 1900 / $steps;
    for ($i = 0; $i < $steps; $i++) {
        $hex = $lerp($stopsH, $i / ($steps - 1));
        $x = round(50 + $i * $sw, 2);
        $w = round($sw + 1, 2);
        $strips .= "<rect x=\"{$x}\" y=\"37\" width=\"{$w}\" height=\"29\" fill=\"{$hex}\"/>";
        $strips .= "<rect x=\"{$x}\" y=\"1347\" width=\"{$w}\" height=\"30\" fill=\"{$hex}\"/>";
    }

    // kanan (x 1921..1950), y 37..1377
    $sh = 1340 / $steps;
    for ($i = 0; $i < $steps; $i++) {
        $hex = $lerp($stopsV, $i / ($steps - 1));
        $y = round(37 + $i * $sh, 2);
        $h = round($sh + 1, 2);
        $strips .= "<rect x=\"1921\" y=\"{$y}\" width=\"29\" height=\"{$h}\" fill=\"{$hex}\"/>";
    }

    /*
    |--------------------------------------------------------------------------
    | Background SVG (koordinat piksel sama dengan desain 2000 x 1414)
    |--------------------------------------------------------------------------
    */
    $bgSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2000 1414" width="2000" height="1414">'
        . '<rect x="0" y="0" width="2000" height="1414" fill="#ffffff"/>'
        . $strips
        // area dalam putih
        . '<rect x="50" y="66" width="1871" height="1281" fill="#ffffff"/>'
        // pita abu-abu tua
        . '<path d="M 288 560 C 310 800 445 1100 603 1377 L 50 1377 L 50 560 Z" fill="#727272"/>'
        // pita abu-abu muda
        . '<path d="M 278 565 C 282 800 400 1100 520 1377 L 50 1377 L 50 565 Z" fill="#d6d6d6"/>'
        // pita hitam
        . '<path d="M 50 37 L 472 37 C 380 220 290 420 275 560 C 262 700 250 850 241 959 L 50 959 Z" fill="#2f2c28"/>'
        // panel oranye utama
        . '<path d="M 50 37 L 375 37 C 290 200 205 480 205 700 C 205 900 290 1150 385 1377 L 50 1377 Z" fill="#fd9a00"/>'
        . '</svg>';

    $bgSvgBase64 = 'data:image/svg+xml;base64,' . base64_encode($bgSvg);
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        /* ====== FONT (file .ttf ada di public/fonts) ====== */
        @font-face {
            font-family: 'Cormorant';
            font-style: normal;
            font-weight: bold;
            src: url('{{ $font('CormorantGaramond-Bold.ttf') }}') format('truetype');
        }
        @font-face {
            font-family: 'CormorantSB';
            font-style: normal;
            font-weight: normal;
            src: url('{{ $font('CormorantGaramond-SemiBold.ttf') }}') format('truetype');
        }
        @font-face {
            font-family: 'GreatVibes';
            font-style: normal;
            font-weight: normal;
            src: url('{{ $font('GreatVibes-Regular.ttf') }}') format('truetype');
        }
        @font-face {
            font-family: 'Outfit';
            font-style: normal;
            font-weight: normal;
            src: url('{{ $font('Outfit-Regular.ttf') }}') format('truetype');
        }
        @font-face {
            font-family: 'Outfit';
            font-style: normal;
            font-weight: bold;
            src: url('{{ $font('Outfit-Bold.ttf') }}') format('truetype');
        }

        @page {
            size: A4 landscape;
            margin: 0;
        }

- { box-sizing: border-box; }

        html, body {
            margin: 0;
            padding: 0;
            width: 297mm;
            height: 209mm; /* sedikit < 210mm supaya DomPDF tidak membuat halaman kosong ke-2 */
            background: #ffffff;
            font-family: 'Outfit', 'DejaVu Sans', sans-serif;
        }

        .page {
            position: relative;
            width: 297mm;
            height: 209mm;
            overflow: hidden;
            background: #ffffff;
        }

        .bg-vector {
            position: absolute;
            top: 0;
            left: 0;
            width: 297mm;
            height: 210mm;
        }

        /* ====== LOGO ====== */
        .logo-area {
            position: absolute;
            left: 19.5mm;
            top: 24mm;
            width: 65mm;
        }
        .logo-area img {
            width: 100%;
            height: auto;
            display: block;
        }
        .logo-fallback {
            font-family: 'Cormorant', 'DejaVu Serif', serif;
            font-weight: bold;
            font-size: 14pt;
            color: #ffffff;
            text-align: center;
            padding-top: 22mm;
        }

        /* ====== HEADER KANAN ATAS ====== */
        .company-header {
            position: absolute;
            top: 11.4mm;
            right: 15mm;
            font-family: 'CormorantSB', 'DejaVu Serif', serif;
            font-size: 19pt;
            line-height: 8mm;
            color: #111111;
            white-space: nowrap;
        }

        /* ====== JUDUL ====== */
        .title {
            position: absolute;
            left: 99mm;
            top: 20.75mm;
            font-family: 'Cormorant', 'DejaVu Serif', serif;
            font-weight: bold;
            font-size: 54pt;
            line-height: 19.6mm;
            letter-spacing: 4pt;
            color: #111111;
            white-space: nowrap;
        }

        .given {
            position: absolute;
            left: 99.2mm;
            top: 67.3mm;
            font-family: 'Outfit', 'DejaVu Sans', sans-serif;
            font-weight: bold;
            font-size: 15.5pt;
            line-height: 8mm;
            letter-spacing: 0.3mm;
            color: #111111;
            white-space: nowrap;
        }

        /* ====== NAMA PESERTA ====== */
        .participant {
            position: absolute;
            left: 99mm;
            width: 170mm;
            font-family: 'GreatVibes', 'DejaVu Serif', serif;
            line-height: {{ $lhNamaMm }}mm;
            color: #c9a13b;
            white-space: nowrap;
        }

        .participant-line {
            position: absolute;
            left: 100.5mm;
            top: 106.6mm;
            width: 142.5mm;
            height: 0.6mm;
            background: #d8b45a;
        }

        /* ====== DESKRIPSI ====== */
        .description {
            position: absolute;
            left: 99.2mm;
            top: 113.7mm;
            font-family: 'Outfit', 'DejaVu Sans', sans-serif;
            font-size: 13.5pt;
            line-height: 6.7mm;
            color: #1a1a1a;
            white-space: nowrap;
        }

        .issued {
            position: absolute;
            left: 104.5mm;
            top: 132.7mm;
            font-family: 'Outfit', 'DejaVu Sans', sans-serif;
            font-size: 13.5pt;
            line-height: 6.7mm;
            color: #1a1a1a;
            white-space: nowrap;
        }

        /* ====== TANDA TANGAN ====== */
        .signature-image-wrap {
            position: absolute;
            left: 99.1mm;
            top: 148.5mm;
            width: 66.7mm;
            height: 24mm;
            text-align: center;
        }
        .signature-image {
            height: 24mm;
            width: auto;
        }

        .signature-line {
            position: absolute;
            left: 99.1mm;
            top: 173.4mm;
            width: 66.7mm;
            height: 0.3mm;
            background: #222222;
        }

        .mentor-name {
            position: absolute;
            left: 99.1mm;
            top: 172.4mm;
            width: 66.7mm;
            text-align: center;
            font-family: 'Outfit', 'DejaVu Sans', sans-serif;
            font-weight: bold;
            font-size: 14pt;
            line-height: 6mm;
            text-transform: uppercase;
            color: #111111;
        }

        .mentor-label {
            position: absolute;
            left: 99.1mm;
            top: 178.6mm;
            width: 66.7mm;
            text-align: center;
            font-family: 'Outfit', 'DejaVu Sans', sans-serif;
            font-size: 14pt;
            line-height: 6mm;
            color: #222222;
        }
    </style>
</head>

<body>
    <div class="page">

        {{-- Bingkai gradasi + ornamen lengkung --}}
        <img class="bg-vector" src="{{ $bgSvgBase64 }}" alt="">

        {{-- Logo --}}
        <div class="logo-area">
            @if($logoPath)
                <img src="{{ $logoPath }}" alt="Logo Equityworld Futures">
            @else
                <div class="logo-fallback">EQUITYWORLD<br>FUTURES</div>
            @endif
        </div>

        {{-- Nama perusahaan --}}
        <div class="company-header">PT Equityworld Futures</div>

        {{-- Judul --}}
        <div class="title">SERTIFIKAT</div>
        <div class="title" style="top: 40.35mm;">MAGANG</div>

        <div class="given">DIBERIKAN KEPADA</div>

        {{-- Nama peserta --}}
        <div class="participant"
             style="top: {{ number_format($topNamaMm, 2, '.', '') }}mm; font-size: {{ number_format($ukuranNama, 1, '.', '') }}pt;">{{ $namaTampil }}</div>
        <div class="participant-line"></div>

        {{-- Deskripsi --}}
        <div class="description">Telah mengikuti dan menyelesaikan Program Magang di</div>
        <div class="description" style="top: 120.4mm;">PT Equityworld Futures pada tanggal {{ $periodeMagang }}</div>

        <div class="issued">Surabaya, {{ $tanggalTerbitFormatted }}</div>

        {{-- Tanda tangan mentor --}}
        @if($ttdPath)
            <div class="signature-image-wrap"
                 style="top: {{ number_format($ttdBawahMm - $ttdHmm, 2, '.', '') }}mm; height: {{ number_format($ttdHmm, 2, '.', '') }}mm; left: {{ number_format($ttdWrapL, 2, '.', '') }}mm; width: {{ number_format($ttdWrapW, 2, '.', '') }}mm;">
                <img class="signature-image" src="{{ $ttdSrc }}" alt="Tanda tangan mentor"
                     style="height: {{ number_format($ttdHmm, 2, '.', '') }}mm; @if($ttdWmm) width: {{ number_format($ttdWmm, 2, '.', '') }}mm; @else width: auto; @endif">
            </div>
        @endif
        <div class="signature-line"></div>
        <div class="mentor-name">{{ $namaMentor }}</div>
        <div class="mentor-label">Mentor</div>

    </div>
</body>
</html>