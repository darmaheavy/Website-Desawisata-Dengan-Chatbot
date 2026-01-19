<!-- Navbar Atas -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container d-flex align-items-center justify-content-between">
      <a class="navbar-brand d-flex align-items-center" href="#">
          <!-- Gambar logo -->
          <img src="{{ asset('images/desacemagi.png') }}" alt="Logo Desa Cemagi" width="40" height="40" class="me-2 rounded-circle">
          <!-- Nama Desa -->
          <span class="fw-bold">Desa Cemagi</span>
      </a>
      
      <!-- Form Pencarian -->
      <form class="d-flex ms-auto" role="search">
          <input class="form-control me-2" type="search" placeholder="Cari..." aria-label="Search">
          <button class="btn btn-danger" type="submit">Cari</button>
      </form>
  </div>
</nav>

<!-- Navbar Menu -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
      <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link" href="Home">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="ProfilDesa">Profil Desa</a></li>
          <!-- <li class="nav-item"><a class="nav-link" href="Berita">Berita</a></li>
          <!-- <li class="nav-item"><a class="nav-link" href="#">Pariwisata</a></li> -->
          <!-- <li class="nav-item"><a class="nav-link" href="#">Layanan</a></li> -->
          <!-- <li class="nav-item"><a class="nav-link" href="#">Potensi</a></li> -->
          <li class="nav-item"><a class="nav-link" href="Galeri">Galeri</a></li>
          <li class="nav-item"><a class="nav-link" href="Contact">Contact</a></li>
      </ul>
  </div>
</nav>
