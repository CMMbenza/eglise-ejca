<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Église Jésus-Christ Mon Ami (E.J.C.A.)</title>

    <link rel="shortcut icon" href="assets/images/logo/WhatsApp Image 2026-09-17 at 17.43.10.jpeg" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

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

    .bg-primary-custom {
        background-color: var(--primary-color) !important;
    }

    .text-primary-custom {
        color: var(--primary-color) !important;
    }

    .text-accent {
        color: var(--accent-color) !important;
    }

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
        background: linear-gradient(rgba(26, 54, 93, 0.85), rgba(26, 54, 93, 0.85)),
            url('https://images.unsplash.com/photo-1507692049790-de58290a4334?auto=format&fit=crop&w=600&q=80') center/cover no-repeat;
        padding: 130px 0;
        color: white;
    }

    /* Verset du Jour */
    .verse-card {
        border-left: 5px solid var(--accent-color);
        background-color: #ffffff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    /* Cards & Interactions */
    .card-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15) !important;
    }

    /* Galerie Interactive PHP */
    .gallery-container {
        position: relative;
        overflow: hidden;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        background-color: #e2e8f0;
        height: 200px;
        cursor: pointer;
    }

    .gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(26, 54, 93, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        color: white;
        font-size: 1.5rem;
    }

    .gallery-container:hover .gallery-img {
        transform: scale(1.1);
    }

    .gallery-container:hover .gallery-overlay {
        opacity: 1;
    }

    /* Video Player Ratio */
    .ratio-16x9 {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    /* a la une  */

    .celebration-section {
        padding: 80px 20px;
        background: #fffaf0;
    }

    .celebration-container {
        max-width: 1150px;
        margin: auto;
    }

    .celebration-heading {
        text-align: center;
        margin-bottom: 45px;
    }

    .celebration-heading span {
        color: #b8860b;
        font-weight: 700;
        letter-spacing: 3px;
        font-size: 13px;
    }

    .celebration-heading h2 {
        font-size: 34px;
        color: #5b260c;
        margin: 15px 0;
        font-weight: 800;
    }

    .celebration-heading p {
        color: #666;
        font-size: 16px;
        line-height: 1.7;
    }

    /* Deux colonnes */
    .celebration-content {
        display: grid;
        grid-template-columns: 0.85fr 1.15fr;
        gap: 55px;
        align-items: center;
    }

    /* Affiche */
    .celebration-poster {
        text-align: center;
    }

    .celebration-poster a {
        display: block;
        background: white;
        padding: 10px;
        border-radius: 15px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .celebration-poster img {
        display: block;
        width: 100%;
        height: auto;
        border-radius: 10px;
    }

    .celebration-poster small {
        display: block;
        margin-top: 12px;
        color: #888;
    }

    /* Informations */
    .celebration-info h3 {
        font-size: 28px;
        color: #5b260c;
        margin-bottom: 15px;
    }

    .info-description {
        color: #666;
        line-height: 1.8;
        margin-bottom: 30px;
    }

    .info-item {
        display: flex;
        align-items: flex-start;
        gap: 18px;
        margin-bottom: 23px;
    }

    .info-icon {
        min-width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff0d0;
        border-radius: 12px;
        font-size: 23px;
    }

    .info-item h4 {
        color: #5b260c;
        font-size: 16px;
        margin: 0 0 6px;
    }

    .info-item p {
        color: #555;
        line-height: 1.7;
        margin: 0;
    }

    .info-item small {
        color: #888;
    }

    .celebration-message {
        background: #fff0d0;
        border-left: 4px solid #c18b19;
        padding: 18px;
        border-radius: 5px;
        margin-top: 25px;
    }

    .celebration-message p {
        color: #5b260c;
        line-height: 1.7;
        margin: 0;
        font-weight: 600;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .celebration-section {
            padding: 50px 15px;
        }

        .celebration-content {
            grid-template-columns: 1fr;
            gap: 35px;
        }

        .celebration-poster {
            max-width: 430px;
            margin: auto;
        }

        .celebration-heading h2 {
            font-size: 26px;
        }

        .celebration-info h3 {
            font-size: 23px;
        }
    }
    </style>
</head>

<body>

    <?php include 'layout/navbar.php'; ?>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-3 fw-bold mb-3 animate__animated animate__fadeInDown">Église Jésus-Christ Mon Ami</h1>
            <p class="lead mb-4 fs-4 animate__animated animate__fadeInUp animate__delay-1s">Une église charismatique au
                service de la foi, de la transformation spirituelle et du développement communautaire.</p>
            <div class="d-flex justify-content-center gap-3 animate__animated animate__zoomIn animate__delay-1s">
                <a href="programmes.php" class="btn btn-accent btn-lg px-4">Nos Cultes</a>
                <a href="a-propos.php" class="btn btn-outline-light btn-lg px-4">Découvrir l'Église</a>
            </div>
        </div>
    </header>

    <section class="py-4 bg-light border-bottom">
        <div class="container" data-aos="fade-up">
            <div class="verse-card p-4 rounded d-flex align-items-center gap-3">
                <div class="text-accent fs-1 d-none d-md-block ms-2">
                    <i class="fa-solid fa-quote-left"></i>
                </div>
                <div>
                    <h6 class="text-uppercase fw-bold text-accent mb-1"><i
                            class="fa-solid fa-book-bible me-2"></i>Verset Méditation</h6>
                    <blockquote class="blockquote mb-1 fs-5 italic">
                        « Car je connais les projets que j'ai formés sur vous, dit l'Éternel, projets de paix et non de
                        malheur, afin de vous donner un avenir et de l'espérance. »
                    </blockquote>
                    <figcaption class="blockquote-footer mb-0 fw-semibold text-primary-custom mb-3">
                        Jérémie 29:11
                    </figcaption>
                </div>
            </div>
        </div>
    </section>

    <!-- A LA UNE -->
    <section class="celebration-section" id="celebration">
        <div class="celebration-container">

            <div class="celebration-heading">
                <span>ÉVÉNEMENT SPÉCIAL</span>
                <h2>Grande célébration des 10 ans</h2>
                <p>
                    L'Église Jésus-Christ Mon Ami vous invite
                    à célébrer une décennie de foi, de grâce et de témoignage.
                </p>
            </div>

            <div class="celebration-content">

                <!-- COLONNE GAUCHE : AFFICHE -->
                <div class="celebration-poster">
                    <a href="assets/images/a_la_une/affiche-10-ans.jpg" target="_blank" rel="noopener noreferrer">
                        <img src="assets/images/a_la_une/affiche-10-ans.jpg"
                            alt="Affiche Grande célébration des 10 ans">
                    </a>
                    <small>Cliquez sur l'affiche pour l'agrandir</small>
                </div>

                <!-- COLONNE DROITE : INFORMATIONS -->
                <div class="celebration-info">

                    <h3>10 ans d'existence, ça se célèbre !</h3>

                    <p class="info-description">
                        Dix années de bénédictions, de louanges,
                        de prières et de fidélité de Dieu.
                        Venez partager avec nous ce moment exceptionnel
                        de reconnaissance et de réjouissance.
                    </p>

                    <div class="info-item">
                        <div class="info-icon">📅</div>
                        <div>
                            <h4>Date de l'événement</h4>
                            <p>Dimanche 22 novembre 2026</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">🕒</div>
                        <div>
                            <h4>Heure</h4>
                            <p>De 13h30 à 19h00</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">📍</div>
                        <div>
                            <h4>Lieu de la célébration</h4>
                            <p>Avenue Loya, Commune de Bumbu</p>
                            <small>Entre Assossa et Birmanie</small>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">🙏</div>
                        <div>
                            <h4>Invités spéciaux</h4>
                            <p>
                                Maman Eunice Manyanga<br>
                                Couple pastoral George et Georgette<br>
                                Maman L'Or Mbongo
                            </p>
                        </div>
                    </div>

                    <div class="celebration-message">
                        <p>
                            Votre présence sera pour nous une grande joie.
                            Ne manquez pas ce rendez-vous exceptionnel !
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <img src="https://eglise-ejca.notechgroup.com/images/WhatsApp%20Image%202026-08-28%20at%2013.01.40.jpeg"
                        class="img-fluid rounded-3 shadow-lg" alt="Assemblée E.J.C.A.">
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <h2 class="fw-bold text-primary-custom mb-3">Bienvenue à l'E.J.C.A.</h2>
                    <p class="lead text-muted">Créée en 2014, l’Église Jésus-Christ Mon Ami (E.J.C.A. / Asbl) est une
                        communauté chrétienne évangélique dédiée à l'annonce de l'Évangile et à l'action sociale en
                        République Démocratique du Congo.</p>
                    <div class="p-3 bg-light rounded border-start border-4 border-warning mb-4">
                        <h5 class="mb-1 text-primary-custom fw-bold"><i
                                class="fa-solid fa-location-dot text-accent me-2"></i>Siège Social</h5>
                        <p class="mb-0 text-muted">N° 119b, Rue Kokolo, Q. Ntomba, Commune de Bumbu, Kinshasa, RDC.</p>
                    </div>
                    <a href="a-propos.php" class="btn btn-accent px-4 py-2">En savoir plus sur notre histoire</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="fw-bold text-primary-custom mb-2" data-aos="fade-up">Rendez-vous de la Semaine</h2>
            <p class="text-muted mb-5" data-aos="fade-up" data-aos-delay="100">Venez prier et partager la Parole de Dieu
                avec nous.</p>

            <div class="row g-4">
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="card border-0 shadow-sm p-4 h-100 card-hover">
                        <i class="fa-solid fa-sun text-accent fs-1 mb-3"></i>
                        <h5 class="fw-bold text-primary-custom">Cultes Matinaux</h5>
                        <p class="text-muted mb-0">Chaque jour de 5h30 à 6h30</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="card border-0 shadow-sm p-4 h-100 card-hover">
                        <i class="fa-solid fa-book-open text-accent fs-1 mb-3"></i>
                        <h5 class="fw-bold text-primary-custom">Enseignement</h5>
                        <p class="text-muted mb-0">Mercredi de 17h30 à 19h30</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
                    <div class="card border-0 shadow-sm p-4 h-100 bg-primary-custom text-white card-hover">
                        <i class="fa-solid fa-church text-accent fs-1 mb-3"></i>
                        <h5 class="fw-bold text-accent">Culte Dominical</h5>
                        <p class="text-white-50 mb-0">Dimanche de 9h30 à 12h30</p>
                    </div>
                </div>
            </div>

            <div class="mt-4" data-aos="fade-up">
                <a href="programmes.php" class="btn btn-outline-dark">Voir tout le programme hebdomadaire</a>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold text-primary-custom mb-2"><i class="fa-solid fa-video text-accent me-2"></i>Blog
                    Vidéo & Enseignement</h2>
                <p class="text-muted">Suivez nos prédications et messages d'édification en vidéo.</p>
            </div>

            <div class="row align-items-center g-4">
                <div class="col-lg-7" data-aos="fade-right">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/5dLc4AYX64o" title="Enseignement E.J.C.A."
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div>
                </div>
                <div class="col-lg-5" data-aos="fade-left">
                    <span class="badge bg-warning text-dark mb-2">A LA UNE</span>
                    <h3 class="fw-bold text-primary-custom mb-3">Ordination Pastorale du Pasteur George Matiti |
                        Cérémonie Officielle & Bénédiction</h3>
                    <p class="text-muted mb-3">Nous vous présentons l'intégralité de la cérémonie solennelle
                        d'Ordination du Pasteur George Matiti.
                        À travers ce culte spécial, l'Église célèbre l'appel de Dieu sur la vie du Pasteur George Matiti
                        et l'investit officiellement dans son ministère pastoral.
                        Remercions le Seigneur pour ce nouveau berger et prions pour que son ministère porte du fruit en
                        abondance.</p>
                    <!-- <ul class="list-unstyled mb-4">
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-accent me-2"></i> Orateur : Comité
                            Pastoral E.J.C.A.</li>
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-accent me-2"></i> Thème : La
                            Persévérance dans la Prière</li>
                    </ul> -->
                    <a href="predication.php" class="btn btn-accent"><i class="fa-brands fa-plus me-2"></i> Savoir
                        plus</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold text-primary-custom mb-2">Articles & Enseignements</h2>
                <p class="text-muted">Retrouvez nos conseils spirituels et actualités communautaires.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <img src="https://images.unsplash.com/photo-1507692049790-de58290a4334?auto=format&fit=crop&w=600&q=80"
                            class="card-img-top" alt="Prière Matinale" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <span class="badge bg-warning text-dark mb-2">Enseignement</span>
                            <h5 class="card-title fw-bold text-primary-custom">La Puissance de la Prière Matinale</h5>
                            <p class="card-text text-muted small">Découvrez pourquoi consacrer les premières minutes de
                                sa journée à Dieu transforme notre vie spirituelle.</p>
                        </div>
                        <div class="card-footer bg-transparent border-0 pb-3">
                            <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i> 15 Août 2026</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <img src="https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?auto=format&fit=crop&w=600&q=80"
                            class="card-img-top" alt="Action Sociale" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">Communauté</span>
                            <h5 class="card-title fw-bold text-primary-custom">L'Action Sociale selon l'Évangile</h5>
                            <p class="card-text text-muted small">Retour sur les projets d'autosuffisance et de soutien
                                apportés aux familles du quartier Ntomba à Bumbu.</p>
                        </div>
                        <div class="card-footer bg-transparent border-0 pb-3">
                            <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i> 02 Août 2026</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card border-0 shadow-sm h-100 card-hover">
                        <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=600&q=80"
                            class="card-img-top" alt="Culte Jeunesse" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <span class="badge bg-success mb-2">Jeunesse</span>
                            <h5 class="card-title fw-bold text-primary-custom">Préparation au Culte des Jeunes</h5>
                            <p class="card-text text-muted small">Nos réunions du mardi soir permettent d'équiper la
                                jeunesse pour faire face aux défis contemporains.</p>
                        </div>
                        <div class="card-footer bg-transparent border-0 pb-3">
                            <small class="text-muted"><i class="fa-regular fa-calendar me-1"></i> 20 Juillet
                                2026</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center"> <a href="blog.php" class="btn btn-accent mt-3 text-center"><i
                        class="fa-brands fa-plus me-2"></i>Savoir plus</a>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container text-center">
            <h2 class="fw-bold text-primary-custom mb-2" data-aos="fade-up">Galerie Photos</h2>
            <div class="row g-3">
                <?php
          $folder = 'assets/images/gallery/';
          $supported_format = array('gif', 'jpg', 'jpeg', 'png', 'webp', 'JPG', 'JPEG', 'PNG');
          $images = array();

          if (is_dir($folder)) {
              $dir = opendir($folder);
              while (($file = readdir($dir)) !== false) {
                  $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                  if (in_array($ext, $supported_format)) {
                      $images[] = $folder . $file;
                  }
              }
              closedir($dir);
          }

          shuffle($images);
          $selected_images = array_slice($images, 0, 16);

          if (!empty($selected_images)) {
              foreach ($selected_images as $index => $image_path) {
                  echo '
                  <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="' . (($index % 4) * 100) . '">
                    <div class="gallery-container" onclick="openLightbox(\'' . $image_path . '\')">
                      <img src="' . $image_path . '" class="gallery-img" alt="Photo E.J.C.A. ' . ($index + 1) . '">
                      <div class="gallery-overlay">
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                      </div>
                    </div>
                  </div>';
              }
          } else {
              echo '<div class="col-12"><p class="alert alert-warning">Déposez vos photos dans le dossier <strong>images/</strong> pour les voir apparaître automatiquement ici.</p></div>';
          }
        ?>
            </div>
            <a href="gallery.php" class="btn btn-accent mt-3"><i class="fa-brands fa-plus me-2"></i>Savoir plus</a>

        </div>
    </section>

    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0 text-center">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                    <img src="" id="modalImage" class="img-fluid rounded shadow-lg" alt="Image agrandie">
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-primary-custom text-white py-4 mt-5">
        <div class="container text-center text-md-start">
            <div class="row g-4">
                <div class="col-md-6">
                    <h5 class="fw-bold text-accent">Église Jésus-Christ Mon Ami (E.J.C.A.)</h5>
                    <p class="small mb-1"><i class="fa-solid fa-location-dot me-2"></i>N° 119b, Rue Kokolo, Q. Ntomba,
                        Bumbu, Kinshasa, RDC</p>
                    <p class="small"><i class="fa-solid fa-users me-2"></i>ASBL régie selon la loi N° 004/2001 en RDC
                    </p>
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

    // Fonction pour ouvrir la boîte de dialogue d'agrandissement d'image
    function openLightbox(imageSrc) {
        document.getElementById('modalImage').src = imageSrc;
        var myModal = new bootstrap.Modal(document.getElementById('imageModal'));
        myModal.show();
    }
    </script>
</body>

</html>