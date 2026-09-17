<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Programmes - Église E.J.C.A.</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root { --primary-color: #1a365d; --accent-color: #d69e2e; }
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #2d3748; }
    .bg-primary-custom { background-color: var(--primary-color) !important; }
    .text-primary-custom { color: var(--primary-color) !important; }
    .text-accent { color: var(--accent-color) !important; }
    .page-header { background: var(--primary-color); color: white; padding: 60px 0; }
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

  <section class="py-5">
    <div class="container">
      <div class="row g-4">
        
        <div class="col-md-6 col-lg-4">
          <div class="card border-0 shadow-sm p-4 h-100 border-top border-4 border-warning">
            <i class="fa-solid fa-sun text-accent fs-1 mb-3"></i>
            <h4 class="fw-bold text-primary-custom">Chaque Matin</h4>
            <p class="fs-5 fw-semibold mb-1">5h30 – 6h30</p>
            <p class="text-muted small">Cultes matinaux quotidiens pour bien commencer la journée dans la prière.</p>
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
            <p class="text-muted small">Culte d'enseignement biblique pour approfondir la Parole de Dieu.</p>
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
          <p class="small mb-1"><i class="fa-solid fa-location-dot me-2"></i>N° 119b, Rue Kokolo, Q. Ntomba, Bumbu, Kinshasa, RDC</p>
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