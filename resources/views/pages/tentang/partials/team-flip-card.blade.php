{{-- resources/views/pages/tentang/partials/team-flip-card.blade.php --}}

@once
@push('styles')
<style>
  @keyframes gmBouncyFloat {
    0%, 100% {
      transform: translate3d(0, 0, 0) scale(.94);
      opacity: .6;
    }
    50% {
      transform: translate3d(5px, -9px, 0) scale(1.12);
      opacity: 1;
    }
  }

  /* =====================================================================
     KARTU REMI (.gm-pk) — LURUS & BOUNCY SMOOTH TERPUSAT DI PARTIAL
     ===================================================================== */
  [data-pk-hand] .gm-pk,
  .gm-pk {
    --gm-bounce: cubic-bezier(.28, 1.38, .45, 1);
    --gm-ease-out: cubic-bezier(.22, 1, .36, 1);
    transform: translate3d(0, var(--y, 0rem), 0) rotate(0deg) scale(1) !important;
    box-shadow: 5px 5px 0 var(--gm-ink, #111111);
    transition:
      transform .3s var(--gm-ease-out),
      box-shadow .26s var(--gm-ease-out) !important;
  }
  [data-pk-hand] .gm-pk:hover,
  .gm-pk:hover {
    transform: translate3d(0, calc(var(--y, 0rem) - .85rem), 0) rotate(0deg) scale(1.04) !important;
    box-shadow: 8px 8px 0 var(--gm-orange, #f97316);
    transition:
      transform .38s var(--gm-bounce),
      box-shadow .32s var(--gm-ease-out) !important;
    z-index: 3;
  }
  [data-pk-hand] .gm-pk:active,
  .gm-pk:active {
    transform: translate3d(0, calc(var(--y, 0rem) + .2rem), 0) rotate(0deg) scale(.98) !important;
    box-shadow: 3px 3px 0 var(--gm-ink, #111111);
    transition:
      transform .12s var(--gm-ease-out),
      box-shadow .12s var(--gm-ease-out) !important;
  }

  .gm-pk-frame img {
    transition: transform .42s cubic-bezier(.22, 1, .36, 1) !important;
  }
  .gm-pk:hover .gm-pk-frame img {
    transform: scale(1.06) !important;
  }

  .gm-pk-name {
    rotate: 0deg !important;
    transition: transform .34s cubic-bezier(.28, 1.38, .45, 1) !important;
  }
  .gm-pk:hover .gm-pk-name {
    transform: translateY(-2px) scale(1.015) !important;
  }

  .gm-pk-sp {
    animation: gmBouncyFloat 5.5s ease-in-out infinite !important;
  }

  /* Animasi "kartu dibagikan" (deal) — lurus & bouncy mulus saat masuk layar */
  [data-pk-hand].deal .gm-pk {
    opacity: 0 !important;
    transform: translate3d(0, 2.2rem, 0) rotate(0deg) scale(.86) !important;
    transition:
      opacity .4s cubic-bezier(.22, 1, .36, 1) calc(var(--i, 0) * .075s),
      transform .62s cubic-bezier(.28, 1.38, .45, 1) calc(var(--i, 0) * .075s) !important;
  }
  [data-pk-hand].deal.in .gm-pk {
    opacity: 1 !important;
    transform: translate3d(0, var(--y, 0rem), 0) rotate(0deg) scale(1) !important;
  }

  /* =====================================================================
     OVERLAY FLIP + ZOOM DETAIL ANGGOTA TIM
     ===================================================================== */
  .gm-mflip-stage {
    --gm-orange: #f97316;
    --gm-orange-d: #ea580c;
    --gm-ink: #111111;
    --gm-bounce: cubic-bezier(.28, 1.38, .45, 1);
    position: fixed;
    top: var(--nav-h, 4rem);
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 45;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem 1rem 1.5rem;
    opacity: 0;
    pointer-events: none;
    transition: opacity .22s ease;
  }
  .gm-mflip-stage.is-open {
    opacity: 1;
    pointer-events: auto;
  }
  .gm-mflip-backdrop {
    position: fixed;
    top: var(--nav-h, 4rem);
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(20, 20, 20, .52);
    backdrop-filter: blur(4px);
  }
  .gm-mflip-zoom {
    position: relative;
    z-index: 2;
    width: min(325px, 92vw);
    perspective: 1400px;
    transform: translateY(20px) scale(.88);
    transition: transform .36s var(--gm-bounce);
  }
  .gm-mflip-stage.is-open .gm-mflip-zoom {
    transform: translateY(0) scale(1);
  }
  .gm-mflip-close {
    position: absolute;
    top: .55rem;
    right: .55rem;
    z-index: 20;
    width: 30px;
    height: 30px;
    border-radius: 999px;
    border: 2px solid var(--gm-ink);
    background: var(--gm-orange);
    color: #fff;
    box-shadow: 2px 2px 0 var(--gm-ink);
    font-size: 1.05rem;
    line-height: 1;
    font-weight: 700;
    cursor: pointer;
    transition: transform .22s var(--gm-bounce), background .2s ease;
  }
  .gm-mflip-close:hover {
    background: var(--gm-ink);
    transform: scale(1.08);
  }
  .gm-mflip-card {
    display: grid;
    transform-style: preserve-3d;
    transition: transform .58s var(--gm-bounce);
  }
  .gm-mflip-stage.is-flipped .gm-mflip-card {
    transform: rotateY(180deg);
  }
  .gm-mflip-face {
    grid-area: 1 / 1;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
    border-radius: 1.15rem;
    border: 2px solid var(--gm-ink);
    box-shadow: 6px 6px 0 var(--gm-ink);
    overflow: hidden;
  }

  .gm-mflip-front {
    position: relative;
    height: 380px;
    padding: 1.45rem 1rem 1rem;
    background: #fff;
    display: flex;
    flex-direction: column;
    align-items: center;
  }
  .gm-mflip-front::before {
    content: "";
    position: absolute;
    inset: .45rem;
    border: 1.5px dashed rgba(249,115,22,.6);
    border-radius: .8rem;
    pointer-events: none;
  }
  .gm-mflip-front-photo {
    width: 100%;
    flex: 1;
    min-height: 0;
    border: 2px solid var(--gm-ink);
    border-radius: 999px 999px .9rem .9rem;
    background: #ffedd5;
    box-shadow: 3px 3px 0 var(--gm-orange);
    overflow: hidden;
    display: grid;
    place-items: center;
  }
  .gm-mflip-front-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .gm-mflip-front-foot {
    position: relative;
    z-index: 2;
    width: calc(100% + .6rem);
    margin-top: -.85rem;
    padding: .45rem .6rem;
    text-align: center;
    background: #fff;
    border: 2px solid var(--gm-ink);
    border-radius: .55rem;
    box-shadow: 2px 2px 0 var(--gm-ink);
  }
  .gm-mflip-front h3 {
    margin: 0;
    font-size: .95rem;
    font-weight: 700;
    color: var(--gm-ink);
  }
  .gm-mflip-front p {
    margin: .15rem 0 0;
    font-size: .72rem;
    font-weight: 700;
    color: var(--gm-orange-d);
  }

  .gm-mflip-back {
    transform: rotateY(180deg);
    min-height: 340px;
    padding: 1.1rem 1.15rem 1rem;
    background: #fff;
    display: flex;
    flex-direction: column;
    gap: .65rem;
  }
  .gm-mflip-head {
    display: flex;
    align-items: center;
    gap: .7rem;
    padding-right: 1.6rem;
    padding-bottom: .55rem;
    border-bottom: 1.5px dashed rgba(20,20,20,.16);
  }
  .gm-mflip-avatar {
    width: 46px;
    height: 46px;
    border-radius: .65rem;
    border: 2px solid var(--gm-ink);
    box-shadow: 2px 2px 0 var(--gm-orange);
    background: #ffedd5;
    overflow: hidden;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    font-weight: 800;
    color: var(--gm-ink);
  }
  .gm-mflip-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .gm-mflip-div {
    display: inline-block;
    padding: .12rem .5rem;
    border-radius: 999px;
    background: #fff7ed;
    border: 1.5px solid var(--gm-ink);
    color: var(--gm-orange-d);
    font-size: .64rem;
    font-weight: 800;
    margin-bottom: .15rem;
  }
  .gm-mflip-head h3 {
    margin: 0;
    font-size: .96rem;
    font-weight: 700;
    color: var(--gm-ink);
    line-height: 1.25;
  }
  .gm-mflip-head p {
    margin: .1rem 0 0;
    font-size: .73rem;
    color: #52525b;
    font-weight: 600;
  }
  .gm-mflip-bio {
    margin: 0;
    padding: 0;
    background: none;
    border: 0;
    border-radius: 0;
    box-shadow: none;
    font-size: .82rem;
    line-height: 1.52;
    color: #27272a;
  }
  .gm-mflip-label {
    display: block;
    font-size: .64rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .04em;
    color: #71717a;
    margin-bottom: .28rem;
  }
  .gm-mflip-programs {
    display: flex;
    flex-wrap: wrap;
    gap: .32rem;
  }
  .gm-mflip-chip {
    display: inline-block;
    padding: .2rem .52rem;
    border-radius: 999px;
    background: #fff7ed;
    border: 1.5px solid var(--gm-ink);
    color: var(--gm-ink);
    font-size: .69rem;
    font-weight: 700;
    text-decoration: none;
    transition: transform .2s var(--gm-bounce), background .2s ease, color .2s ease;
  }
  .gm-mflip-chip:hover {
    transform: translateY(-2px);
  }
  a.gm-mflip-chip:hover {
    background: var(--gm-orange);
    color: #fff;
  }
  .gm-mflip-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .6rem;
    margin-top: auto;
    padding-top: .55rem;
    border-top: 1.5px dashed rgba(20,20,20,.16);
  }
  .gm-mflip-link {
    font-size: .75rem;
    font-weight: 700;
    color: var(--gm-orange-d);
    text-decoration: none;
  }
  .gm-mflip-link:hover {
    text-decoration: underline;
  }
  .gm-mflip-back-btn {
    margin-left: auto;
    padding: .36rem .82rem;
    border-radius: 999px;
    border: 2px solid var(--gm-ink);
    background: var(--gm-ink);
    color: #fff;
    font: inherit;
    font-size: .72rem;
    font-weight: 700;
    cursor: pointer;
    transition: transform .22s var(--gm-bounce), background .2s ease;
  }
  .gm-mflip-back-btn:hover {
    background: var(--gm-orange);
    transform: scale(1.04);
  }

  @media (prefers-reduced-motion: reduce) {
    .gm-pk, .gm-pk-frame img, .gm-pk-name, .gm-pk-sp, .gm-mflip-chip, .gm-mflip-close, .gm-mflip-back-btn,
    .gm-mflip-stage, .gm-mflip-zoom, .gm-mflip-card { transition: none !important; animation: none !important; }
    [data-pk-hand].deal .gm-pk { opacity: 1 !important; transform: translate3d(0, var(--y, 0rem), 0) rotate(0deg) !important; transition: none !important; }
  }
</style>
@endpush

<div id="gmTeamFlipStage" class="gm-mflip-stage" aria-hidden="true">
  <div class="gm-mflip-backdrop" data-close-team></div>

  <div class="gm-mflip-zoom" role="dialog" aria-modal="true" aria-labelledby="gmTfNameBack">
    <div class="gm-mflip-card">
      {{-- Sisi Depan --}}
      <div class="gm-mflip-face gm-mflip-front">
        <button type="button" class="gm-mflip-close" data-close-team aria-label="Tutup detail anggota tim">×</button>
        <div class="gm-mflip-front-photo" id="gmTfFrontPhoto"></div>
        <div class="gm-mflip-front-foot">
          <h3 id="gmTfNameFront"></h3>
          <p id="gmTfRoleFront"></p>
        </div>
      </div>

      {{-- Sisi Belakang --}}
      <div class="gm-mflip-face gm-mflip-back">
        <button type="button" class="gm-mflip-close" data-close-team aria-label="Tutup detail anggota tim">×</button>
        <div class="gm-mflip-head">
          <div class="gm-mflip-avatar" id="gmTfAvatar"></div>
          <div>
            <span class="gm-mflip-div" id="gmTfDiv" style="display:none"></span>
            <h3 id="gmTfNameBack"></h3>
            <p id="gmTfRoleBack"></p>
          </div>
        </div>

        <p class="gm-mflip-bio" id="gmTfBio"></p>

        <div id="gmTfProgWrap" style="display:none">
          <span class="gm-mflip-label">Program Magang Dibimbing</span>
          <div class="gm-mflip-programs" id="gmTfPrograms"></div>
        </div>

        <div class="gm-mflip-foot">
          <a id="gmTfLink" href="#" target="_blank" rel="noopener noreferrer" class="gm-mflip-link" style="display:none">
            Profil LinkedIn ↗
          </a>
          <button type="button" class="gm-mflip-back-btn" data-close-team>Tutup</button>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
(function () {
  if (window.__gmTeamFlipBound) return;
  window.__gmTeamFlipBound = true;

  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const stage  = document.getElementById('gmTeamFlipStage');
  if (!stage) return;

  let flipTimer = null;

  if ('IntersectionObserver' in window && !reduce) {
    document.querySelectorAll('[data-pk-hand]').forEach(hand => {
      const cards = hand.querySelectorAll('.gm-pk');
      if (!cards.length) return;
      hand.classList.add('deal');
      const io = new IntersectionObserver(entries => {
        entries.forEach(en => {
          if (!en.isIntersecting) return;
          io.disconnect();
          requestAnimationFrame(() => {
            requestAnimationFrame(() => hand.classList.add('in'));
          });
          setTimeout(() => hand.classList.remove('deal', 'in'), cards.length * 75 + 850);
        });
      }, { threshold: 0.15 });
      io.observe(hand);
    });
  }

  const fillPhoto = (el, data, size) => {
    el.innerHTML = '';
    if (data.foto) {
      const img = document.createElement('img');
      img.src = data.foto;
      img.alt = data.nama || 'Anggota Tim';
      el.appendChild(img);
    } else {
      const span = document.createElement('span');
      span.textContent = data.huruf || '✦';
      span.style.fontSize = size;
      span.style.fontWeight = '800';
      el.appendChild(span);
    }
  };

  const openCard = (data) => {
    clearTimeout(flipTimer);

    const roleText = data.jabatan || data.bidang || data.peran || 'Anggota Tim';

    document.getElementById('gmTfNameFront').textContent = data.nama || 'Anggota Tim';
    document.getElementById('gmTfRoleFront').textContent = roleText;
    fillPhoto(document.getElementById('gmTfFrontPhoto'), data, '3.2rem');

    document.getElementById('gmTfNameBack').textContent = data.nama || 'Anggota Tim';
    document.getElementById('gmTfRoleBack').textContent = data.jabatan || data.peran || 'Anggota Tim';
    fillPhoto(document.getElementById('gmTfAvatar'), data, '1.25rem');

    const divEl = document.getElementById('gmTfDiv');
    const badgeText = data.bidang || data.peran || '';
    if (badgeText) {
      divEl.textContent = badgeText;
      divEl.style.display = 'inline-block';
    } else {
      divEl.style.display = 'none';
    }

    document.getElementById('gmTfBio').textContent =
      data.bio && String(data.bio).trim() !== ''
        ? data.bio
        : 'Berkontribusi dalam pengelolaan program dan pendampingan peserta di Galeri Magang.';

    const progWrap = document.getElementById('gmTfProgWrap');
    const progList = document.getElementById('gmTfPrograms');
    progList.innerHTML = '';
    if (Array.isArray(data.program) && data.program.length > 0) {
      data.program.forEach(p => {
        const isObj = typeof p === 'object' && p !== null;
        const label = isObj ? (p.nama || p.judul || '') : p;
        const url   = isObj ? (p.url || (p.id ? `/internship/${encodeURIComponent(p.id)}` : null)) : null;
        if (!label) return;
        const chip = document.createElement(url ? 'a' : 'span');
        chip.className = 'gm-mflip-chip';
        chip.textContent = label;
        if (url) chip.href = url;
        progList.appendChild(chip);
      });
      progWrap.style.display = progList.children.length > 0 ? 'block' : 'none';
    } else {
      progWrap.style.display = 'none';
    }

    const linkEl = document.getElementById('gmTfLink');
    if (data.tautan) {
      linkEl.href = data.tautan;
      linkEl.style.display = 'inline-flex';
    } else {
      linkEl.style.display = 'none';
    }

    stage.classList.remove('is-flipped');
    stage.classList.add('is-open');
    stage.setAttribute('aria-hidden', 'false');

    if (reduce) {
      stage.classList.add('is-flipped');
    } else {
      flipTimer = setTimeout(() => {
        stage.classList.add('is-flipped');
      }, 180);
    }
  };

  const closeCard = () => {
    clearTimeout(flipTimer);
    stage.classList.remove('is-flipped');
    flipTimer = setTimeout(() => {
      stage.classList.remove('is-open');
      stage.setAttribute('aria-hidden', 'true');
    }, reduce ? 0 : 220);
  };

  document.addEventListener('click', (e) => {
    if (e.target.closest('[data-close-team]')) {
      closeCard();
      return;
    }
    if (e.target.closest('a')) return;
    const card = e.target.closest('[data-team-card], [data-mentor-card]');
    if (!card) return;
    const raw = card.dataset.team || card.dataset.mentor || '{}';
    try {
      openCard(JSON.parse(raw));
    } catch (err) {}
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && stage.classList.contains('is-open')) {
      closeCard();
      return;
    }
    if (e.key === 'Enter' || e.key === ' ') {
      const card = e.target.closest('[data-team-card], [data-mentor-card]');
      if (!card) return;
      e.preventDefault();
      const raw = card.dataset.team || card.dataset.mentor || '{}';
      try {
        openCard(JSON.parse(raw));
      } catch (err) {}
    }
  });
})();
</script>
@endpush
@endonce