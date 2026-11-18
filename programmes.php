<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programmes - Église E.J.C.A.</title>
    <link rel="shortcut icon" href="assets/images/logo/WhatsApp Image 2026-09-17 at 17.43.10.jpeg" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    :root {
        --primary-color: #1a365d;
        --accent-color: #d69e2e;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #2d3748;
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

    .page-header {
        background: var(--primary-color);
        color: white;
        padding: 60px 0;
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

    <!-- Nav -->
    <?php include 'layout/navbar.php'; ?>

    <header class="page-header text-center">
        <div class="container">
            <h1 class="fw-bold">Programme des Cultes</h1>
            <p class="lead">Découvrez nos horaires et rejoignez-nous durant la semaine.</p>
        </div>
    </header>

    <!-- A LA UNE  -->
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
            <div class="row g-4">

                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm p-4 h-100 border-top border-4 border-warning">
                        <i class="fa-solid fa-sun text-accent fs-1 mb-3"></i>
                        <h4 class="fw-bold text-primary-custom">Chaque Matin</h4>
                        <p class="fs-5 fw-semibold mb-1">5h30 – 6h30</p>
                        <p class="text-muted small">Cultes matinaux quotidiens pour bien commencer la journée dans la
                            prière.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm p-4 h-100 border-top border-4 border-primary">
                        <i class="fa-solid fa-user-group text-accent fs-1 mb-3"></i>
                        <h4 class="fw-bold text-primary-custom">Chaque Mardi</h4>
                        <p class="mb-1"><strong>17h30 – 19h30 :</strong> Culte des Jeunes</p>
                        <p class="mb-0"><strong>22h00 – 00h00 :</strong> Nuit de prières</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm p-4 h-100 border-top border-4 border-warning">
                        <i class="fa-solid fa-book-open text-accent fs-1 mb-3"></i>
                        <h4 class="fw-bold text-primary-custom">Chaque Mercredi</h4>
                        <p class="fs-5 fw-semibold mb-1">17h30 – 19h30</p>
                        <p class="text-muted small">Culte d'enseignement biblique pour approfondir la Parole de Dieu.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm p-4 h-100 border-top border-4 border-primary">
                        <i class="fa-solid fa-shield-halved text-accent fs-1 mb-3"></i>
                        <h4 class="fw-bold text-primary-custom">Chaque Vendredi</h4>
                        <p class="mb-1"><strong>17h30 – 19h30 :</strong> Combat spirituel</p>
                        <p class="mb-0"><strong>22h00 – 00h00 :</strong> Nuit de prières</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm p-4 h-100 border-top border-4 border-warning">
                        <i class="fa-solid fa-person-breastfeeding text-accent fs-1 mb-3"></i>
                        <h4 class="fw-bold text-primary-custom">Chaque Samedi</h4>
                        <p class="fs-5 fw-semibold mb-1">07h30 – 09h30</p>
                        <p class="text-muted small">Rencontre et communion des Mamans.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm p-4 h-100 bg-primary-custom text-white">
                        <i class="fa-solid fa-church text-accent fs-1 mb-3"></i>
                        <h4 class="fw-bold text-accent">Chaque Dimanche</h4>
                        <p class="fs-4 fw-bold mb-1">09h30 – 12h30</p>
                        <p class="text-white-50 small">Grand Culte dominical de louange et d'action de grâce.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary-custom text-white py-4">
        <div class="container text-center text-md-start">
            <div class="row g-4">
                <div class="col-md-6">
                    <h5 class="fw-bold text-accent">Église Jésus-Christ Mon Ami (E.J.C.A.)</h5>
                    <p class="small mb-1"><i class="fa-solid fa-location-dot me-2"></i>N° 119b, Rue Kokolo, Q. Ntomba,
                        Bumbu, Kinshasa, RDC</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="small mb-0">&copy; 2026 Église E.J.C.A. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>