<?php
function renderGallerySection(string $folder, string $altPrefix, int $limit = 32): void
{
    $allowedExtensions = ['gif', 'jpg', 'jpeg', 'png', 'webp'];
    $images = [];

    if (is_dir($folder)) {
        $files = scandir($folder);
        if ($files !== false) {
            foreach ($files as $file) {
                if ($file === '.' || $file === '..') {
                    continue;
                }
                $fullPath = $folder . $file;
                if (!is_file($fullPath)) {
                    continue;
                }
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, $allowedExtensions, true)) {
                    $images[] = $folder . $file;
                }
            }
        }
    }

    shuffle($images);
    $selectedImages = array_slice($images, 0, $limit);

    if (empty($selectedImages)) {
        echo '<div class="col-12">
                <p class="alert alert-warning text-center mb-0">
                    Aucune photo trouvée dans le dossier <strong>' . htmlspecialchars($folder, ENT_QUOTES, 'UTF-8') . '</strong>.
                </p>
              </div>';
        return;
    }

    foreach ($selectedImages as $index => $imagePath) {
        $encodedSrc = htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8');
        $altText = htmlspecialchars($altPrefix . ' ' . ($index + 1), ENT_QUOTES, 'UTF-8');
        $delay = ($index % 4) * 100;

        echo '<div class="col-6 col-md-4 col-lg-3" data-aos="zoom-in" data-aos-delay="' . $delay . '">
                <div class="gallery-container" role="button" tabindex="0" data-image-src="' . $encodedSrc . '" aria-label="Agrandir ' . $altText . '">
                    <img src="' . $encodedSrc . '" class="gallery-img" alt="' . $altText . '" loading="lazy">
                    <div class="gallery-overlay">
                        <i class="fa-solid fa-expand" aria-hidden="true"></i>
                    </div>
                </div>
              </div>';
    }
}
?>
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
        background-color: #ffffff;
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
    }

    .btn-accent:hover {
        background-color: #b7791f;
        color: #fff;
    }

    /* Page Header */
    .page-header {
        background: linear-gradient(rgba(26, 54, 93, 0.85), rgba(26, 54, 93, 0.85)),
            url('https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
        padding: 90px 0 60px 0;
        color: #fff;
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

    .gallery-container:focus-visible {
        outline: 3px solid var(--accent-color);
        outline-offset: 2px;
    }

    .gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .gallery-overlay {
        position: absolute;
        inset: 0;
        background: rgba(26, 54, 93, 0.65);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        color: #fff;
        font-size: 1.8rem;
    }

    .gallery-container:hover .gallery-img,
    .gallery-container:focus-visible .gallery-img {
        transform: scale(1.1);
    }

    .gallery-container:hover .gallery-overlay,
    .gallery-container:focus-visible .gallery-overlay {
        opacity: 1;
    }

    #modalImage {
        max-height: 85vh;
        object-fit: contain;
    }
    </style>
</head>

<body>

    <?php include 'layout/navbar.php'; ?>

    <header class="page-header text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-2">Galerie Photos</h1>
            <!-- <p class="lead mb-0">Événement 10 ans d'existence de l'église.</p> -->
        </div>
    </header>

    <section class="evenement_recent py-5">
        <div class="container">
            <div class="text-center mb-4" data-aos="fade-up">
                <h2 class="text-muted">10 ans d'existence de l'église.</h2>
            </div>

            <div class="row g-4">
                <?php renderGallerySection('assets/images/evenement_recent/', 'Photo 10 ans E.J.C.A.', 32); ?>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-4" data-aos="fade-up">
                <h2 class="text-muted">Autres événements.</h2>
            </div>

            <div class="row g-4">
                <?php renderGallerySection('assets/images/gallery/', 'Photo Événement E.J.C.A.', 32); ?>
            </div>
        </div>
    </section>

    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-transparent border-0 text-center">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                        data-bs-dismiss="modal" aria-label="Fermer"></button>
                    <img src="" id="modalImage" class="img-fluid rounded shadow-lg" alt="Image agrandie">
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-primary-custom text-white py-4 mt-5">
        <div class="container text-center text-md-start">
            <div class="row g-4 align-items-center">
                <div class="col-md-6">
                    <h5 class="fw-bold text-accent">Église Jésus-Christ Mon Ami (E.J.C.A.)</h5>
                    <p class="small mb-0">
                        <i class="fa-solid fa-location-dot me-2" aria-hidden="true"></i>
                        N° 119b, Rue Kokolo, Q. Ntomba, Bumbu, Kinshasa, RDC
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
    AOS.init({
        duration: 800,
        once: true
    });

    const modalElement = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const galleryModal = new bootstrap.Modal(modalElement);

    function openLightbox(src) {
        modalImage.src = src;
        galleryModal.show();
    }

    document.querySelectorAll('.gallery-container[data-image-src]').forEach((item) => {
        item.addEventListener('click', () => openLightbox(item.dataset.imageSrc));
        item.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openLightbox(item.dataset.imageSrc);
            }
        });
    });

    modalElement.addEventListener('hidden.bs.modal', () => {
        modalImage.src = '';
    });
    </script>
</body>

</html>