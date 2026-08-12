<!-- Hero Section -->
<section class="hero-container position-relative">
  <img src="{{ $pageAsset('home/13.JPG') }}" class="hero-image img-fluid w-100 h-100" alt="Apotek RSGM Universitas Mulawarman" style="object-fit: cover;">
  <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100"></div>

  <div class="hero-content position-absolute top-50 start-50 translate-middle text-center w-100 px-3">
    <h1 class="hero-title text-white display-3 fw-bold">GALLERY</h1>
    <p class="hero-subtitle text-white">Rumah Sakit Gigi dan Mulut Universitas Mulawarman</p>
    <div class="d-flex justify-content-center gap-3 mt-3">
      <a href="{{ url('/') }}" class="btn btn-outline-light rounded-pill px-4 py-2 shadow-lg fw-semibold hero-btn">
        <i class="bi bi-house-door me-2"></i> HOME
      </a>
    </div>
  </div>
</section>

<div class="container mt-5">
  <h3 class="mb-4"style="text-align: center">Pembukaan</h3>

  <div class="snap-carousel-wrapper d-flex align-items-center justify-content-center">
  <button class="carousel-arrow left" onclick="scrollCarousel('carousel1', -1)">
    <i class="bi bi-chevron-left"></i>
  </button>

    <div id="carousel1" class="snap-carousel">
      <div class="snap-item">
        <img src="{{ $pageAsset('galery/pembukaan1.JPG') }}" alt="Foto 1">
      </div>
      <div class="snap-item">
        <img src="{{ $pageAsset('galery/pembukaan2.JPG') }}" alt="Foto 2">
      </div>
      <div class="snap-item">
        <img src="{{ $pageAsset('galery/pembukaan3.JPG') }}" alt="Foto 3">
      </div>
      <div class="snap-item">
        <img src="{{ $pageAsset('galery/pembukaan4.JPG') }}" alt="Foto 4">
      </div>
      <div class="snap-item">
        <img src="{{ $pageAsset('galery/pembukaan5.JPG') }}" alt="Foto 5">
      </div>
      <div class="snap-item">
        <img src="{{ $pageAsset('galery/pembukaan6.JPG') }}" alt="Foto 6">
      </div>
    </div>

    <button class="carousel-arrow right" onclick="scrollCarousel('carousel1', 1)">
    <i class="bi bi-chevron-right"></i>
  </button>
</div>
</div>

<hr class="my-5" style="border-top: 3px solid #ccc;">

<div class="container">
  <h3 class="mb-4"style="text-align: center">Kegiatan Rapat</h3>

  <div class="snap-carousel-wrapper d-flex align-items-center justify-content-center">
  <button class="carousel-arrow left" onclick="scrollCarousel('carousel2', -1)">
    <i class="bi bi-chevron-left"></i>
  </button>

    <div id="carousel2" class="snap-carousel">
      <div class="snap-item">
        <img src="{{ $pageAsset('galery/pembukaan1.JPG') }}" alt="Foto 1">
      </div>
      <div class="snap-item">
        <img src="{{ $pageAsset('galery/pembukaan2.JPG') }}" alt="Foto 2">
      </div>
      <div class="snap-item">
        <img src="{{ $pageAsset('galery/pembukaan3.JPG') }}" alt="Foto 3">
      </div>
      <div class="snap-item">
        <img src="{{ $pageAsset('galery/pembukaan4.JPG') }}" alt="Foto 4">
      </div>
      <div class="snap-item">
        <img src="{{ $pageAsset('galery/pembukaan5.JPG') }}" alt="Foto 5">
      </div>
      <div class="snap-item">
        <img src="{{ $pageAsset('galery/pembukaan6.JPG') }}" alt="Foto 6">
      </div>
    </div>

    <button class="carousel-arrow right" onclick="scrollCarousel('carousel2', 1)">
    <i class="bi bi-chevron-right"></i>
  </button>
  </div>
</div>

