<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À Propos - Église E.J.C.A.</title>
    <link rel="shortcut icon" href="assets/images/logo/WhatsApp Image 2026-09-17 at 17.43.10.jpeg" type="image/x-icon">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Library (Animations au scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Animate.css -->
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

        .bg-primary-custom {
            background-color: var(--primary-color) !important;
        }

        .text-primary-custom {
            color: var(--primary-color) !important;
        }

        .text-accent {
            color: var(--accent-color) !important;
        }

        /* Hero Banner */
        .page-header {
            background: linear-gradient(rgba(26, 54, 93, 0.92), rgba(26, 54, 93, 0.92)), 
                        url('https://images.unsplash.com/photo-1438232992991-995b7058bbb3?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            color: white;
            padding: 80px 0;
        }

        /* Cartes & Survol */
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.12) !important;
        }

        /* Styles spécifiques aux photos de profil */
        .profile-img-container {
            width: 90px;
            height: 90px;
            min-width: 90px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid var(--accent-color);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            margin-right: 20px;
            background-color: #e2e8f0;
        }

        .profile-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            transition: transform 0.4s ease;
        }

        .card-hover:hover .profile-img {
            transform: scale(1.1);
        }

        /* Section Cards Styling */
        .feature-box {
            border-left: 4px solid var(--accent-color);
        }
    </style>
</head>

<body>

    <!-- Nav -->
    <?php include 'layout/navbar.php'; ?>

    <header class="page-header text-center">
        <div class="container">
            <h1 class="fw-bold display-4 animate__animated animate__fadeInDown">Présentation de l'Église</h1>
            <p class="lead fs-5 animate__animated animate__fadeInUp animate__delay-1s">Notre histoire, nos dirigeants, nos objectifs et nos membres.</p>
        </div>
    </header>

    <section class="py-5">
        <div class="container">

            <!-- 1. Histoire -->
            <div class="mb-5 p-4 rounded-4 bg-white shadow-sm feature-box" data-aos="fade-up">
                <h2 class="text-primary-custom fw-bold"><i class="fa-solid fa-dove text-accent me-2"></i>1. Notre Histoire</h2>
                <p class="mt-3 fs-6 text-secondary leading-relaxed">
                    L’Église Jésus-Christ Mon Ami (E.J.C.A. / Asbl) est une église chrétienne à caractère international. 
                    Issue en 2014 de la Communauté Évangélique de l'Alliance au Congo (C.E.A.C.), elle s’inscrit aujourd'hui 
                    comme un acteur partenaire du développement au sein du paysage évangélique congolais.
                </p>
            </div>

            <!-- Fondateurs -->
            <div class="mb-5">
                <h3 class="h4 text-primary-custom fw-bold mb-4" data-aos="fade-right">
                    <i class="fa-solid fa-user-tie text-accent me-2"></i>Parcours des Fondateurs
                </h3>
                <div class="row g-4">
                    <!-- Fondateur 1 -->
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="card border-0 shadow-sm p-4 h-100 card-hover bg-white rounded-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="profile-img-container">
                                    <img src="assets/images/gallery/WhatsApp%20Image%202026-08-28%20at%2013.01.34%20(1).jpeg"
                                         class="profile-img"
                                         alt="Révérend Pasteur Georges Matiti">
                                </div>
                                <div>
                                    <h4 class="h5 mb-1 fw-bold text-primary-custom">Rév. Pasteur Georges Matiti</h4>
                                    <span class="badge bg-warning text-dark font-weight-bold px-2 py-1">Représentant Légal</span>
                                </div>
                            </div>
                            <p class="text-muted small mb-0">
                                Ancien diacre de l'Église Kimbanguiste, il se convertit au protestantisme en 2014 sous l'accompagnement 
                                de son épouse, la Prophétesse Georgette. Diplômé de l'Institut Facultaire de Théologie et de Développement 
                                de Kinshasa (IFTD/KIN), il est ordonné au ministère pastoral en 2019 à l'Église Christ Pain de Vie par le Rév. Dr. René Futi Luemba.
                            </p>
                        </div>
                    </div>

                    <!-- Fondateur 2 -->
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="card border-0 shadow-sm p-4 h-100 card-hover bg-white rounded-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="profile-img-container">
                                    <img src="assets/images/gallery/WhatsApp%20Image%202026-08-28%20at%2013.01.34.jpeg"
                                         class="profile-img"
                                         alt="Prophétesse Georgette Makiese">
                                </div>
                                <div>
                                    <h4 class="h5 mb-1 fw-bold text-primary-custom">Prophétesse Georgette Makiese</h4>
                                    <span class="badge bg-secondary px-2 py-1">1ᵉʳ Suppléant (Évangélisation)</span>
                                </div>
                            </div>
                            <p class="text-muted small mb-0">
                                Baptisée en 1988 à Boma au sein de la C.E.A.C., elle débute son parcours spirituel comme choriste. 
                                Arrivée à Kinshasa en 2003, elle intègre la Living Church (Kasa-Vubu) au département d'intercession. 
                                En 2006, elle est appelée par Dieu au ministère prophétique. Après un temps d'épreuves, elle met en place le « Groupe Mobile », posant les bases de la vision actuelle.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Implantation -->
            <div class="mb-5 p-4 rounded-4 shadow-sm bg-light text-dark" data-aos="zoom-in">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="text-primary-custom fw-bold h4 mb-3">
                            <i class="fa-solid fa-location-dot text-accent me-2"></i>2. Implantation & Siège Social
                        </h2>
                        <p class="mb-2 fs-6">
                            Actuellement, l'E.J.C.A. réunit une communauté vivante de <strong class="text-primary-custom">250 membres</strong> 
                            répartis dans les communes de Bumbu et de Mont-Ngafula à Kinshasa.
                        </p>
                        <p class="mb-0 text-muted small">
                            <i class="fa-solid fa-building me-1 text-accent"></i> <strong>Siège social et administratif :</strong> N° 119b, Rue Kokolo, Quartier Ntomba, Commune de Bumbu, Kinshasa, RDC.
                        </p>
                    </div>
                    <div class="col-md-4 text-center text-md-end mt-3 mt-md-0">
                        <span class="display-6 fw-bold text-accent"><i class="fa-solid fa-map-location-dot"></i></span>
                    </div>
                </div>
            </div>

            <!-- 3. Objectifs & Vision -->
            <div class="mb-5">
                <h2 class="text-primary-custom fw-bold mb-4" data-aos="fade-right">
                    <i class="fa-solid fa-bullseye text-accent me-2"></i>3. Objectifs & Vision
                </h2>
                <div class="row g-4">
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="p-4 border-0 rounded-4 bg-white shadow-sm h-100 card-hover">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fa-solid fa-cross text-accent fs-3 me-3"></i>
                                <h4 class="text-primary-custom fw-bold mb-0">Mission Spirituelle</h4>
                            </div>
                            <ul class="list-unstyled text-muted small mt-3 mb-0">
                                <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i>Annonce de l'Évangile de grâce.</li>
                                <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i>Prières de guérison et de délivrance.</li>
                                <li class="mb-0"><i class="fa-solid fa-check text-success me-2"></i>Enseignements et séminaires bibliques.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="p-4 border-0 rounded-4 bg-white shadow-sm h-100 card-hover">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fa-solid fa-hand-holding-heart text-accent fs-3 me-3"></i>
                                <h4 class="text-primary-custom fw-bold mb-0">Mission Sociale & Développement</h4>
                            </div>
                            <ul class="list-unstyled text-muted small mt-3 mb-0">
                                <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i>Éducation & Formation professionnelle.</li>
                                <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i>Santé & Centres de soins.</li>
                                <li class="mb-0"><i class="fa-solid fa-check text-success me-2"></i>Agriculture, Élevage & Autosuffisance.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Organisation Administrative -->
            <div class="mb-5" data-aos="fade-up">
                <h2 class="text-primary-custom fw-bold mb-3">
                    <i class="fa-solid fa-sitemap text-accent me-2"></i>4. Organisation Administrative
                </h2>
                <p class="text-muted small mb-4">L'Église est régie en conformité avec la loi N° 004/2001 relative aux ASBL en République Démocratique du Congo.</p>
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-4 bg-white rounded-4 shadow-sm border-0 h-100">
                            <h5 class="fw-bold text-primary-custom mb-3"><i class="fa-solid fa-users-gear me-2 text-accent"></i>A. Le Comité Directeur (National)</h5>
                            <ul class="list-group list-group-flush small">
                                <li class="list-group-item bg-transparent border-bottom-0 py-1"><i class="fa-solid fa-angle-right text-accent me-2"></i>Représentante Légale Coordonnateur</li>
                                <li class="list-group-item bg-transparent border-bottom-0 py-1"><i class="fa-solid fa-angle-right text-accent me-2"></i>Représentant Légal 1ᵉʳ Suppléant (Évangélisation & Inspection)</li>
                                <li class="list-group-item bg-transparent border-bottom-0 py-1"><i class="fa-solid fa-angle-right text-accent me-2"></i>Représentant Légal 2ᵉ Suppléant (Administration & Social)</li>
                                <li class="list-group-item bg-transparent border-bottom-0 py-1"><i class="fa-solid fa-angle-right text-accent me-2"></i>Secrétariat Général (Général et Adjoint)</li>
                                <li class="list-group-item bg-transparent border-bottom-0 py-1"><i class="fa-solid fa-angle-right text-accent me-2"></i>Trésorerie Générale (Général et Adjoint)</li>
                                <li class="list-group-item bg-transparent border-bottom-0 py-1"><i class="fa-solid fa-angle-right text-accent me-2"></i>Commissaires aux Comptes (2)</li>
                                <li class="list-group-item bg-transparent border-bottom-0 py-1"><i class="fa-solid fa-angle-right text-accent me-2"></i>Conseillers Généraux (2) & Chefs de Départements</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 bg-white rounded-4 shadow-sm border-0 h-100">
                            <h5 class="fw-bold text-primary-custom mb-3"><i class="fa-solid fa-network-wired me-2 text-accent"></i>B. Structures Provinciales & Locales</h5>
                            <div class="mb-3 p-3 bg-light rounded-3">
                                <h6 class="fw-bold text-primary-custom mb-1">En Province</h6>
                                <p class="small text-muted mb-0">Administrée par un Comité Provincial (Représentant, Secrétaire, Trésorier, Commissaire aux comptes, Conseiller, Chefs de départements).</p>
                            </div>
                            <div class="p-3 bg-light rounded-3">
                                <h6 class="fw-bold text-primary-custom mb-1">À l'Église Locale (Paroisse)</h6>
                                <p class="small text-muted mb-0">Dirigée par un Comité Paroissial sous la conduite du Pasteur Titulaire, assisté du Pasteur Assistant, du Secrétaire, du Trésorier, des Diacres et des responsables de commissions.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. Nos Membres -->
            <div data-aos="fade-up">
                <h2 class="text-primary-custom fw-bold mb-4">
                    <i class="fa-solid fa-users text-accent me-2"></i>5. Nos Membres
                </h2>
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-white border-0 rounded-4 text-center shadow-sm card-hover h-100">
                            <i class="fa-solid fa-user-check text-accent fs-3 mb-2"></i>
                            <h6 class="fw-bold text-primary-custom">Membres Effectifs</h6>
                            <p class="small text-muted mb-0" style="font-size: 0.8rem;">Dirigeants et fidèles engagés à la doctrine.</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-white border-0 rounded-4 text-center shadow-sm card-hover h-100">
                            <i class="fa-solid fa-user-plus text-accent fs-3 mb-2"></i>
                            <h6 class="fw-bold text-primary-custom">Membres Adhérents</h6>
                            <p class="small text-muted mb-0" style="font-size: 0.8rem;">Personnes en phase d’intégration ou soutien régulier.</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-white border-0 rounded-4 text-center shadow-sm card-hover h-100">
                            <i class="fa-solid fa-award text-accent fs-3 mb-2"></i>
                            <h6 class="fw-bold text-primary-custom">Membres d'Honneur</h6>
                            <p class="small text-muted mb-0" style="font-size: 0.8rem;">Partenaires accompagnant les projets communautaires.</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 bg-white border-0 rounded-4 text-center shadow-sm card-hover h-100">
                            <i class="fa-solid fa-handshake text-accent fs-3 mb-2"></i>
                            <h6 class="fw-bold text-primary-custom">Sympathisants</h6>
                            <p class="small text-muted mb-0" style="font-size: 0.8rem;">Soutiens des actions de l’organisation.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialisation de la librairie d'animations
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
</body>

</html>