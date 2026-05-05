<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portfolio — Dark Modern</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#0b0c10;
      --card:#0f1116;
      --accent:#6f42c1; /* purple */
      --accent-2:#8a3ffc;
      --muted:#9aa5b1;
      --glass: rgba(255,255,255,0.03);
    }
    *{box-sizing:border-box}
    body{font-family:Inter,system-ui,Segoe UI,Roboto,Arial;color:#e6e9ee;background:var(--bg);}
    a{color:var(--accent)}
    .navbar{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));backdrop-filter:blur(6px)}
    .hero{padding:120px 0 80px; background:linear-gradient(180deg, rgba(14,11,29,0.6), rgba(8,6,18,0.6));}
    .hero .profile-pic{width:140px;height:140px;object-fit:cover;border-radius:12px;border:6px solid rgba(138,63,252,0.12)}
    .stat{background:linear-gradient(90deg, rgba(138,63,252,0.08), rgba(111,66,193,0.02));padding:18px;border-radius:10px}
    .card-dark{background:var(--card);border:0;color:#dfe6ff}
    .section-title{color:var(--accent);font-weight:700;margin-bottom:1rem}
    .service-item{border-left:3px solid rgba(138,63,252,0.18);padding:18px;border-radius:8px}
    .project-card{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));border-radius:10px;padding:10px}
    .skill-badge{background:rgba(255,255,255,0.03);padding:8px 12px;border-radius:8px;margin-right:8px}
    footer{background:transparent;padding:32px 0;border-top:1px solid rgba(255,255,255,0.03);color:#bfc9d9}
    .fadeIn{opacity:0;transform:translateY(12px);transition:all .6s ease-out}
    .fadeIn.show{opacity:1;transform:none}

    /* responsive tweaks */
    @media (max-width:767px){
      .hero{padding:100px 0 50px}
      .hero .profile-pic{width:110px;height:110px}
    }
  </style>
</head>
<body>
  <!-- NAV -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="#">
        <div style="width:42px;height:42px;background:linear-gradient(45deg,var(--accent),var(--accent-2));border-radius:8px;display:flex;align-items:center;justify-content:center;font-weight:700">GP</div>
        <div class="d-none d-md-block">Portofolio Gelap — Modern</div>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="#works">Works</a></li>
          <li class="nav-item"><a class="nav-link" href="#experience">Experience</a></li>
          <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- HERO / COVER -->
  <header class="hero">
    <div class="container">
      <div class="row align-items-center gy-4">
        <div class="col-lg-6">
          <div class="card card-dark p-4">
            <div class="d-flex align-items-center gap-3">
              <img src="https://via.placeholder.com/300x300.png?text=Foto" alt="Foto" class="profile-pic">
              <div>
                <h1 class="h3 mb-1">Nama Lengkap</h1>
                <p class="mb-1 text-muted">Web Developer • UI/UX Designer</p>
                <div class="d-flex gap-2 mt-2">
                  <a class="btn btn-sm" style="background:linear-gradient(90deg,var(--accent),var(--accent-2));color:#fff" href="#contact">Hire Me</a>
                  <a class="btn btn-outline-light btn-sm" href="#works">View Works</a>
                </div>
              </div>
            </div>

            <div class="row mt-4 g-3">
              <div class="col-4">
                <div class="stat text-center">
                  <div class="h5 mb-0">14</div>
                  <small class="text-muted">Projects</small>
                </div>
              </div>
              <div class="col-4">
                <div class="stat text-center">
                  <div class="h5 mb-0">50+</div>
                  <small class="text-muted">Clients</small>
                </div>
              </div>
              <div class="col-4">
                <div class="stat text-center">
                  <div class="h5 mb-0">1.5K</div>
                  <small class="text-muted">Followers</small>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="card card-dark p-4">
            <h5 class="mb-3 section-title">Ringkasan</h5>
            <p class="text-muted">Saya adalah seorang developer yang fokus pada front-end. Saya membangun antarmuka yang cepat, responsif, dan ramah pengguna. Berpengalaman dengan Bootstrap, JavaScript, dan desain UI.</p>
            <div class="mt-3">
              <div class="mb-2"><strong>Email:</strong> email@contoh.com</div>
              <div class="mb-2"><strong>Phone:</strong> +62 812-3456-7890</div>
              <div class="d-flex gap-2 mt-2">
                <a class="btn btn-outline-light btn-sm" href="#">GitHub</a>
                <a class="btn btn-outline-light btn-sm" href="#">LinkedIn</a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </header>

  <!-- SERVICES -->
  <section id="services" class="py-5">
    <div class="container">
      <h3 class="section-title">My Quality Services</h3>
      <p class="text-muted mb-4">Saya menawarkan layanan desain dan pengembangan web profesional.</p>
      <div class="row g-3">
        <div class="col-md-4">
          <div class="service-item p-3">
            <h5>Branding Design</h5>
            <p class="small text-muted mb-0">Membangun identitas visual yang konsisten untuk brand kamu.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="service-item p-3">
            <h5>UI/UX Design</h5>
            <p class="small text-muted mb-0">Desain antarmuka fokus pada pengguna dan konversi.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="service-item p-3">
            <h5>Web Development</h5>
            <p class="small text-muted mb-0">Membangun website responsif dan cepat dengan best practices.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- WORKS / PORTFOLIO -->
  <section id="works" class="py-5 bg-dark" style="background:linear-gradient(180deg, rgba(255,255,255,0.01), rgba(255,255,255,0.01));">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="section-title">My Recent Works</h3>
        <div class="btn-group" role="group">
          <button class="btn btn-sm btn-outline-light filter active" data-filter="all">All</button>
          <button class="btn btn-sm btn-outline-light filter" data-filter="web">Web</button>
          <button class="btn btn-sm btn-outline-light filter" data-filter="design">Design</button>
        </div>
      </div>

      <div class="row g-3" id="worksGrid">
        <!-- project 1 -->
        <div class="col-md-4 fadeIn" data-category="web">
          <div class="project-card p-3">
            <img src="https://via.placeholder.com/600x360.png?text=Project+1" class="w-100 mb-2" alt="proj">
            <h6>Project One</h6>
            <p class="small text-muted mb-0">E-commerce landing page — Bootstrap & JS</p>
          </div>
        </div>
        <!-- project 2 -->
        <div class="col-md-4 fadeIn" data-category="design">
          <div class="project-card p-3">
            <img src="https://via.placeholder.com/600x360.png?text=Project+2" class="w-100 mb-2" alt="proj">
            <h6>Project Two</h6>
            <p class="small text-muted mb-0">Mobile UI kit — Figma & CSS</p>
          </div>
        </div>
        <!-- project 3 -->
        <div class="col-md-4 fadeIn" data-category="web">
          <div class="project-card p-3">
            <img src="https://via.placeholder.com/600x360.png?text=Project+3" class="w-100 mb-2" alt="proj">
            <h6>Project Three</h6>
            <p class="small text-muted mb-0">Task management app — PWA</p>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- EXPERIENCE & EDUCATION -->
  <section id="experience" class="py-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-6">
          <h4 class="section-title">My Experience</h4>
          <div class="card card-dark p-3 mb-3">
            <h6>Lead Developer — Grand Line Tech (2023 - Now)</h6>
            <p class="small text-muted mb-0">Memimpin tim front-end dan membangun dashboard internal.</p>
          </div>
          <div class="card card-dark p-3 mb-3">
            <h6>Full-stack Web Developer — XYZ Studio (2020 - 2022)</h6>
            <p class="small text-muted mb-0">Membangun website klien dan integrasi API.</p>
          </div>
        </div>
        <div class="col-lg-6">
          <h4 class="section-title">My Education</h4>
          <div class="card card-dark p-3 mb-3">
            <h6>S1 Teknik Informatika — Universitas Contoh (2020 - Sekarang)</h6>
            <p class="small text-muted mb-0">Konsentrasi Rekayasa Perangkat Lunak</p>
          </div>
          <div class="card card-dark p-3 mb-3">
            <h6>Bootcamp Front-End — BelajarDev (2022)</h6>
            <p class="small text-muted mb-0">Kurikulum: Responsive UI, JS, PWA</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SKILLS -->
  <section id="skills" class="py-5 bg-dark">
    <div class="container">
      <h3 class="section-title">My Skills</h3>
      <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <div class="skill-badge">HTML</div>
        <div class="skill-badge">CSS</div>
        <div class="skill-badge">Bootstrap</div>
        <div class="skill-badge">JavaScript</div>
        <div class="skill-badge">jQuery</div>
        <div class="skill-badge">React</div>
        <div class="skill-badge">Figma</div>
      </div>

      <div class="row g-3">
        <div class="col-md-6">
          <div class="card card-dark p-3">
            <h6>Soft Skills</h6>
            <ul class="small mb-0 text-muted">
              <li>Komunikasi</li>
              <li>Teamwork</li>
              <li>Problem solving</li>
            </ul>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card card-dark p-3">
            <h6>Tools & Workflow</h6>
            <p class="small text-muted mb-0">Git, GitHub, VSCode, Chrome DevTools</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CONTACT -->
  <section id="contact" class="py-5">
    <div class="container">
      <h3 class="section-title">Let's work together!</h3>
      <div class="row g-4">
        <div class="col-lg-6">
          <form id="contactForm" class="card card-dark p-4">
            <div class="mb-2"><label class="form-label">Nama</label><input class="form-control" required></div>
            <div class="mb-2"><label class="form-label">Email</label><input type="email" class="form-control" required></div>
            <div class="mb-2"><label class="form-label">Pesan</label><textarea class="form-control" rows="4" required></textarea></div>
            <div class="text-end"><button class="btn" style="background:linear-gradient(90deg,var(--accent),var(--accent-2));color:#fff">Send Message</button></div>
            <div id="formMsg" class="mt-2 small text-success" style="display:none">Pesan terkirim (demo)</div>
          </form>
        </div>
        <div class="col-lg-6">
          <div class="card card-dark p-4">
            <h6>Contact Info</h6>
            <p class="small text-muted mb-1"><strong>Email:</strong> email@contoh.com</p>
            <p class="small text-muted mb-1"><strong>Phone:</strong> +62 812-3456-7890</p>
            <p class="small text-muted mb-0"><strong>Location:</strong> Indonesia</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <div class="container text-center">
      <div class="row">
        <div class="col-md-6 text-md-start mb-2 mb-md-0">&copy; <span id="year"></span> Nama Lengkap</div>
        <div class="col-md-6 text-md-end"><small class="text-muted">Built with Bootstrap & jQuery</small></div>
      </div>
    </div>
  </footer>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    $(function(){
      $('#year').text(new Date().getFullYear());

      // smooth scroll
      $('a.nav-link, a.btn').on('click', function(e){
        var hash = this.hash;
        if(hash && $(hash).length){
          e.preventDefault();
          $('html, body').animate({scrollTop: $(hash).offset().top - 70}, 600);
        }
      });

      // reveal animations
      function reveal(){
        $('.fadeIn').each(function(){
          var top = $(this).offset().top - $(window).scrollTop();
          if(top < $(window).height() - 80) $(this).addClass('show');
        });
      }
      reveal();
      $(window).on('scroll resize', reveal);

      // simple filter for works
      $('.filter').on('click', function(){
        $('.filter').removeClass('active'); $(this).addClass('active');
        var f = $(this).data('filter');
        if(f==='all') $('.fadeIn').parent().show(); else {
          $('.fadeIn').each(function(){
            var cat = $(this).data('category');
            if(cat===f) $(this).parent().show(); else $(this).parent().hide();
          });
        }
      });

      // contact form demo
      $('#contactForm').on('submit', function(e){
        e.preventDefault(); $('#formMsg').fadeIn().delay(1400).fadeOut(); $(this).trigger('reset');
      });
    });
  </script>
</body>
</html>
