<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact - Église E.J.C.A.</title>
  <link rel="shortcut icon" href="assets/images/logo/WhatsApp Image 2026-09-17 at 17.43.10.jpeg" type="image/x-icon">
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
      <h1 class="fw-bold">Contactez-nous</h1>
      <p class="lead">Nous serons heureux de vous accueillir ou de répondre à vos questions.</p>
    </div>
  </header>

  <section class="py-5">
    <div class="container">
      <div class="row g-5">
        
        <!-- Informations de contact -->
        <div class="col-lg-5">
          <h3 class="fw-bold text-primary-custom mb-4">Nos Coordonnées</h3>
          
          <div class="d-flex mb-4">
            <div class="text-accent fs-3 me-3"><i class="fa-solid fa-location-dot"></i></div>
            <div>
              <h5 class="fw-bold mb-1">Siège Social & Administratif</h5>
              <p class="text-muted mb-0">N° 119b, Rue Kokolo, Quartier Ntomba, Commune de Bumbu, Kinshasa, RDC.</p>
            </div>
          </div>

          <div class="d-flex mb-4">
            <div class="text-accent fs-3 me-3"><i class="fa-solid fa-city"></i></div>
            <div>
              <h5 class="fw-bold mb-1">Zones d'implantation</h5>
              <p class="text-muted mb-0">Communes de Bumbu et Mont-Ngafula (Kinshasa).</p>
            </div>
          </div>

          <div class="d-flex">
            <div class="text-accent fs-3 me-3"><i class="fa-solid fa-id-card"></i></div>
            <div>
              <h5 class="fw-bold mb-1">Statut Légal</h5>
              <p class="text-muted mb-0">Association Sans But Lucratif (ASBL) - Loi N° 004/2001 en RDC.</p>
            </div>
          </div>
        </div>

        <!-- Formulaire de contact -->
        <div class="col-lg-7">
          <div class="card border-0 shadow-sm p-4">
            <h3 class="fw-bold text-primary-custom mb-4">Envoyez-nous un message</h3>
            <form>
              <div class="mb-3">
                <label for="name" class="form-label">Nom complet</label>
                <input type="text" class="form-control" id="name" placeholder="Votre nom" required>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Adresse E-mail / Téléphone</label>
                <input type="text" class="form-control" id="email" placeholder="Votre email ou numéro WhatsApp" required>
              </div>
              <div class="mb-3">
                <label for="subject" class="form-label">Sujet</label>
                <input type="text" class="form-control" id="subject" placeholder="Demande de prière, information, partenariat...">
              </div>
              <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" rows="4" placeholder="Votre message..." required></textarea>
              </div>
              <button type="submit" class="btn btn-warning w-100 text-white fw-bold">Envoyer le message</button>
            </form>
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