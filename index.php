<?php
// ==========================
// DATA BIODATA — ganti isi variabel di bawah ini sesuai data kamu
// ==========================
$nama     = "Zwei maun ramadhan";
$profesi  = "Pelajar | Web Developer Pemula | Calon Software Engineer"; // dipisah "|" -> jadi efek mengetik bergantian
$tempat   = "Ponorogo";
$tanggal  = "7 September 2008";
$jk       = "Laki-laki";
$alamat   = "Jl. Syuhada desa. ngunut kec.babadan, kab. Ponorogo";
$email    = "zweimaun@gmail.com";
$hp       = "089655028090";
$hobi     = ["Programming", "Gaming", "Membaca"];
$cita     = "Software Developer";
$foto     = "zweiii.jpeg"; // taruh file foto di folder yang sama

$tentang = "Halo! Saya adalah seorang pelajar yang memiliki minat dalam bidang teknologi, khususnya pemrograman web. Saat ini saya sedang mempelajari HTML, CSS, Bootstrap, JavaScript, PHP, dan Laravel.";

$pendidikan = [
    ["jenjang" => "SMK PGRI 2 PONOROGO", "tahun" => "2024 — Sekarang", "ket" => "Fokus pada pemrograman web & basis data"],
    ["jenjang" => "Pondok Badi usy syamsi",                     "tahun" => "2020 — 2023",     "ket" => "Pelajar"],
    ["jenjang" => "MI AL-HIKMAH",                       "tahun" => "2014 — 2020",     "ket" => "Pelajar"],
];

$keahlian = [
    "HTML"            => 90,
    "CSS & Bootstrap" => 85,
    "PHP"             => 75,
    "Laravel"         => 70,
];

$sosial = [
    "github"    => ["label" => "GitHub",    "url" => "#", "icon" => "bi-github"],
    "linkedin"  => ["label" => "LinkedIn",  "url" => "#", "icon" => "bi-linkedin"],
    "instagram" => ["label" => "Instagram", "url" => "#", "icon" => "bi-instagram"],
    "whatsapp"  => ["label" => "WhatsApp",  "url" => "#", "icon" => "bi-whatsapp"],
];

function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
$profesiArr = array_map('trim', explode('|', $profesi));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Biodata — <?= e($nama) ?></title>
<meta name="description" content="Biodata digital <?= e($nama) ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="nav-glass">
  <div class="nav-inner">
    <a href="#top" class="brand"><span class="brand-dot"></span><?= e($nama) ?></a>
    <input type="checkbox" id="nav-toggle" class="nav-toggle-check">
    <label for="nav-toggle" class="nav-toggle-btn"><span></span></label>
    <div class="nav-links">
      <a href="#tentang">Tentang</a>
      <a href="#pendidikan">Pendidikan</a>
      <a href="#keahlian">Keahlian</a>
      <a href="#kontak">Kontak</a>
      <button class="btn-cv" onclick="window.print()"><i class="bi bi-download"></i> Unduh CV</button>
    </div>
  </div>
</nav>

<!-- ===== HERO ===== -->
<header class="hero" id="top">
  <div class="hero-inner">
    <div class="hero-text">
      <p class="eyebrow">// biodata-digital</p>
      <h1>Halo, saya <span class="accent"><?= e($nama) ?></span></h1>
      <p class="role"><span id="typewriter"></span><span class="cursor">|</span></p>
      <p class="lede"><?= e($tentang) ?></p>
      <div class="hero-actions">
        <a href="#kontak" class="btn-primary"><i class="bi bi-chat-dots"></i> Hubungi Saya</a>
        <button class="btn-outline" onclick="window.print()"><i class="bi bi-download"></i> Unduh CV</button>
      </div>
      <div class="hero-social">
        <?php foreach ($sosial as $s): ?>
          <a href="<?= e($s['url']) ?>" aria-label="<?= e($s['label']) ?>" title="<?= e($s['label']) ?>"><i class="bi <?= e($s['icon']) ?>"></i></a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="hero-photo">
      <div class="photo-ring">
        <img src="<?= e($foto) ?>" alt="Foto <?= e($nama) ?>"
             onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=<?= urlencode($nama) ?>&background=1B1F3B&color=FBF9F6&size=480&bold=true';">
      </div>
      <span class="badge-float"><i class="bi bi-mortarboard"></i> Cita-cita: <?= e($cita) ?></span>
    </div>
  </div>
</header>

<main class="container">

  <!-- ===== DATA DIRI ===== -->
  <section class="panel" id="tentang">
    <h2 class="section-title"><span class="tag-no">01</span>Data Diri</h2>
    <div class="data-grid">
      <div class="data-item"><span class="k"><i class="bi bi-person"></i> Nama</span><span class="v"><?= e($nama) ?></span></div>
      <div class="data-item"><span class="k"><i class="bi bi-cake2"></i> Tempat, Tgl Lahir</span><span class="v"><?= e($tempat) ?>, <?= e($tanggal) ?></span></div>
      <div class="data-item"><span class="k"><i class="bi bi-gender-ambiguous"></i> Jenis Kelamin</span><span class="v"><?= e($jk) ?></span></div>
      <div class="data-item"><span class="k"><i class="bi bi-geo-alt"></i> Alamat</span><span class="v"><?= e($alamat) ?></span></div>
      <div class="data-item"><span class="k"><i class="bi bi-envelope"></i> Email</span><span class="v"><?= e($email) ?></span></div>
      <div class="data-item"><span class="k"><i class="bi bi-telephone"></i> No. HP</span><span class="v"><?= e($hp) ?></span></div>
      <div class="data-item full">
        <span class="k"><i class="bi bi-controller"></i> Hobi</span>
        <span class="v chips">
          <?php foreach ($hobi as $h): ?><span class="chip"><?= e($h) ?></span><?php endforeach; ?>
        </span>
      </div>
    </div>
  </section>

  <!-- ===== PENDIDIKAN ===== -->
  <section class="panel" id="pendidikan">
    <h2 class="section-title"><span class="tag-no">02</span>Riwayat Pendidikan</h2>
    <div class="timeline">
      <?php foreach ($pendidikan as $i => $p): ?>
        <div class="tl-item">
          <div class="tl-dot"></div>
          <div class="tl-content">
            <span class="tl-tahun"><?= e($p['tahun']) ?></span>
            <h3><?= e($p['jenjang']) ?></h3>
            <?php if (!empty($p['ket'])): ?><p><?= e($p['ket']) ?></p><?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- ===== KEAHLIAN ===== -->
  <section class="panel" id="keahlian">
    <h2 class="section-title"><span class="tag-no">03</span>Keahlian</h2>
    <div class="skill-grid">
      <?php foreach ($keahlian as $skill => $nilai): ?>
        <div class="skill-card">
          <div class="ring" style="--p:<?= (int) $nilai ?>">
            <span class="ring-value" data-target="<?= (int) $nilai ?>">0%</span>
          </div>
          <p class="skill-name"><?= e($skill) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- ===== KONTAK ===== -->
  <section class="panel cta" id="kontak">
    <h2 class="section-title light"><span class="tag-no">04</span>Mari Terhubung</h2>
    <p class="cta-text">Terbuka untuk kesempatan magang, kolaborasi proyek, atau sekadar ngobrol soal teknologi.</p>
    <div class="cta-grid">
      <a href="mailto:<?= e($email) ?>" class="cta-card">
        <i class="bi bi-envelope-paper"></i>
        <span class="k">Email</span>
        <span class="v"><?= e($email) ?></span>
      </a>
      <a href="tel:<?= e($hp) ?>" class="cta-card">
        <i class="bi bi-telephone-forward"></i>
        <span class="k">Telepon</span>
        <span class="v"><?= e($hp) ?></span>
      </a>
      <?php foreach ($sosial as $s): ?>
        <a href="<?= e($s['url']) ?>" class="cta-card">
          <i class="bi <?= e($s['icon']) ?>"></i>
          <span class="k"><?= e($s['label']) ?></span>
          <span class="v">Kunjungi profil</span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

</main>

<footer class="site-footer">
  <p>&copy; <?= date("Y") ?> <?= e($nama) ?>. Dibuat dengan PHP &amp; secangkir kopi.</p>
</footer>

<script>
  const roles = <?= json_encode($profesiArr) ?>;
  // ===== Efek mengetik bergantian untuk daftar profesi =====
(function typewriter() {
  const el = document.getElementById('typewriter');
  if (!el || !window.roles || roles.length === 0) return;

  let roleIndex = 0, charIndex = 0, deleting = false;
  const TYPE_SPEED = 55, DELETE_SPEED = 30, HOLD = 1200;

  function tick() {
    const current = roles[roleIndex];

    if (!deleting) {
      charIndex++;
      el.textContent = current.slice(0, charIndex);
      if (charIndex === current.length) {
        deleting = true;
        return setTimeout(tick, HOLD);
      }
    } else {
      charIndex--;
      el.textContent = current.slice(0, charIndex);
      if (charIndex === 0) {
        deleting = false;
        roleIndex = (roleIndex + 1) % roles.length;
      }
    }
    setTimeout(tick, deleting ? DELETE_SPEED : TYPE_SPEED);
  }
  tick();
})();

// ===== Tutup menu mobile saat link diklik =====
document.querySelectorAll('.nav-links a').forEach(link => {
  link.addEventListener('click', () => {
    const toggle = document.getElementById('nav-toggle');
    if (toggle) toggle.checked = false;
  });
});

// ===== Navbar berubah saat scroll =====
const nav = document.querySelector('.nav-glass');
window.addEventListener('scroll', () => {
  if (window.scrollY > 30) nav.classList.add('scrolled');
  else nav.classList.remove('scrolled');
});

// ===== Animasi kartu skill + angka saat masuk viewport =====
function animateCount(el, target, duration = 900) {
  const start = performance.now();
  function step(now) {
    const progress = Math.min((now - start) / duration, 1);
    const value = Math.round(progress * target);
    el.textContent = value + '%';
    if (progress < 1) requestAnimationFrame(step);
  }
  requestAnimationFrame(step);
}

const skillCards = document.querySelectorAll('.skill-card');
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('in-view');
      const valueEl = entry.target.querySelector('.ring-value');
      if (valueEl) animateCount(valueEl, parseInt(valueEl.dataset.target, 10));
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.35 });
skillCards.forEach(c => observer.observe(c));

// Timeline entries juga fade-in saat scroll
const tlItems = document.querySelectorAll('.tl-item');
const tlObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('in-view');
      tlObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.3 });
tlItems.forEach(i => tlObserver.observe(i));

</script>
<script src="script.js"></script>
</body>
</html>
