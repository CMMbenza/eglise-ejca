<?php
// Détection du nom de la page actuelle pour activer le bon lien dans la navigation
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<style>
  :root { 
    --primary-color: #1a365d; 
    --accent-color: #d69e2e; 
  }
  .bg-primary-custom { 
    background-color: var(--primary-color) !important; 
  }
  .text-accent { 
    color: var(--accent-color) !important; 
  }
  
  /* Style spécifique au Logo */
  .navbar-logo {
    max-height: 45px;
    width: auto;
    object-fit: contain;
    transition: transform 0.3s ease;
  }
  .navbar-brand:hover .navbar-logo {
    transform: scale(1.05);
  }

  .navbar-dark .navbar-nav .nav-link {
    color: rgba(255, 255, 255, 0.85);
    font-weight: 500;
    padding: 0.5rem 1rem;
    transition: color 0.3s ease, transform 0.2s ease;
  }
  .navbar-dark .navbar-nav .nav-link:hover {
    color: var(--accent-color);
    transform: translateY(-1px);
  }
  .navbar-dark .navbar-nav .nav-link.active {
    color: var(--accent-color) !important;
    font-weight: 700;
    border-bottom: 2px solid var(--accent-color);
  }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary-custom sticky-top shadow-sm">
  <div class="container">
    <!-- Brand avec Logo Intégré -->
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold fs-4 animate__animated animate__fadeInLeft" href="index.php">
      <img src="assets/images/logo/WhatsApp Image 2026-09-17 at 17.43.10.jpeg" alt="Logo E.J.C.A." class="navbar-logo">
      <span>E.J.C.A.</span>
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto fs-6">
        <li class="nav-item">
          <a class="nav-link <?= ($currentPage == 'index.php') ? 'active' : ''; ?>" href="index.php">Accueil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($currentPage == 'a-propos.php') ? 'active' : ''; ?>" href="a-propos.php">À Propos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($currentPage == 'doctrine.php') ? 'active' : ''; ?>" href="doctrine.php">Foi & Liturgie</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($currentPage == 'blog.php') ? 'active' : ''; ?>" href="blog.php">Nos blogs</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($currentPage == 'gallery.php') ? 'active' : ''; ?>" href="gallery.php">Galérie</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($currentPage == 'predication.php') ? 'active' : ''; ?>" href="predication.php">Prédications</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($currentPage == 'programmes.php') ? 'active' : ''; ?>" href="programmes.php">Programmes</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($currentPage == 'contact.php') ? 'active' : ''; ?>" href="contact.php">Contact</a>
        </li>
      </ul>
    </div>
  </div>
</nav>