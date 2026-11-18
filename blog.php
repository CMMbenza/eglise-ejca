<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog & Actualités - Église Jésus-Christ Mon Ami (E.J.C.A.)</title>
  <link rel="shortcut icon" href="assets/images/logo/WhatsApp Image 2026-09-17 at 17.43.10.jpeg" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <style>
    :root { 
      --primary-color: #1a365d; 
      --accent-color: #d69e2e; 
      --light-bg: #f8f9fa;
    }
    body { 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
      color: #2d3748; 
      overflow-x: hidden;
    }
    .bg-primary-custom { background-color: var(--primary-color) !important; }
    .text-primary-custom { color: var(--primary-color) !important; }
    .text-accent { color: var(--accent-color) !important; }
    
    .btn-accent { 
      background-color: var(--accent-color); 
      color: #fff; 
      font-weight: 600; 
      border: none;
      transition: all 0.3s ease;
    }
    .btn-accent:hover { 
      background-color: #b7791f; 
      color: #fff; 
      transform: translateY(-2px);
    }

    /* Hero Banner */
    .hero-section {
      background: linear-gradient(rgba(26, 54, 93, 0.88), rgba(26, 54, 93, 0.88)), 
                  url('https://images.unsplash.com/photo-1499209974431-9dddcece7f88?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
      padding: 100px 0;
      color: white;
    }

    /* Cards & Hover Effects */
    .card-hover {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card-hover:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.15) !important;
    }

    /* Badge & Metadata Styling */
    .blog-badge {
      position: absolute;
      top: 15px;
      right: 15px;
      z-index: 2;
    }
  </style>
</head>
<body>

  <?php include 'layout/navbar.php'; ?>

  <header class="hero-section text-center">
    <div class="container">
      <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInDown">Blog & Actualités</h1>
      <p class="lead mb-0 fs-5 animate__animated animate__fadeInUp">Méditations, enseignements spirituels et nouvelles de notre communauté.</p>
    </div>
  </header>

  <section class="py-5">
    <div class="container">
      <div class="text-center mb-4" data-aos="fade-up">
        <span class="badge bg-warning text-dark px-3 py-2 fs-6 mb-2">À la Une</span>
        <h2 class="fw-bold text-primary-custom">Lecture Recommandée</h2>
      </div>

      <div class="card border-0 shadow-sm overflow-hidden rounded-4 card-hover" data-aos="fade-up">
        <div class="row g-0 align-items-center">
          <div class="col-lg-6">
            <img src="https://images.unsplash.com/photo-1507692049790-de58290a4334?auto=format&fit=crop&w=800&q=80" class="img-fluid w-100" alt="Prière Matinale" style="height: 380px; object-fit: cover;">
          </div>
          <div class="col-lg-6 p-4 p-md-5">
            <span class="badge bg-warning text-dark mb-2">Enseignement</span>
            <h3 class="fw-bold text-primary-custom mb-3">La Puissance de la Prière Matinale</h3>
            <p class="text-muted">Découvrez pourquoi consacrer les premières minutes de sa journée à Dieu transforme notre vie spirituelle et influence nos choix quotidiens. Un guide pratique pour établir une routine de prière constante.</p>
            <div class="d-flex align-items-center gap-3 my-4">
              <i class="fa-regular fa-user text-accent fs-5"></i>
              <span class="small text-muted">Écrit par le Comité Pastoral</span>
              <span class="text-muted">•</span>
              <i class="fa-regular fa-calendar text-accent fs-5"></i>
              <span class="small text-muted">15 Août 2026</span>
            </div>
            <a href="#" class="btn btn-accent px-4 py-2">Lire l'article complet</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-4 bg-light border-top border-bottom" id="articles">
    <div class="container">
      <div class="row g-3 align-items-center justify-content-between">
        <div class="col-md-6" data-aos="fade-right">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
            <input type="text" id="blogSearchInput" onkeyup="filterBlogArticles()" class="form-control border-start-0 py-2" placeholder="Rechercher un article ou un thème...">
          </div>
        </div>
        <div class="col-md-5 text-md-end" data-aos="fade-left">
          <div class="btn-group" role="group">
            <button type="button" class="btn btn-outline-dark active" onclick="filterBlogCategory('all', this)">Tous</button>
            <button type="button" class="btn btn-outline-dark" onclick="filterBlogCategory('Enseignement', this)">Enseignements</button>
            <button type="button" class="btn btn-outline-dark" onclick="filterBlogCategory('Communauté', this)">Communauté</button>
            <button type="button" class="btn btn-outline-dark" onclick="filterBlogCategory('Jeunesse', this)">Jeunesse</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5">
    <div class="container">
      <div class="row g-4" id="blogGrid">
        
        <div class="col-md-6 col-lg-4 blog-card" data-category="Enseignement" data-aos="fade-up" data-aos-delay="100">
          <div class="card border-0 shadow-sm h-100 card-hover">
            <div class="position-relative">
              <img src="https://images.unsplash.com/photo-1507692049790-de58290a4334?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Prière Matinale" style="height: 220px; object-fit: cover;">
              <span class="badge bg-warning text-dark blog-badge">Enseignement</span>
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold text-primary-custom search-title">La Puissance de la Prière Matinale</h5>
              <p class="card-text text-muted small search-desc">Découvrez pourquoi consacrer les premières minutes de sa journée à Dieu transforme notre vie spirituelle.</p>
            </div>
            <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center pb-3">
              <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i> 15 Août 2026</small>
              <a href="#" class="text-primary-custom fw-bold text-decoration-none">Lire la suite <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4 blog-card" data-category="Communauté" data-aos="fade-up" data-aos-delay="200">
          <div class="card border-0 shadow-sm h-100 card-hover">
            <div class="position-relative">
              <img src="https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Action Sociale" style="height: 220px; object-fit: cover;">
              <span class="badge bg-primary blog-badge">Communauté</span>
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold text-primary-custom search-title">L'Action Sociale selon l'Évangile</h5>
              <p class="card-text text-muted small search-desc">Retour sur les projets d'autosuffisance, de soutien et de solidarité apportés aux familles à Bumbu.</p>
            </div>
            <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center pb-3">
              <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i> 02 Août 2026</small>
              <a href="#" class="text-primary-custom fw-bold text-decoration-none">Lire la suite <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4 blog-card" data-category="Jeunesse" data-aos="fade-up" data-aos-delay="300">
          <div class="card border-0 shadow-sm h-100 card-hover">
            <div class="position-relative">
              <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Culte Jeunesse" style="height: 220px; object-fit: cover;">
              <span class="badge bg-success blog-badge">Jeunesse</span>
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold text-primary-custom search-title">Préparation au Culte des Jeunes</h5>
              <p class="card-text text-muted small search-desc">Nos réunions hebdomadaires permettent d'équiper la jeunesse pour faire face aux défis contemporains dans la foi.</p>
            </div>
            <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center pb-3">
              <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i> 20 Juillet 2026</small>
              <a href="#" class="text-primary-custom fw-bold text-decoration-none">Lire la suite <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4 blog-card" data-category="Enseignement" data-aos="fade-up" data-aos-delay="100">
          <div class="card border-0 shadow-sm h-100 card-hover">
            <div class="position-relative">
              <img src="https://images.unsplash.com/photo-1445445290350-18a3b86e0b5b?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Méditation de la Parole" style="height: 220px; object-fit: cover;">
              <span class="badge bg-warning text-dark blog-badge">Enseignement</span>
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold text-primary-custom search-title">Comment Méditer la Bible Efficacement</h5>
              <p class="card-text text-muted small search-desc">Quelques conseils pratiques pour passer d'une simple lecture biblique à une méditation profonde et vivante.</p>
            </div>
            <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center pb-3">
              <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i> 05 Juillet 2026</small>
              <a href="#" class="text-primary-custom fw-bold text-decoration-none">Lire la suite <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4 blog-card" data-category="Communauté" data-aos="fade-up" data-aos-delay="200">
          <div class="card border-0 shadow-sm h-100 card-hover">
            <div class="position-relative">
              <img src="https://images.unsplash.com/photo-1519817650390-64a93db51149?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Chorale E.J.C.A." style="height: 220px; object-fit: cover;">
              <span class="badge bg-primary blog-badge">Communauté</span>
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold text-primary-custom search-title">La Place de la Louange dans nos Cultes</h5>
              <p class="card-text text-muted small search-desc">Comprendre le rôle de l'adoration collective et son impact sur la présence du Saint-Esprit au sein de l'église.</p>
            </div>
            <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center pb-3">
              <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i> 18 Juin 2026</small>
              <a href="#" class="text-primary-custom fw-bold text-decoration-none">Lire la suite <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4 blog-card" data-category="Jeunesse" data-aos="fade-up" data-aos-delay="300">
          <div class="card border-0 shadow-sm h-100 card-hover">
            <div class="position-relative">
              <img src="https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Retraite Spirituelle" style="height: 220px; object-fit: cover;">
              <span class="badge bg-success blog-badge">Jeunesse</span>
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold text-primary-custom search-title">Bilan de la Retraite Spirituelle des Jeunes</h5>
              <p class="card-text text-muted small search-desc">Un temps fort de renouvellement, d'enseignements et de moments inoubliables partagés entre jeunes croyants.</p>
            </div>
            <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center pb-3">
              <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i> 01 Juin 2026</small>
              <a href="#" class="text-primary-custom fw-bold text-decoration-none">Lire la suite <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
          </div>
        </div>

      </div>

      <nav class="mt-5" data-aos="fade-up">
        <ul class="pagination justify-content-center">
          <li class="page-item disabled"><a class="page-link" href="#"><i class="fa-solid fa-chevron-left"></i></a></li>
          <li class="page-item active"><a class="page-link bg-primary-custom border-primary-custom" href="#">1</a></li>
          <li class="page-item"><a class="page-link text-primary-custom" href="#">2</a></li>
          <li class="page-item"><a class="page-link text-primary-custom" href="#"><i class="fa-solid fa-chevron-right"></i></a></li>
        </ul>
      </nav>
    </div>
  </section>

  <footer class="bg-primary-custom text-white py-4 mt-5">
    <div class="container text-center text-md-start">
      <div class="row g-4">
        <div class="col-md-6">
          <h5 class="fw-bold text-accent">Église Jésus-Christ Mon Ami (E.J.C.A.)</h5>
          <p class="small mb-1"><i class="fa-solid fa-location-dot me-2"></i>N° 119b, Rue Kokolo, Q. Ntomba, Bumbu, Kinshasa, RDC</p>
          <p class="small"><i class="fa-solid fa-users me-2"></i>ASBL régie selon la loi N° 004/2001 en RDC</p>
        </div>
        <div class="col-md-6 text-md-end">
          <p class="small mb-0">&copy; 2026 Église E.J.C.A. Tous droits réservés.</p>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  
  <script>
    // Initialisation des animations AOS
    AOS.init({
      duration: 800,
      once: true
    });

    // Recherche en temps réel dans le Blog
    function filterBlogArticles() {
      let input = document.getElementById('blogSearchInput').value.toLowerCase();
      let cards = document.getElementsByClassName('blog-card');

      for (let i = 0; i < cards.length; i++) {
        let title = cards[i].querySelector('.search-title').innerText.toLowerCase();
        let desc = cards[i].querySelector('.search-desc').innerText.toLowerCase();
        
        if (title.includes(input) || desc.includes(input)) {
          cards[i].style.display = "";
        } else {
          cards[i].style.display = "none";
        }
      }
    }

    // Filtrage par catégorie d'articles
    function filterBlogCategory(category, button) {
      let cards = document.getElementsByClassName('blog-card');
      let buttons = button.parentElement.getElementsByClassName('btn');

      // Gestion des boutons actifs
      for (let b of buttons) {
        b.classList.remove('active');
      }
      button.classList.add('active');

      // Affichage selon la catégorie
      for (let i = 0; i < cards.length; i++) {
        let cardCategory = cards[i].getAttribute('data-category');
        if (category === 'all' || cardCategory === category) {
          cards[i].style.display = "";
        } else {
          cards[i].style.display = "none";
        }
      }
    }
  </script>
</body>
</html>