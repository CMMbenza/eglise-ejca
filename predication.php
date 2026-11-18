<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Prédications & Enseignements - Église Jésus-Christ Mon Ami (E.J.C.A.)</title>
  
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
                  url('https://images.unsplash.com/photo-1519817650390-64a93db51149?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
      padding: 100px 0;
      color: white;
    }

    .card-hover {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card-hover:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.15) !important;
    }

    .ratio-16x9 iframe {
      border-radius: 8px 8px 0 0;
    }
  </style>
</head>
<body>

  <!-- Inclusion de la Navbar partagée -->
  <?php include 'layout/navbar.php'; ?>

  <header class="hero-section text-center">
    <div class="container">
      <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInDown">Médiathèque & Prédications</h1>
      <p class="lead mb-0 fs-5 animate__animated animate__fadeInUp">Visionnez les messages de la chaîne pour nourrir votre foi et grandir spirituellement.</p>
    </div>
  </header>

  <!-- VIDÉO À LA UNE : Ordination Pastorale -->
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <span class="badge bg-warning text-dark px-3 py-2 fs-6 mb-2">Message à la Une</span>
        <h2 class="fw-bold text-primary-custom">Prédication Majeure</h2>
      </div>

      <div class="row align-items-center g-4 bg-light p-4 rounded-4 shadow-sm" data-aos="fade-up">
        <div class="col-lg-7">
          <div class="ratio ratio-16x9 shadow-sm" style="border-radius:12px; overflow:hidden;">
            <iframe src="https://www.youtube.com/embed/5dLc4AYX64o" title="Ordination Pastorale du Pasteur George Matiti" allowfullscreen></iframe>
          </div>
        </div>
        <div class="col-lg-5">
          <span class="text-accent fw-bold small"><i class="fa-solid fa-video me-1"></i> Vidéo Récente</span>
          <h3 class="fw-bold text-primary-custom mt-2 mb-3">Ordination Pastorale du Pasteur George Matiti | Cérémonie Officielle & Bénédiction</h3>
          <p class="text-muted">Nous vous présentons l'intégralité de la cérémonie solennelle d'Ordination du Pasteur George Matiti. À travers ce culte spécial, l'Église célèbre l'appel de Dieu sur sa vie et l'investit officiellement dans son ministère pastoral.</p>
          
          <div class="d-flex align-items-center gap-3 my-4">
            <div class="bg-primary-custom text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
              <i class="fa-solid fa-user-tie fs-4"></i>
            </div>
            <div>
              <h6 class="mb-0 fw-bold text-primary-custom">Comité Pastoral E.J.C.A.</h6>
              <small class="text-muted">Église Jésus-Christ Mon Ami</small>
            </div>
          </div>

          <a href="#catalogue" class="btn btn-accent"><i class="fa-solid fa-list me-2"></i>Parcourir la liste des prédications</a>
        </div>
      </div>
    </div>
  </section>

  <!-- BARRE DE RECHERCHE ET FILTRES -->
  <section class="py-4 bg-light border-top border-bottom" id="catalogue">
    <div class="container">
      <div class="row g-3 align-items-center justify-content-between">
        <div class="col-md-6" data-aos="fade-right">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
            <input type="text" id="searchInput" onkeyup="filterPredications()" class="form-control border-start-0 py-2" placeholder="Rechercher par titre ou thème...">
          </div>
        </div>
        <div class="col-md-5 text-md-end" data-aos="fade-left">
          <div class="btn-group" role="group">
            <button type="button" class="btn btn-outline-dark active" onclick="filterCategory('all', this)">Toutes</button>
            <button type="button" class="btn btn-outline-dark" onclick="filterCategory('Culte', this)">Cultes</button>
            <button type="button" class="btn btn-outline-dark" onclick="filterCategory('Cérémonie', this)">Cérémonies</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- LISTE EXCLUSIVE DES 2 VIDÉOS -->
  <section class="py-5">
    <div class="container">
      <div class="row g-4 justify-content-center" id="predicationGrid">
        
        <!-- VIDÉO 1 : Ordination Pastorale -->
        <div class="col-md-6 col-lg-6 predication-card" data-category="Cérémonie" data-aos="fade-up" data-aos-delay="100">
          <div class="card border-0 shadow-sm h-100 card-hover">
            <div class="ratio ratio-16x9">
              <iframe src="https://www.youtube.com/embed/5dLc4AYX64o" title="Ordination Pastorale du Pasteur George Matiti" allowfullscreen></iframe>
            </div>
            <div class="card-body">
              <span class="badge bg-warning text-dark mb-2">Cérémonie</span>
              <h5 class="card-title fw-bold text-primary-custom search-title">Ordination Pastorale du Pasteur George Matiti | Cérémonie Officielle & Bénédiction</h5>
              <p class="card-text text-muted small search-desc">Revivez l'intégralité de la cérémonie d'ordination pastorale, un moment solennel de bénédiction et d'investiture dans le ministère.</p>
            </div>
            <!--<div class="card-footer bg-transparent border-0 pb-3 text-end">-->
            <!--  <a href="https://www.youtube.com/watch?v=5dLc4AYX64o" target="_blank" class="btn btn-sm btn-outline-danger font-weight-bold"><i class="fa-brands fa-youtube me-1"></i> Regarder sur YouTube</a>-->
            <!--</div>-->
          </div>
        </div>

        <!-- VIDÉO 2 : Culte de Clôture Mois de la Femme -->
        <div class="col-md-6 col-lg-6 predication-card" data-category="Culte" data-aos="fade-up" data-aos-delay="200">
          <div class="card border-0 shadow-sm h-100 card-hover">
            <div class="ratio ratio-16x9">
              <iframe src="https://www.youtube.com/embed/SKDNheBS2CM" title="CULTE DE CLÔTURE DU MOIS DE LA FEMME" allowfullscreen></iframe>
            </div>
            <div class="card-body">
              <span class="badge bg-primary mb-2">Culte</span>
              <h5 class="card-title fw-bold text-primary-custom search-title">CULTE DE CLÔTURE DU MOIS DE LA FEMME | Célébration, Louange & Message Puissant</h5>
              <p class="card-text text-muted small search-desc">Un culte spécial marqué par la célébration, l'adoration et un message d'édification pour toute l'assemblée.</p>
            </div>
            <!--<div class="card-footer bg-transparent border-0 pb-3 text-end">-->
            <!--  <a href="https://www.youtube.com/watch?v=SKDNheBS2CM" target="_blank" class="btn btn-sm btn-outline-danger font-weight-bold"><i class="fa-brands fa-youtube me-1"></i> Regarder sur YouTube</a>-->
            <!--</div>-->
          </div>
        </div>

      </div>
    </div>
  </section>

  <footer class="bg-primary-custom text-white py-4 mt-5">
    <div class="container text-center text-md-start">
      <div class="row g-4">
        <div class="col-md-6">
          <h5 class="fw-bold text-accent">Église Jésus-Christ Mon Ami (E.J.C.A.)</h5>
          <p class="small mb-1"><i class="fa-solid fa-location-dot me-2"></i>N° 119b, Rue Kokolo, Q. Ntomba, Bumbu, Kinshasa, RDC</p>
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
    AOS.init({ duration: 800, once: true });

    function filterPredications() {
      let input = document.getElementById('searchInput').value.toLowerCase();
      let cards = document.getElementsByClassName('predication-card');
      for (let i = 0; i < cards.length; i++) {
        let title = cards[i].querySelector('.search-title').innerText.toLowerCase();
        let desc = cards[i].querySelector('.search-desc').innerText.toLowerCase();
        cards[i].style.display = (title.includes(input) || desc.includes(input)) ? "" : "none";
      }
    }

    function filterCategory(category, button) {
      let cards = document.getElementsByClassName('predication-card');
      let buttons = button.parentElement.getElementsByClassName('btn');
      for (let b of buttons) b.classList.remove('active');
      button.classList.add('active');
      for (let i = 0; i < cards.length; i++) {
        let cardCategory = cards[i].getAttribute('data-category');
        cards[i].style.display = (category === 'all' || cardCategory === category) ? "" : "none";
      }
    }
  </script>
</body>
</html>