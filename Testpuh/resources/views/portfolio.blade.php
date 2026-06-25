<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Wahyu Akbar Aziz Saputra | Portfolio</title>
  <meta name="description" content="Portfolio pribadi Wahyu Akbar Aziz Saputra, Mahasiswa Sistem Informasi NIM 24.12.3365" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('style.css') }}" />
</head>
<body>

  <!-- Animated Background -->
  <div class="bg-orbs">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="orb orb-4"></div>
  </div>

  <!-- Particle Canvas -->
  <canvas id="particles-canvas"></canvas>

  <!-- Navbar -->
  <nav class="navbar" id="navbar">
    <div class="nav-brand">
      <span class="brand-icon">W</span>
      <span class="brand-text">Wahyu<span>.dev</span></span>
    </div>
    <div class="nav-links" id="navLinks">
      <a href="#" class="nav-link active" data-page="home" id="nav-home" onclick="showPage('home', this)">
        <span class="nav-icon">🏠</span>
        <span>Home</span>
      </a>
      <a href="#" class="nav-link" data-page="about" id="nav-about" onclick="showPage('about', this)">
        <span class="nav-icon">👤</span>
        <span>Profil</span>
      </a>
      <a href="#" class="nav-link" data-page="skills" id="nav-skills" onclick="showPage('skills', this)">
        <span class="nav-icon">⚡</span>
        <span>Skills</span>
      </a>
      <a href="#" class="nav-link" data-page="education" id="nav-education" onclick="showPage('education', this)">
        <span class="nav-icon">🎓</span>
        <span>Pendidikan</span>
      </a>
      <a href="#" class="nav-link" data-page="contact" id="nav-contact" onclick="showPage('contact', this)">
        <span class="nav-icon">📬</span>
        <span>Kontak</span>
      </a>
    </div>
    <div class="hamburger" id="hamburger" onclick="toggleMenu()">
      <span></span><span></span><span></span>
    </div>
  </nav>

  <!-- Page Transition Overlay -->
  <div class="page-transition" id="pageTransition"></div>

  <!-- ============ PAGE: HOME ============ -->
  <section class="page active" id="page-home">
    <div class="hero-container">
      <div class="hero-left">
        <div class="hero-badge">
          <span class="badge-dot"></span>
          Mahasiswa Sistem Informasi
        </div>
        <h1 class="hero-title">
          Halo, Saya<br />
          <span class="gradient-text">Wahyu Akbar</span><br />
          <span class="hero-sub">Aziz Saputra</span>
        </h1>
        <p class="hero-desc">
          Mahasiswa passionate di bidang teknologi informasi. Suka membangun solusi digital yang berdampak dan terus belajar hal-hal baru setiap harinya.
        </p>
        <div class="hero-nim">
          <span class="nim-label">NIM</span>
          <span class="nim-value">24.12.3365</span>
        </div>
        <div class="hero-actions">
          <button class="btn-primary" onclick="showPage('about', document.getElementById('nav-about'))">
            Lihat Profil
            <span class="btn-arrow">→</span>
          </button>
          <button class="btn-secondary" onclick="showPage('contact', document.getElementById('nav-contact'))">
            Hubungi Saya
          </button>
        </div>
        <div class="hero-stats">
          <div class="stat-item">
            <span class="stat-number">2024</span>
            <span class="stat-label">Angkatan</span>
          </div>
          <div class="stat-divider"></div>
          <div class="stat-item">
            <span class="stat-number">SI</span>
            <span class="stat-label">Prodi</span>
          </div>
          <div class="stat-divider"></div>
          <div class="stat-item">
            <span class="stat-number">AMIK</span>
            <span class="stat-label">Kampus</span>
          </div>
        </div>
      </div>
      <div class="hero-right">
        <div class="avatar-wrapper">
          <div class="avatar-ring ring-1"></div>
          <div class="avatar-ring ring-2"></div>
          <div class="avatar-ring ring-3"></div>
          <div class="avatar-card">
            <div class="avatar-initial">W</div>
            <div class="avatar-glow"></div>
          </div>
          <div class="floating-badge badge-top">💻 Coding</div>
          <div class="floating-badge badge-bottom">🚀 Learning</div>
          <div class="floating-badge badge-right">🎯 Focus</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ PAGE: ABOUT ============ -->
  <section class="page" id="page-about">
    <div class="page-content">
      <div class="page-header">
        <div class="page-tag">// tentang saya</div>
        <h2 class="page-title">Profil <span class="gradient-text">Lengkap</span></h2>
      </div>
      <div class="about-grid">
        <div class="about-card glass-card">
          <div class="about-avatar-section">
            <div class="about-avatar">W</div>
            <div class="about-name-section">
              <h3>Wahyu Akbar Aziz Saputra</h3>
              <p class="nim-badge">NIM: 24.12.3365</p>
              <div class="status-badge">
                <span class="status-dot"></span>
                Aktif Kuliah
              </div>
            </div>
          </div>
          <div class="about-details">
            <div class="detail-row">
              <span class="detail-icon">🎓</span>
              <div class="detail-info">
                <span class="detail-label">Program Studi</span>
                <span class="detail-value">Sistem Informasi</span>
              </div>
            </div>
            <div class="detail-row">
              <span class="detail-icon">🏫</span>
              <div class="detail-info">
                <span class="detail-label">Perguruan Tinggi</span>
                <span class="detail-value">AMIKOM</span>
              </div>
            </div>
            <div class="detail-row">
              <span class="detail-icon">📅</span>
              <div class="detail-info">
                <span class="detail-label">Tahun Masuk</span>
                <span class="detail-value">2024</span>
              </div>
            </div>
            <div class="detail-row">
              <span class="detail-icon">📍</span>
              <div class="detail-info">
                <span class="detail-label">Lokasi</span>
                <span class="detail-value">Indonesia</span>
              </div>
            </div>
            <div class="detail-row">
              <span class="detail-icon">💼</span>
              <div class="detail-info">
                <span class="detail-label">Status</span>
                <span class="detail-value">Mahasiswa Aktif</span>
              </div>
            </div>
          </div>
        </div>
        <div class="about-right">
          <div class="glass-card bio-card">
            <h4>👋 Bio Singkat</h4>
            <p>Saya adalah mahasiswa Sistem Informasi yang antusias dalam dunia teknologi. Dengan semangat belajar yang tinggi, saya terus mengembangkan diri di bidang pengembangan web dan sistem informasi.</p>
            <p>Saya percaya bahwa teknologi adalah kunci untuk membuat dunia menjadi tempat yang lebih baik, dan saya berkomitmen untuk berkontribusi dalam bidang ini.</p>
          </div>
          <div class="about-quotes-grid">
            <div class="quote-card glass-card">
              <div class="quote-icon">💡</div>
              <h5>Kreatif</h5>
              <p>Selalu mencari solusi inovatif untuk setiap tantangan</p>
            </div>
            <div class="quote-card glass-card">
              <div class="quote-icon">📚</div>
              <h5>Belajar</h5>
              <p>Terus mengembangkan pengetahuan dan keahlian baru</p>
            </div>
            <div class="quote-card glass-card">
              <div class="quote-icon">🤝</div>
              <h5>Kolaboratif</h5>
              <p>Senang bekerja dalam tim dan berbagi ilmu</p>
            </div>
            <div class="quote-card glass-card">
              <div class="quote-icon">🎯</div>
              <h5>Fokus</h5>
              <p>Berorientasi pada tujuan dan hasil yang berkualitas</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ PAGE: SKILLS ============ -->
  <section class="page" id="page-skills">
    <div class="page-content">
      <div class="page-header">
        <div class="page-tag">// kemampuan</div>
        <h2 class="page-title">Skills &amp; <span class="gradient-text">Keahlian</span></h2>
      </div>
      <div class="skills-layout">
        <div class="skills-left">
          <div class="glass-card skills-card">
            <h4 class="skills-category">💻 Programming</h4>
            <div class="skill-bars">
              <div class="skill-bar-item">
                <div class="skill-bar-header">
                  <span>HTML &amp; CSS</span><span class="skill-pct">85%</span>
                </div>
                <div class="skill-bar-track">
                  <div class="skill-bar-fill" data-width="85" style="--target:85%"></div>
                </div>
              </div>
              <div class="skill-bar-item">
                <div class="skill-bar-header">
                  <span>JavaScript</span><span class="skill-pct">70%</span>
                </div>
                <div class="skill-bar-track">
                  <div class="skill-bar-fill" data-width="70" style="--target:70%"></div>
                </div>
              </div>
              <div class="skill-bar-item">
                <div class="skill-bar-header">
                  <span>PHP / Laravel</span><span class="skill-pct">75%</span>
                </div>
                <div class="skill-bar-track">
                  <div class="skill-bar-fill" data-width="75" style="--target:75%"></div>
                </div>
              </div>
              <div class="skill-bar-item">
                <div class="skill-bar-header">
                  <span>MySQL</span><span class="skill-pct">72%</span>
                </div>
                <div class="skill-bar-track">
                  <div class="skill-bar-fill" data-width="72" style="--target:72%"></div>
                </div>
              </div>
              <div class="skill-bar-item">
                <div class="skill-bar-header">
                  <span>Python</span><span class="skill-pct">60%</span>
                </div>
                <div class="skill-bar-track">
                  <div class="skill-bar-fill" data-width="60" style="--target:60%"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="skills-right">
          <div class="glass-card skills-card">
            <h4 class="skills-category">🛠️ Tools &amp; Teknologi</h4>
            <div class="tools-grid">
              <div class="tool-chip"><span>⚡</span> VS Code</div>
              <div class="tool-chip"><span>🔷</span> Laravel</div>
              <div class="tool-chip"><span>🐬</span> MySQL</div>
              <div class="tool-chip"><span>🎨</span> Figma</div>
              <div class="tool-chip"><span>📦</span> Git</div>
              <div class="tool-chip"><span>🐙</span> GitHub</div>
              <div class="tool-chip"><span>🖥️</span> Laragon</div>
              <div class="tool-chip"><span>🌐</span> Bootstrap</div>
              <div class="tool-chip"><span>💅</span> Tailwind</div>
              <div class="tool-chip"><span>🔥</span> Node.js</div>
            </div>
          </div>
          <div class="glass-card skills-card">
            <h4 class="skills-category">🌟 Soft Skills</h4>
            <div class="soft-skills">
              <div class="soft-skill-item">
                <div class="soft-icon">🗣️</div>
                <div class="soft-info">
                  <span class="soft-name">Komunikasi</span>
                  <div class="soft-stars">★★★★☆</div>
                </div>
              </div>
              <div class="soft-skill-item">
                <div class="soft-icon">🧩</div>
                <div class="soft-info">
                  <span class="soft-name">Problem Solving</span>
                  <div class="soft-stars">★★★★★</div>
                </div>
              </div>
              <div class="soft-skill-item">
                <div class="soft-icon">⏰</div>
                <div class="soft-info">
                  <span class="soft-name">Manajemen Waktu</span>
                  <div class="soft-stars">★★★★☆</div>
                </div>
              </div>
              <div class="soft-skill-item">
                <div class="soft-icon">🤝</div>
                <div class="soft-info">
                  <span class="soft-name">Kerja Tim</span>
                  <div class="soft-stars">★★★★★</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ PAGE: EDUCATION ============ -->
  <section class="page" id="page-education">
    <div class="page-content">
      <div class="page-header">
        <div class="page-tag">// riwayat</div>
        <h2 class="page-title">Riwayat <span class="gradient-text">Pendidikan</span></h2>
      </div>
      <div class="education-layout">
        <div class="timeline">
          <div class="timeline-item active-edu">
            <div class="timeline-dot">
              <div class="timeline-dot-inner"></div>
            </div>
            <div class="timeline-line"></div>
            <div class="glass-card timeline-card">
              <div class="edu-header">
                <div class="edu-icon">🎓</div>
                <div class="edu-title-section">
                  <span class="edu-year-badge current">2024 – Sekarang</span>
                  <h4>AMIKOM</h4>
                  <p class="edu-prodi">Sistem Informasi</p>
                </div>
              </div>
              <div class="edu-body">
                <p>Sedang menempuh pendidikan S1 di program studi Sistem Informasi. Berfokus pada pengembangan sistem berbasis web dan teknologi informasi modern.</p>
                <div class="edu-highlights">
                  <span class="edu-tag">Web Development</span>
                  <span class="edu-tag">Database</span>
                  <span class="edu-tag">System Analysis</span>
                </div>
              </div>
            </div>
          </div>
          <div class="timeline-item">
            <div class="timeline-dot">
              <div class="timeline-dot-inner"></div>
            </div>
            <div class="timeline-line"></div>
            <div class="glass-card timeline-card">
              <div class="edu-header">
                <div class="edu-icon">🏫</div>
                <div class="edu-title-section">
                  <span class="edu-year-badge">2021 – 2024</span>
                  <h4>SMA / SMK</h4>
                  <p class="edu-prodi">Pendidikan Menengah Atas</p>
                </div>
              </div>
              <div class="edu-body">
                <p>Menyelesaikan pendidikan menengah dengan prestasi yang memuaskan dan mulai mengenal dunia teknologi informasi.</p>
                <div class="edu-highlights">
                  <span class="edu-tag">Teknologi</span>
                  <span class="edu-tag">Informatika</span>
                </div>
              </div>
            </div>
          </div>
          <div class="timeline-item">
            <div class="timeline-dot">
              <div class="timeline-dot-inner"></div>
            </div>
            <div class="glass-card timeline-card">
              <div class="edu-header">
                <div class="edu-icon">🏡</div>
                <div class="edu-title-section">
                  <span class="edu-year-badge">2018 – 2021</span>
                  <h4>SMP</h4>
                  <p class="edu-prodi">Pendidikan Menengah Pertama</p>
                </div>
              </div>
              <div class="edu-body">
                <p>Menyelesaikan pendidikan dasar menengah dengan aktif berpartisipasi dalam berbagai kegiatan ekstrakurikuler.</p>
                <div class="edu-highlights">
                  <span class="edu-tag">Aktif Organisasi</span>
                  <span class="edu-tag">Prestasi</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="edu-sidebar">
          <div class="glass-card achievement-card">
            <h4>🏆 Pencapaian</h4>
            <div class="achievement-list">
              <div class="achievement-item">
                <div class="ach-icon">⭐</div>
                <div class="ach-info">
                  <span class="ach-title">Mahasiswa Aktif</span>
                  <span class="ach-desc">AMIKOM 2024</span>
                </div>
              </div>
              <div class="achievement-item">
                <div class="ach-icon">💻</div>
                <div class="ach-info">
                  <span class="ach-title">Web Developer</span>
                  <span class="ach-desc">Laravel &amp; PHP</span>
                </div>
              </div>
              <div class="achievement-item">
                <div class="ach-icon">🌐</div>
                <div class="ach-info">
                  <span class="ach-title">Project Web</span>
                  <span class="ach-desc">EventAmikom App</span>
                </div>
              </div>
            </div>
          </div>
          <div class="glass-card interest-card">
            <h4>❤️ Minat</h4>
            <div class="interest-tags">
              <span class="interest-tag">🌐 Web Dev</span>
              <span class="interest-tag">📱 Mobile</span>
              <span class="interest-tag">🤖 AI/ML</span>
              <span class="interest-tag">🎮 Game Dev</span>
              <span class="interest-tag">🔒 Cybersecurity</span>
              <span class="interest-tag">☁️ Cloud</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ PAGE: CONTACT ============ -->
  <section class="page" id="page-contact">
    <div class="page-content">
      <div class="page-header">
        <div class="page-tag">// hubungi saya</div>
        <h2 class="page-title">Let's <span class="gradient-text">Connect!</span></h2>
      </div>
      <div class="contact-layout">
        <div class="contact-left">
          <div class="glass-card contact-info-card">
            <h4>📬 Informasi Kontak</h4>
            <p class="contact-intro">Jangan ragu untuk menghubungi saya. Saya selalu terbuka untuk diskusi, kolaborasi, atau sekadar ngobrol tentang teknologi!</p>
            <div class="contact-links">
              <a href="mailto:wahyu@email.com" class="contact-link" id="email-link">
                <div class="contact-link-icon">📧</div>
                <div class="contact-link-info">
                  <span class="link-label">Email</span>
                  <span class="link-value">wahyu@email.com</span>
                </div>
                <span class="link-arrow">→</span>
              </a>
              <a href="https://github.com/" target="_blank" class="contact-link" id="github-link">
                <div class="contact-link-icon">🐙</div>
                <div class="contact-link-info">
                  <span class="link-label">GitHub</span>
                  <span class="link-value">github.com/wahyu</span>
                </div>
                <span class="link-arrow">→</span>
              </a>
              <a href="https://linkedin.com/" target="_blank" class="contact-link" id="linkedin-link">
                <div class="contact-link-icon">💼</div>
                <div class="contact-link-info">
                  <span class="link-label">LinkedIn</span>
                  <span class="link-value">linkedin.com/in/wahyu</span>
                </div>
                <span class="link-arrow">→</span>
              </a>
              <a href="https://instagram.com/" target="_blank" class="contact-link" id="instagram-link">
                <div class="contact-link-icon">📸</div>
                <div class="contact-link-info">
                  <span class="link-label">Instagram</span>
                  <span class="link-value">@wahyu_akbar</span>
                </div>
                <span class="link-arrow">→</span>
              </a>
            </div>
          </div>
        </div>
        <div class="contact-right">
          <div class="glass-card form-card">
            <h4>💌 Kirim Pesan</h4>
            <form class="contact-form" id="contactForm" onsubmit="handleSubmit(event)">
              @csrf
              <div class="form-group">
                <label for="inputName">Nama Anda</label>
                <input type="text" id="inputName" name="name" placeholder="Masukkan nama anda..." required />
              </div>
              <div class="form-group">
                <label for="inputEmail">Email</label>
                <input type="email" id="inputEmail" name="email" placeholder="email@contoh.com" required />
              </div>
              <div class="form-group">
                <label for="inputSubject">Subjek</label>
                <input type="text" id="inputSubject" name="subject" placeholder="Subjek pesan..." required />
              </div>
              <div class="form-group">
                <label for="inputMessage">Pesan</label>
                <textarea id="inputMessage" name="message" rows="4" placeholder="Tuliskan pesanmu di sini..." required></textarea>
              </div>
              <button type="submit" class="btn-primary btn-full" id="submitBtn">
                <span id="btn-text">Kirim Pesan 🚀</span>
              </button>
            </form>
            <div class="success-message" id="successMsg">
              <div class="success-icon">✅</div>
              <h5>Pesan Terkirim!</h5>
              <p>Terima kasih telah menghubungi saya. Saya akan segera membalas!</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer" id="siteFooter">
    <p>Made with ❤️ by <strong>Wahyu Akbar Aziz Saputra</strong> · NIM 24.12.3365 · © {{ date('Y') }}</p>
  </footer>

  <script src="{{ asset('app.js') }}"></script>
</body>
</html>
