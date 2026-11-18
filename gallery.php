<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Galerie Photos - Église Jésus-Christ Mon Ami (E.J.C.A.)</title>
  
  <link rel="shortcut icon" href="assets/images/logo/WhatsApp Image 2026-09-17 at 17.43.10.jpeg" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <style>
    :root { 
      --primary-color: #1a365d; 
      --accent-color: #d69e2e; 
      --light-bg: #f8f9fa;
    }
    body { 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
      color: #2d3748; 
    }
    .bg-primary-custom { background-color: var(--primary-color) !important; }
    .text-primary-custom { color: var(--primary-color) !important; }
    .text-accent { color: var(--accent-color) !important; }
    .btn-accent { background-color: var(--accent-color); color: #fff; font-weight: 600; border: none; }
    .btn-accent:hover { background-color: #b7791f; color: #fff; }

    /* Page Header */
    .page-header {
      background: linear-gradient(rgba(26, 54, 93, 0.85), rgba(26, 54, 93, 0.85)), 
                  url('https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
      padding: 90px 0 60px 0;
      color: white;
    }

    /* Styles Galerie */
    .gallery-container {
      position: relative;
      overflow: hidden;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      background-color: #e2e8f0;
      height: 240px;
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
      top: 0; left: 0; width: 100%; height: 100%;
      background: rgba(26, 54, 93, 0.65);
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      transition: opacity 0.3s ease;
      color: white;
      font-size: 1.8rem;
    }
    .gallery-container:hover .gallery-img { transform: scale(1.1); }
    .gallery-container:hover .gallery-overlay { opacity: 1; }
  </style>
</head>
<body>

<?php include 'layout/navbar.php'; ?>

  <header class="page-header text-center">
    <div class="container">
      <h1 class="display-4 fw-bold mb-2">Galerie Photos</h1>
      <p class="lead mb-0">Immergez-vous dans la vie spirituelle et les événements de notre communauté.</p>
    </div>
  </header>

  <section class="py-5">
    <div class="container">
      <div class="text-center mb-4" data-aos="fade-up">
        <p class="text-muted">Cliquez sur une image pour l'afficher en grand écran.</p>
      </div>

      <div class="row g-4">
        <?php
          $folder = 'assets/images/gallery/';
          $supported_format = array('gif', 'jpg', 'jpeg', 'png', 'webp', 'JPG', 'JPEG', 'PNG');$images = array();

          if (is_dir($folder)) {
              $dir = opendir($folder);
              while (($file = readdir($dir)) !== false) {
                  $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                  if (in_array($ext, $supported_format)) {$images[] = $folder .$file;
                  }
              }
              closedir($dir);
          }

          shuffle($images);
          $selected_images = array_slice($images, 0, 32);

          if (!empty($selected_images)) {
              foreach ($selected_images as $index =>$image_path) {
                  echo '
                  <div class="col-6 col-md-4 col-lg-3" data-aos="zoom-in" data-aos-delay="' . (($index % 4) * 100) . '">
                    <div class="gallery-container" onclick="openLightbox(\'' . $image_path . '\')">
                      <img src="' . $image_path . '" class="gallery-img" alt="Photo E.J.C.A. ' . ($index + 1) . '">
                      <div class="gallery-overlay">
                        <i class="fa-solid fa-expand"></i>
                      </div>
                    </div>
                  </div>';
              }
          } else {
              echo '<div class="col-12"><p class="alert alert-warning text-center">Aucune photo trouvée dans le dossier <strong>images/</strong>.</p></div>';
          }
        ?>
      </div>
    </div>
  </section>

  <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content bg-transparent border-0 text-center">
        <div class="modal-body p-0 position-relative">
          <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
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
    function openLightbox(src) {
      document.getElementById('modalImage').src = src;
      new bootstrap.Modal(document.getElementById('imageModal')).show();
    }
  </script>
</body>
</html>