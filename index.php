<?php
/**
 * SI KLIPPA — Portal Resmi Desa Bandar Klippa
 * Halaman Utama (Dinamis terhubung MySQL + Fallback)
 */
$dbOk = false;
$dusunList = [];
$galeriList = [];
$beritaList = [];

if (file_exists(__DIR__ . '/config/db.php')) {
    try {
        require_once __DIR__ . '/config/db.php';
        $dbOk = true;

        // Fetch Dusun
        $stmt = $pdo->query("SELECT * FROM dusun ORDER BY nomor ASC");
        $dusunList = $stmt->fetchAll();

        // Fetch Galeri
        $stmt = $pdo->query("SELECT * FROM galeri ORDER BY urutan ASC, id DESC");
        $galeriList = $stmt->fetchAll();

        // Fetch Berita
        $stmt = $pdo->query("SELECT * FROM berita ORDER BY tanggal DESC, id DESC");
        $beritaList = $stmt->fetchAll();
    } catch (Exception $e) {
        $dbOk = false;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Desa Bandar Klippa — Kec. Percut Sei Tuan</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Zilla+Slab:ital,wght@0,400;0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,500&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css?v=1.7">
</head>
<body>
<a href="#main" class="skip-link">Lompat ke konten utama</a>

<header class="site" id="siteHeader">
  <div class="nav">
    <div class="brand">
      <div class="brand-mark" aria-hidden="true">
        <img src="logo.png" alt="Logo Desa Bandar Klippa">
      </div>
      <div class="brand-text">
        <div class="top">Desa Bandar Klippa</div>
      </div>
    </div>
    <button class="menu-toggle" aria-label="Buka menu">☰</button>
    <nav class="links">
      <a href="#profil" class="active">Profil Desa</a>
      <a href="#struktur">Struktur Desa</a>
      <a href="#layanan">Layanan</a>
      <a href="#berita">Berita</a>
      <a href="#galeri">Galeri</a>
      <a href="#lokasi">Lokasi</a>
      <a href="admin/login.php" class="btn-login">Login Operator</a>
    </nav>
  </div>
</header>

<main id="main">
  <!-- HERO -->
  <section class="hero">
    <div class="hero-inner" id="heroInner">
      <div class="reveal">
        <span class="eyebrow"><span class="dot"></span> Kec. Percut Sei Tuan · Kab. Deli Serdang</span>
        <h1>Membangun <em>Bandar Klippa</em><br>dari sawah ke sistem digital.</h1>
        <p class="lede">Portal resmi Pemerintah Desa Bandar Klippa — satu pintu untuk informasi struktur pemerintahan, layanan administrasi, dan dokumentasi kegiatan desa, kapan saja diakses warga.</p>
        <div class="hero-ctas">
          <a href="#struktur" class="btn-primary">Lihat Struktur Desa</a>
          <a href="#layanan" class="btn-secondary">Ajukan Layanan</a>
        </div>
        <div class="hero-stats">
          <div>
            <div class="num">20</div>
            <div class="lbl">Dusun</div>
          </div>
          <div>
            <div class="num">9.850</div>
            <div class="lbl">Jumlah penduduk</div>
          </div>
          <div>
            <div class="num">6,4 km²</div>
            <div class="lbl">Luas wilayah</div>
          </div>
          <div>
            <div class="num">27</div>
            <div class="lbl">Perangkat &amp; Kadus</div>
          </div>
        </div>
      </div>

    </div>

    <!-- terraced-circuit signature strip -->
    <div class="terrace" aria-hidden="true">
      <svg viewBox="0 0 1200 150" preserveAspectRatio="none">
        <path d="M0 90 Q150 60 300 85 Q450 110 600 80 Q750 55 900 90 Q1050 120 1200 75 L1200 150 L0 150 Z" fill="#E4C765" opacity="0.35"/>
        <path d="M0 110 Q150 85 300 105 Q450 125 600 100 Q750 80 900 110 Q1050 135 1200 100 L1200 150 L0 150 Z" fill="#1B5C53" opacity="0.5"/>
        <path d="M0 130 Q150 112 300 128 Q450 142 600 122 Q750 108 900 130 Q1050 145 1200 122 L1200 150 L0 150 Z" fill="#123A35"/>
        <g stroke="#C1602E" stroke-width="1.6" opacity="0.6" fill="none">
          <path d="M60 78 V50 H110 V30"/>
          <path d="M340 96 V64 H400 V40"/>
          <path d="M700 82 V52 H760 V28"/>
          <path d="M980 92 V60 H1040 V36"/>
        </g>
        <g fill="#C1602E" opacity="0.8">
          <circle cx="110" cy="30" r="3"/>
          <circle cx="400" cy="40" r="3"/>
          <circle cx="760" cy="28" r="3"/>
          <circle cx="1040" cy="36" r="3"/>
        </g>
      </svg>
    </div>
  </section>

  <!-- PROFIL / STATISTIK -->
  <section class="profil" id="profil">
    <div class="wrap">
      <div class="section-head reveal">
        <span class="kicker">Profil Desa</span>
        <h2>Bandar Klippa dalam angka</h2>
        <p>Data dasar kependudukan dan wilayah sebagai rujukan perencanaan pembangunan desa. Perbarui angka ini sesuai data Kartu Keluarga &amp; monografi desa terbaru.</p>
      </div>
      <div class="profil-grid">
        <div class="profil-card reveal">
          <div class="num">9.850</div>
          <div class="lbl">Jumlah penduduk</div>
          <div class="note">8.483 kepala keluarga</div>
        </div>
        <div class="profil-card reveal">
          <div class="num">20</div>
          <div class="lbl">Dusun</div>
          <div class="note">Dusun I–XX</div>
        </div>
        <div class="profil-card reveal">
          <div class="num">6,4 km²</div>
          <div class="lbl">Luas wilayah</div>
          <div class="note">Dataran rendah pesisir</div>
        </div>
      </div>
    </div>
  </section>

  <!-- STRUKTUR DESA -->
  <section id="struktur">
    <div class="wrap">
      <div class="section-head reveal">
        <span class="kicker">Struktur Pemerintahan</span>
        <h2>Struktur Desa Bandar Klippa</h2>
        <p>Susunan kepala desa, perangkat desa, hingga kepala dusun se-Desa Bandar Klippa.</p>
      </div>

      <div class="kades-card reveal">
        <div class="kades-avatar">KD</div>
        <div>
          <span class="kades-role">Kepala Desa</span>
          <h3>Suripno, S.H. M.H</h3>
          <p>Masa jabatan 2016 – 2028 · Kantor Desa Bandar Klippa</p>
        </div>
      </div>

      <h3 class="sub-heading reveal">Perangkat Desa</h3>
      <div class="perangkat-grid">
        <div class="perangkat-card reveal">
          <div class="perangkat-avatar">SD</div>
          <div><span class="perangkat-role">Sekretaris Desa</span><h4>Saring</h4></div>
        </div>
        <div class="perangkat-card reveal">
          <div class="perangkat-avatar">KU</div>
          <div><span class="perangkat-role">Kaur Umum &amp; Perencanaan</span><h4>Nama Kaur Umum</h4></div>
        </div>
        <div class="perangkat-card reveal">
          <div class="perangkat-avatar">KK</div>
          <div><span class="perangkat-role">Kaur Keuangan</span><h4>Diah Pratiwi</h4></div>
        </div>
        <div class="perangkat-card reveal">
          <div class="perangkat-avatar">KP</div>
          <div><span class="perangkat-role">Kasi Pemerintahan</span><h4>Zulmawarni</h4></div>
        </div>
        <div class="perangkat-card reveal">
          <div class="perangkat-avatar">KS</div>
          <div><span class="perangkat-role">Kasi Pembangunan</span><h4>Budi Sutikno, S.H.I</h4></div>
        </div>
      </div>

      <h3 class="sub-heading reveal">Kepala Dusun I – XX</h3>
      <p class="roster-note reveal">Direktori kepala dusun se-Desa Bandar Klippa, disusun berdasarkan nomor wilayah dusun.</p>
      <div class="dusun-grid" id="dusunGrid">
        <?php if (!empty($dusunList)): ?>
          <?php foreach ($dusunList as $d): ?>
            <div class="dusun-card reveal">
              <div class="dusun-badge"><?= htmlspecialchars($d['label_romawi']) ?></div>
              <div class="dusun-info">
                <span class="wilayah">Dusun <?= htmlspecialchars($d['label_romawi']) ?></span>
                <span class="nama"><?= htmlspecialchars($d['nama_kadus'] ?: '—') ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <!-- Fallback items -->
          <?php 
          $defaultDusun = [
            ['I','Arianto'],['II','Sarmadiono'],['III','Sutrisno'],['IV','Ngatemin'],
            ['V','Sumardi'],['VI','Dasrizal'],['VII','Tri Purwanto'],['VIII','Eka Syahputra'],
            ['IX','Abdul Rahman'],['X','Amjah'],['XI','Jono Santoso'],['XII','Saharuddin'],
            ['XIII','Halomoan MTD'],['XIV','M. Masrik'],['XV','M. Asnawi'],['XVI','Lokot M.S'],
            ['XVII','Suprianto'],['XVIII','Salidin Maha'],['XIX','M. Hanafi'],['XX','Warsito']
          ];
          foreach ($defaultDusun as $d): 
          ?>
            <div class="dusun-card reveal">
              <div class="dusun-badge"><?= $d[0] ?></div>
              <div class="dusun-info">
                <span class="wilayah">Dusun <?= $d[0] ?></span>
                <span class="nama"><?= $d[1] ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- GALERI -->
  <section id="galeri">
    <div class="wrap">
      <div class="section-head-slider reveal">
        <div class="section-head">
          <span class="kicker">Galeri Desa</span>
          <h2>Dokumentasi kegiatan desa</h2>
          <p>Kumpulan foto kegiatan, pembangunan, dan momen penting Desa Bandar Klippa. Geser untuk melihat foto lainnya, klik untuk memperbesar.</p>
        </div>
        <div class="slider-controls">
          <button type="button" class="slider-nav-btn" data-target="galeriTrack" data-dir="prev" aria-label="Geser Foto Sebelumnya">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="15 18 9 12 15 6"></polyline></svg>
          </button>
          <button type="button" class="slider-nav-btn" data-target="galeriTrack" data-dir="next" aria-label="Geser Foto Selanjutnya">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="9 18 15 12 9 6"></polyline></svg>
          </button>
        </div>
      </div>

      <div class="slider-track-wrap reveal">
        <div class="slider-track" id="galeriTrack">
          <?php if (!empty($galeriList)): ?>
            <?php foreach ($galeriList as $idx => $g): ?>
              <?php 
                $imgSrc = (strpos($g['filename'], 'data:image') === 0) 
                  ? $g['filename'] 
                  : 'assets/galeri/' . $g['filename'];
              ?>
              <div class="galeri-item" 
                   data-caption="<?= htmlspecialchars($g['caption']) ?>" 
                   style="background-image:url('<?= htmlspecialchars($imgSrc) ?>'), linear-gradient(135deg,#1B5C53,#123A35);">
                <span class="galeri-cap"><?= htmlspecialchars($g['caption']) ?></span>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <!-- Fallback items -->
            <div class="galeri-item" data-caption="Musyawarah Desa (Musdes)" style="background-image:url('assets/galeri-1.jpg'), linear-gradient(135deg,#1B5C53,#123A35);">
              <span class="galeri-cap">Musyawarah Desa (Musdes)</span>
            </div>
            <div class="galeri-item" data-caption="Gotong royong warga" style="background-image:url('assets/galeri-2.jpg'), linear-gradient(135deg,#C9A227,#C1602E);">
              <span class="galeri-cap">Gotong royong warga</span>
            </div>
            <div class="galeri-item" data-caption="Posyandu balita" style="background-image:url('assets/galeri-3.jpg'), linear-gradient(135deg,#8FC3B8,#1B5C53);">
              <span class="galeri-cap">Posyandu balita</span>
            </div>
            <div class="galeri-item" data-caption="Pembangunan jalan dusun" style="background-image:url('assets/galeri-4.jpg'), linear-gradient(135deg,#123A35,#0C2622);">
              <span class="galeri-cap">Pembangunan jalan dusun</span>
            </div>
            <div class="galeri-item" data-caption="Panen raya bersama petani" style="background-image:url('assets/galeri-5.jpg'), linear-gradient(135deg,#C1602E,#C9A227);">
              <span class="galeri-cap">Panen raya bersama petani</span>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <div class="lightbox" id="lightbox">
    <div class="lightbox-inner">
      <div class="lightbox-frame" id="lightboxFrame">
        <button class="lightbox-close" id="lightboxClose" aria-label="Tutup">&times;</button>
      </div>
      <div class="lightbox-cap" id="lightboxCap"></div>
    </div>
  </div>

  
  <!-- LAYANAN -->
  <section class="layanan" id="layanan">
    <div class="wrap">
      <div class="section-head reveal">
        <span class="kicker">Layanan Desa</span>
        <h2>Layanan SI Klippa untuk warga</h2>
        <p>Ajukan permohonan surat dan layanan administrasi tanpa perlu datang berkali-kali ke kantor desa.</p>
      </div>
      <div class="layanan-grid">
        <div class="layanan-card reveal">
          <div class="layanan-stub"><div class="layanan-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16v16H4z"/><path d="M4 4l8 8 8-8"/></svg></div></div>
          <div class="layanan-body">
            <span class="layanan-code">F-01</span>
            <h3>Surat Keterangan Domisili</h3>
            <p>Pengajuan &amp; cetak surat domisili dalam 3x24 jam kerja.</p>
          </div>
        </div>
        <div class="layanan-card reveal">
          <div class="layanan-stub"><div class="layanan-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 3h9l5 5v13H6z"/><path d="M15 3v5h5"/></svg></div></div>
          <div class="layanan-body">
            <span class="layanan-code">F-02</span>
            <h3>Surat Pengantar KTP/KK</h3>
            <p>Pengantar administrasi kependudukan terintegrasi Dukcapil.</p>
          </div>
        </div>
        <div class="layanan-card reveal">
          <div class="layanan-stub"><div class="layanan-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 12h18M3 6h18M3 18h18"/></svg></div></div>
          <div class="layanan-body">
            <span class="layanan-code">F-03</span>
            <h3>Transparansi APBDes</h3>
            <p>Pantau realisasi anggaran &amp; program kerja desa per triwulan.</p>
          </div>
        </div>
        <div class="layanan-card reveal">
          <div class="layanan-stub"><div class="layanan-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s-7-4.5-7-10a7 7 0 0 1 14 0c0 5.5-7 10-7 10z"/><circle cx="12" cy="11" r="2.5"/></svg></div></div>
          <div class="layanan-body">
            <span class="layanan-code">F-04</span>
            <h3>Pengaduan &amp; Aspirasi</h3>
            <p>Sampaikan laporan atau usulan langsung ke perangkat desa.</p>
          </div>
        </div>
      </div>

      <div class="faq">
        <h3 class="sub-heading reveal" style="margin-top:36px;">Pertanyaan Umum</h3>
        <div class="faq-list">
          <div class="faq-item reveal" data-open="false">
            <button class="faq-q" aria-expanded="false">
              <span>Berapa lama surat keterangan selesai diproses?</span>
              <span class="faq-plus" aria-hidden="true"></span>
            </button>
            <div class="faq-a"><p>Sebagian besar surat pengantar terbit dalam 1x24 jam kerja setelah pengajuan lengkap dan disetujui Kepala Dusun setempat.</p></div>
          </div>
          <div class="faq-item reveal" data-open="false">
            <button class="faq-q" aria-expanded="false">
              <span>Apakah pengajuan bisa dilakukan tanpa datang ke kantor desa?</span>
              <span class="faq-plus" aria-hidden="true"></span>
            </button>
            <div class="faq-a"><p>Bisa. Isi formulir pada layanan yang dituju, unggah berkas pendukung, lalu pantau statusnya secara daring. Pengambilan dokumen tetap di kantor desa atau melalui Kepala Dusun.</p></div>
          </div>
          <div class="faq-item reveal" data-open="false">
            <button class="faq-q" aria-expanded="false">
              <span>Dokumen apa saja yang perlu disiapkan?</span>
              <span class="faq-plus" aria-hidden="true"></span>
            </button>
            <div class="faq-a"><p>Umumnya KTP, KK, dan surat pengantar RT/dusun. Persyaratan spesifik ditampilkan pada masing-masing formulir layanan.</p></div>
          </div>
          <div class="faq-item reveal" data-open="false">
            <button class="faq-q" aria-expanded="false">
              <span>Bagaimana cara menyampaikan pengaduan atau aspirasi?</span>
              <span class="faq-plus" aria-hidden="true"></span>
            </button>
            <div class="faq-a"><p>Gunakan formulir Pengaduan &amp; Aspirasi di atas, atau sampaikan langsung pada Musyawarah Dusun/Desa berikutnya.</p></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- BERITA -->
  <section id="berita">
    <div class="wrap">
      <div class="section-head-slider reveal">
        <div class="section-head">
          <span class="kicker">Kabar Desa</span>
          <h2>Berita &amp; pengumuman terbaru</h2>
          <p>Informasi kegiatan, musyawarah, dan pengumuman resmi dari Pemerintah Desa Bandar Klippa. Geser untuk melihat berita lainnya.</p>
        </div>
        <div class="slider-controls">
          <button type="button" class="slider-nav-btn" data-target="beritaTrack" data-dir="prev" aria-label="Geser Berita Sebelumnya">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="15 18 9 12 15 6"></polyline></svg>
          </button>
          <button type="button" class="slider-nav-btn" data-target="beritaTrack" data-dir="next" aria-label="Geser Berita Selanjutnya">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="9 18 15 12 9 6"></polyline></svg>
          </button>
        </div>
      </div>

      <div class="slider-track-wrap reveal">
        <div class="slider-track" id="beritaTrack">
          <?php if (!empty($beritaList)): ?>
            <?php foreach ($beritaList as $b): ?>
              <article class="berita-card">
                <?php 
                  $imgUrl = '';
                  if (!empty($b['gambar'])) {
                      if (strpos($b['gambar'], 'data:image') === 0) {
                          $imgUrl = $b['gambar'];
                      } elseif (file_exists(__DIR__ . '/assets/berita/' . $b['gambar'])) {
                          $imgUrl = 'assets/berita/' . $b['gambar'];
                      }
                  }
                ?>
                <?php if ($imgUrl): ?>
                  <div class="berita-thumb" style="background-image:url('<?= htmlspecialchars($imgUrl) ?>');background-size:cover;background-position:center;"></div>
                <?php else: ?>
                  <div class="berita-thumb" style="background:linear-gradient(135deg,var(--teal),var(--ink))"></div>
                <?php endif; ?>
                <div class="berita-body">
                  <div class="berita-date"><?= date('d F Y', strtotime($b['tanggal'])) ?></div>
                  <h3><?= htmlspecialchars($b['judul']) ?></h3>
                  <p><?= htmlspecialchars($b['isi']) ?></p>
                </div>
              </article>
            <?php endforeach; ?>
          <?php else: ?>
            <!-- Fallback items -->
            <article class="berita-card">
              <div class="berita-thumb"></div>
              <div class="berita-body">
                <div class="berita-date">10 Juli 2026</div>
                <h3>Musdes Penetapan RKP Desa 2027 Digelar Awal Agustus</h3>
                <p>Seluruh kepala dusun &amp; tokoh masyarakat diundang menyusun prioritas program tahun depan.</p>
              </div>
            </article>
            <article class="berita-card">
              <div class="berita-thumb" style="background:linear-gradient(135deg,#E4C765,#C1602E)"></div>
              <div class="berita-body">
                <div class="berita-date">2 Juli 2026</div>
                <h3>Peluncuran Layanan Surat Daring SI Klippa</h3>
                <p>Warga kini dapat mengajukan surat keterangan tanpa datang ke kantor desa.</p>
              </div>
            </article>
            <article class="berita-card">
              <div class="berita-thumb" style="background:linear-gradient(135deg,#8FC3B8,#123A35)"></div>
              <div class="berita-body">
                <div class="berita-date">24 Juni 2026</div>
                <h3>Realisasi Dana Desa Triwulan II Tercapai 58%</h3>
                <p>Progres pembangunan jalan dusun dan program kesehatan sesuai target.</p>
              </div>
            </article>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>


  <!-- LOKASI -->
  <section class="lokasi" id="lokasi">
    <div class="wrap">
      <div class="section-head reveal">
        <span class="kicker">Lokasi &amp; Kontak</span>
        <h2>Kantor Desa Bandar Klippa</h2>
        <p>Pusat administrasi, pelayanan warga, dan koordinasi pemerintahan Desa Bandar Klippa.</p>
      </div>
      <div class="lokasi-grid">
        <!-- Info Card -->
        <div class="lokasi-card reveal">
          <div>
            <div class="lokasi-badge">
              <span class="dot-pulse"></span>
              Pusat Pelayanan Publik
            </div>
            <h3 class="lokasi-title">Informasi Kantor Desa</h3>
            
            <div class="lokasi-items">
              <div class="lokasi-item">
                <div class="lokasi-icon-box">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-7-10a7 7 0 0 1 14 0c0 5.5-7 10-7 10z"/><circle cx="12" cy="11" r="2.5"/></svg>
                </div>
                <div class="lokasi-item-text">
                  <div class="item-label">Alamat Lengkap</div>
                  <div class="item-val">Jl. Rukun No. 2, Desa Bandar Klippa</div>
                  <div class="item-sub">Kec. Percut Sei Tuan, Kab. Deli Serdang, Sumut 20371</div>
                </div>
              </div>

              <div class="lokasi-item">
                <div class="lokasi-icon-box">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div class="lokasi-item-text">
                  <div class="item-label">Jam Pelayanan</div>
                  <div class="item-val">Senin – Jumat: 08.00 – 16.00 WIB</div>
                  <div class="item-sub">Sabtu, Minggu &amp; Libur Nasional: Tutup</div>
                </div>
              </div>

              <div class="lokasi-item">
                <div class="lokasi-icon-box">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M4 4l8 8 8-8"/></svg>
                </div>
                <div class="lokasi-item-text">
                  <div class="item-label">Surel / Email</div>
                  <div class="item-val">desabandarklippa@gmail.com</div>
                  <div class="item-sub">Untuk pertanyaan &amp; korespondensi resmi</div>
                </div>
              </div>
            </div>
          </div>

          <a href="https://maps.google.com/?q=Kantor+Kepala+Desa+Bandar+Klippa" target="_blank" rel="noopener noreferrer" class="btn-map-nav">
            <span>Petunjuk Arah di Google Maps</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
          </a>
        </div>

        <!-- Map Card -->
        <div class="lokasi-map-wrap reveal">
          <div class="map-topbar">
            <span class="map-tag">Peta Interaktif</span>
            <span class="map-coord">3°38'16.8"N 98°46'15.6"E</span>
          </div>
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3982.0!2d98.7710!3d3.6380!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sKantor+Desa+Bandar+Klippa!5e0!3m2!1sid!2sid!4v1" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>
  </section>


</main>

<footer id="kontak">
  <div class="wrap">
    <div class="footer-grid">
      <div>
        <div class="fbrand">
          <div class="brand-mark" aria-hidden="true">
            <img src="logo.png" alt="Logo Desa Bandar Klippa">
          </div>
          <div class="brand-text"><div class="top">Desa Bandar Klippa</div></div>
        </div>
        <p class="desc">Portal resmi Pemerintah Desa Bandar Klippa, Kecamatan Percut Sei Tuan, Kabupaten Deli Serdang, Sumatera Utara.</p>
      </div>
      <div>
        <h4>Navigasi</h4>
        <ul>
          <li><a href="#profil">Profil Desa</a></li>
          <li><a href="#struktur">Struktur Desa</a></li>
          <li><a href="#layanan">Layanan</a></li>
          <li><a href="#berita">Berita</a></li>
          <li><a href="#galeri">Galeri</a></li>
        </ul>
      </div>
      <div>
        <h4>Layanan</h4>
        <ul>
          <li><a href="#layanan">Surat Domisili</a></li>
          <li><a href="#layanan">Pengantar KTP/KK</a></li>
          <li><a href="#layanan">Transparansi APBDes</a></li>
          <li><a href="#layanan">Pengaduan Warga</a></li>
        </ul>
      </div>
      <div>
        <h4>Kontak</h4>
        <ul>
          <li>Kantor Desa Bandar Klippa</li>
          <li>Kec. Percut Sei Tuan, Deli Serdang</li>
          <li>Sumatera Utara, 20371</li>
          <li>desabandarklippa@gmail.com</li>
        </ul>
      </div>
    </div>
    <div class="foot-bottom">
      <span>© 2026 Pemerintah Desa Bandar Klippa. Seluruh hak cipta dilindungi.</span>
      <span class="mono">SI KLIPPA v1.2</span>
    </div>
  </div>
</footer>

<script src="script.js?v=1.3" defer></script>
</body>
</html>
