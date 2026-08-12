<section class="hero-container position-relative">
  <img src="{{ $pageAsset('home/13.JPG') }}" class="hero-image img-fluid w-100 h-100" alt="Apotek RSGM Universitas Mulawarman" style="object-fit: cover;">
  <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100"></div>

  <div class="hero-content position-absolute top-50 start-50 translate-middle text-center w-100 px-3">
    <h1 class="hero-title text-white display-3 fw-bold">INDIKATOR MUTU</h1>
    <p class="hero-subtitle text-white">Rumah Sakit Gigi dan Mulut Universitas Mulawarman</p>
    <div class="d-flex justify-content-center gap-3 mt-3">
      <a href="{{ url('/') }}" class="btn btn-outline-light rounded-pill px-4 py-2 shadow-lg fw-semibold hero-btn">
        <i class="bi bi-house-door me-2"></i> HOME
      </a>
    </div>
  </div>
</section>

<div class="container content">
  <div class="row">
    <!-- Main Content -->
    <div class="col-md-8">

      <h1 class="section-title">Indikator Mutu</h1>

      <p class="section-title">Berikut kami sampaikan hasil <strong>Benchmarking</strong> pengukuran indikator mutu di Rumah Sakit Gigi dan Mulut Universitas Mulawarman</p>
      <div class="highlight-bar mb-3"></div>

      <h5 class="section-title"><strong>1. Kedatangan Pasien</strong></h5>
      <img src="{{ $pageAsset('kedatangan.jpg') }}" alt="Kedatangan Pasien" class="img-fluid chart-image mb-4">

      <h5 class="section-title"><strong>2. Penjamin</strong></h5>
      <img src="{{ $pageAsset('penjamin.jpg') }}" alt="Penjamin" class="img-fluid chart-image mb-4">

      <h5 class="section-title"><strong>3. Penyakit Terbesar(Januari)</strong></h5>
      <img src="{{ $pageAsset('penyakit1.jpg') }}" alt="Penyakit Terbesar(Januari)" class="img-fluid chart-image mb-4">

      <h5 class="section-title"><strong>4. Penyakit Terbesar(Febuari)</strong></h5>
      <img src="{{ $pageAsset('penyakit2.jpg') }}" alt="Penyakit Terbesar(Febuari)" class="img-fluid chart-image mb-4">

      <h5 class="section-title"><strong>5. Penyakit Terbesar(Maret)</strong></h5>
      <img src="{{ $pageAsset('penyakit3.jpg') }}" alt="Penyakit Terbesar(Maret)" class="img-fluid chart-image mb-4">

      <h5 class="section-title"><strong>6. Penyakit Terbesar(Januari-Maret)</strong></h5>
      <img src="{{ $pageAsset('penyakit123.jpg') }}" alt="Penyakit Terbesar(Januari-Maret)" class="img-fluid chart-image mb-4">
    </div>
  </div>
</div>

