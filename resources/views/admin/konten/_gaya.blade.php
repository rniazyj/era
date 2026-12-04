{{-- resources/views/admin/konten/_gaya.blade.php
     Gaya halaman Konten Website dengan nuansa visual senada Dashboard Utama. --}}
<style>
  .kw, .kw * { box-sizing: border-box; }
  .kw { color: #18181b; max-width: 78rem; }
  @media (min-width: 1024px) { .kw { margin-top: 1.75rem; } }
  .kw a { text-decoration: none; }
  .kw h1, .kw h2, .kw h3, .kw p, .kw ul, .kw ol { margin: 0; padding: 0; }
  .kw ul, .kw ol { list-style: none; }

  /* ---------- header ---------- */
  .kw-crumb { display: flex; flex-wrap: wrap; align-items: center; gap: .4rem; margin-bottom: .55rem; font-size: .78rem; color: #71717a; }
  .kw-crumb a { color: #71717a; font-weight: 500; }
  .kw-crumb a:hover { color: #ea580c; }
  .kw-crumb b { color: #18181b; font-weight: 700; }
  .kw-head { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 1.35rem; }
  .kw-head .eyebrow { font-size: .6875rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; color: #ea580c; }
  .kw-head h1 { margin-top: .15rem; font-size: 1.65rem; font-weight: 800; letter-spacing: -.025em; color: #18181b; }
  .kw-head p { margin-top: .3rem; font-size: .85rem; color: #71717a; max-width: 40rem; }

  /* ---------- tata letak: dropdown kiri + panel kanan ---------- */
  .kw-layout { display: grid; grid-template-columns: 17.5rem minmax(0, 1fr); gap: 1.5rem; align-items: start; }
  .kw-side { position: sticky; top: 1.25rem; display: grid; gap: .8rem; }
  .kw-home {
    display: flex; align-items: center; justify-content: space-between; gap: .5rem;
    padding: .75rem 1rem; border: 1px solid rgba(24,24,27,.07); border-radius: 1.25rem;
    background: #fff; font-size: .82rem; font-weight: 700; color: #18181b; cursor: pointer;
    box-shadow: 0 8px 28px rgba(24,24,27,.05);
    transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease, background .22s ease, color .22s ease;
  }
  .kw-home:hover { transform: translateY(-2px); border-color: #fdba74; color: #ea580c; box-shadow: 0 12px 28px rgba(24,24,27,.08); }
  .kw-home.on { background: #18181b; border-color: #18181b; color: #fff; box-shadow: 0 10px 24px rgba(24,24,27,.14); }

  .kw-dd {
    border: 1px solid rgba(24,24,27,.07); border-radius: 1.5rem; background: #fff; overflow: hidden;
    box-shadow: 0 8px 28px rgba(24,24,27,.05);
  }
  .kw-dd-btn {
    width: 100%; display: flex; align-items: center; justify-content: space-between; gap: .5rem;
    padding: .9rem 1.05rem; border: 0; background: #fff; font: inherit; font-size: .86rem; font-weight: 800;
    color: #18181b; cursor: pointer; text-align: left; transition: background .2s ease, color .2s ease;
  }
  .kw-dd-btn:hover { background: #fff7ed; color: #ea580c; }
  .kw-dd.open .kw-dd-btn { background: linear-gradient(135deg, #ffedd5 0%, #fff7ed 100%); color: #c2410c; border-bottom: 1px solid rgba(249,115,22,.16); }
  .kw-dd-caret { font-size: .78rem; color: #71717a; transition: transform .2s ease; }
  .kw-dd.open .kw-dd-caret { transform: rotate(180deg); color: #ea580c; }
  .kw-dd-menu { display: none; padding: .45rem; }
  .kw-dd.open .kw-dd-menu { display: grid; gap: .2rem; }
  .kw-dd-item {
    width: 100%; display: flex; align-items: center; gap: .65rem;
    padding: .6rem .75rem; border: 0; border-radius: .9rem; background: transparent;
    font: inherit; font-size: .82rem; font-weight: 600; color: #3f3f46; cursor: pointer; text-align: left;
    transition: background .15s ease, color .15s ease;
  }
  .kw-dd-item i {
    flex: none; display: grid; place-items: center; width: 1.45rem; height: 1.45rem; border-radius: 999px;
    background: #fff7ed; font-size: .68rem; font-style: normal; font-weight: 800; color: #ea580c;
  }
  .kw-dd-item:hover { background: #fff7ed; color: #18181b; }
  .kw-dd-item.on { background: #18181b; color: #fff; font-weight: 700; }
  .kw-dd-item.on i { background: #f97316; color: #fff; }

  /* ---------- lobby / pengantar ---------- */
  .kw-lobby {
    border: 1px solid rgba(249,115,22,.22); border-radius: 1.75rem; background: #fff; overflow: hidden;
    box-shadow: 0 8px 28px rgba(24,24,27,.05);
  }
  .kw-lobby-hero {
    position: relative; overflow: hidden;
    padding: 1.65rem; background: linear-gradient(135deg, #ffedd5 0%, #fff7ed 55%, #fef3c7 100%);
    border-bottom: 1px solid rgba(249,115,22,.16);
  }
  .kw-lobby-hero::after {
    content: ""; position: absolute; right: -2rem; top: -2.5rem; width: 10rem; height: 10rem;
    border-radius: 999px; background: rgba(251, 146, 60, .28); pointer-events: none;
  }
  .kw-lobby-tag {
    position: relative; display: inline-block; padding: .22rem .7rem; border-radius: 999px;
    background: rgba(255,255,255,.85); color: #ea580c; font-size: .7rem; font-weight: 800;
    border: 1px solid rgba(249,115,22,.25);
  }
  .kw-lobby-hero h2 { position: relative; margin-top: .6rem; font-size: 1.3rem; font-weight: 800; letter-spacing: -.02em; color: #18181b; }
  .kw-lobby-hero p { position: relative; margin-top: .4rem; font-size: .85rem; color: #52525b; line-height: 1.6; max-width: 42rem; }
  .kw-lobby-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; padding: 1.4rem 1.65rem 1.65rem; }
  .kw-lbox {
    border: 1px solid rgba(24,24,27,.07); border-radius: 1.4rem; padding: 1.15rem; background: #faf9fc;
    display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;
    transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
  }
  .kw-lbox:hover { transform: translateY(-2px); border-color: rgba(249,115,22,.35); box-shadow: 0 12px 26px rgba(24,24,27,.07); }
  .kw-lbox h3 { font-size: 1rem; font-weight: 800; color: #18181b; }
  .kw-lbox p { margin-top: .3rem; font-size: .8rem; color: #71717a; line-height: 1.5; }
  .kw-lbox-links { display: flex; flex-wrap: wrap; gap: .45rem; }

  /* ---------- keterangan "tampil di mana" ---------- */
  .kw-where {
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .8rem;
    margin-bottom: 1rem; padding: .9rem 1.2rem; border-radius: 1.25rem;
    background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
    border: 1px solid rgba(249,115,22,.22); font-size: .84rem; color: #9a3412;
  }
  .kw-where strong { color: #18181b; font-weight: 800; }

  /* ---------- pesan ---------- */
  .kw-flash { display: flex; gap: .6rem; align-items: flex-start; margin-bottom: 1rem; padding: .8rem 1.05rem; border-radius: 1.1rem; font-size: .84rem; }
  .kw-flash.ok  { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
  .kw-flash.err { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
  .kw-flash ul { padding-left: 1.1rem; list-style: disc; }

  /* ---------- kartu & tabel ---------- */
  .kw-card {
    border: 1px solid rgba(24,24,27,.06); border-radius: 1.75rem; background: #fff; overflow: hidden;
    box-shadow: 0 8px 28px rgba(24,24,27,.05);
  }
  .kw-card + .kw-card { margin-top: 1rem; }
  .kw-card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.2rem 1.4rem; border-bottom: 1px solid rgba(24,24,27,.06); }
  .kw-card-head h2 { font-size: 1.05rem; font-weight: 800; color: #18181b; }
  .kw-card-head p { margin-top: .2rem; font-size: .8rem; color: #71717a; }
  .kw-table-wrap { overflow-x: auto; }
  .kw-table { width: 100%; border-collapse: collapse; font-size: .85rem; }
  .kw-table th { padding: .75rem 1.1rem; background: #faf9fc; font-size: .66rem; font-weight: 800; letter-spacing: .08em; text-align: left; text-transform: uppercase; color: #71717a; white-space: nowrap; }
  .kw-table td { padding: .85rem 1.1rem; border-top: 1px solid rgba(24,24,27,.06); vertical-align: middle; }
  .kw-table tr:hover td { background: #fffaf5; }
  .kw-table .utama { font-weight: 700; color: #18181b; }
  .kw-table .sub { display: block; max-width: 26rem; margin-top: .15rem; overflow: hidden; font-size: .78rem; color: #71717a; text-overflow: ellipsis; white-space: nowrap; }
  .kw-aksi { display: flex; gap: .45rem; justify-content: flex-end; }
  .kw-empty { padding: 2.75rem 1.25rem; text-align: center; font-size: .88rem; color: #71717a; }
  .kw-empty strong { display: block; margin-bottom: .3rem; color: #18181b; font-size: 1rem; font-weight: 800; }

  .kw-thumb { display: grid; place-items: center; width: 4.3rem; height: 2.9rem; border-radius: .75rem; background: #ffedd5; font-size: .72rem; font-weight: 800; color: #ea580c; object-fit: cover; }
  .kw-thumb.avatar { width: 2.9rem; height: 2.9rem; border-radius: 999px; background: #18181b; color: #fff; }
  .kw-badge { display: inline-block; padding: .2rem .65rem; border-radius: 999px; background: #fff7ed; font-size: .7rem; font-weight: 700; color: #ea580c; white-space: nowrap; }
  .kw-badge.ok { background: #ffedd5; color: #c2410c; }
  .kw-badge.off { background: #f4f4f5; color: #71717a; }

  /* ---------- tombol ---------- */
  .kw-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: .4rem;
    padding: .58rem 1.15rem; border: 1px solid transparent; border-radius: 999px;
    background: #f97316; font: inherit; font-size: .8rem; font-weight: 700; color: #fff; cursor: pointer;
    transition: background .2s ease, transform .25s ease, box-shadow .25s ease;
  }
  .kw-btn:hover { background: #ea580c; transform: translateY(-1px); box-shadow: 0 8px 18px -6px rgba(249,115,22,.55); }
  .kw-btn:active { transform: scale(.97); }
  .kw-btn.ghost { background: #fff; border-color: rgba(24,24,27,.14); color: #3f3f46; }
  .kw-btn.ghost:hover { background: #fff7ed; border-color: #fdba74; color: #ea580c; box-shadow: none; }
  .kw-btn.dark { background: #18181b; color: #fff; }
  .kw-btn.dark:hover { background: #f97316; color: #fff; }
  .kw-btn.danger { background: #fff; border-color: #fecaca; color: #b91c1c; }
  .kw-btn.danger:hover { background: #fef2f2; border-color: #b91c1c; box-shadow: none; }
  .kw-btn.sm { padding: .38rem .85rem; font-size: .75rem; }

  /* ---------- formulir ---------- */
  .kw-sec { padding: 1.35rem 1.4rem; }
  .kw-sec + .kw-sec { border-top: 1px solid rgba(24,24,27,.06); }
  .kw-sec-t { display: flex; align-items: center; gap: .6rem; margin-bottom: 1rem; font-size: .72rem; font-weight: 800; letter-spacing: .09em; text-transform: uppercase; color: #ea580c; }
  .kw-sec-t::after { content: ""; flex: 1; height: 1px; background: rgba(24,24,27,.07); }
  .kw-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.1rem 1.25rem; }
  .kw-field { display: flex; flex-direction: column; gap: .38rem; min-width: 0; }
  .kw-field.full { grid-column: 1 / -1; }
  .kw-field > label { font-size: .82rem; font-weight: 700; color: #18181b; }
  .kw-field > label b { color: #dc2626; }
  .kw-field input[type=text], .kw-field input[type=url], .kw-field input[type=number], .kw-field textarea {
    width: 100%; padding: .7rem .9rem; border: 1px solid rgba(24,24,27,.14); border-radius: .9rem;
    background: #faf9fc; font: inherit; font-size: .88rem; color: #18181b;
    transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
  }
  .kw-field textarea { min-height: 7.2rem; resize: vertical; line-height: 1.55; }
  .kw-field input:focus, .kw-field textarea:focus { outline: none; background: #fff; border-color: #f97316; box-shadow: 0 0 0 3px rgba(249,115,22,.16); }
  .kw-field.bad input, .kw-field.bad textarea { border-color: #dc2626; }
  .kw-hint { display: flex; justify-content: space-between; gap: .6rem; font-size: .75rem; color: #71717a; }
  .kw-count { flex: none; font-variant-numeric: tabular-nums; }
  .kw-err { font-size: .76rem; font-weight: 700; color: #dc2626; }
  .kw-check { display: inline-flex; align-items: center; gap: .55rem; font-size: .85rem; font-weight: 600; cursor: pointer; }
  .kw-check input { width: 1.05rem; height: 1.05rem; accent-color: #f97316; }
  .kw-switch { display: flex; gap: .75rem; align-items: flex-start; padding: .9rem 1.05rem; border: 1px solid rgba(24,24,27,.1); border-radius: 1.1rem; background: #faf9fc; cursor: pointer; }
  .kw-switch input { margin-top: .15rem; width: 1.1rem; height: 1.1rem; accent-color: #f97316; }
  .kw-switch strong { display: block; font-size: .85rem; font-weight: 700; color: #18181b; }
  .kw-switch span { font-size: .76rem; color: #71717a; }

  /* unggah foto */
  .kw-foto { display: flex; flex-wrap: wrap; gap: 1.15rem; align-items: center; }
  .kw-foto-prev { display: grid; place-items: center; width: 17rem; max-width: 100%; aspect-ratio: 16 / 10; border: 2px dashed rgba(249,115,22,.35); border-radius: 1.25rem; background: #fff7ed; overflow: hidden; font-size: .78rem; color: #9a3412; }
  .kw-foto-prev img { width: 100%; height: 100%; object-fit: cover; }
  .kw-foto-ctl { display: grid; gap: .55rem; justify-items: start; }
  .kw-foto-ctl .nama { max-width: 16rem; overflow: hidden; font-size: .76rem; color: #71717a; text-overflow: ellipsis; white-space: nowrap; }

  /* bar simpan menempel di bawah */
  .kw-savebar {
    position: sticky; bottom: 0; z-index: 5; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .8rem;
    padding: .95rem 1.4rem; border-top: 1px solid rgba(24,24,27,.07);
    background: rgba(255,255,255,.94); backdrop-filter: blur(8px);
  }
  .kw-savebar .info { font-size: .78rem; color: #71717a; }
  .kw-savebar .info.dirty { color: #ea580c; font-weight: 700; }
  .kw-savebar .tombol { display: flex; gap: .6rem; margin-left: auto; }

  @media (max-width: 960px) {
    .kw-layout { grid-template-columns: 1fr; }
    .kw-side { position: static; }
    .kw-lobby-grid { grid-template-columns: 1fr; }
  }
  @media (max-width: 720px) { .kw-grid { grid-template-columns: 1fr; } }
</style>