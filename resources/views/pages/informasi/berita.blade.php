<!-- Hero Section -->
<section class="hero-container position-relative">
  <img src="{{ $pageAsset('home/13.JPG') }}" class="hero-image img-fluid w-100 h-100" alt="Apotek RSGM Universitas Mulawarman" style="object-fit: cover;">
  <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100"></div>

  <div class="hero-content position-absolute top-50 start-50 translate-middle text-center w-100 px-3">
    <h1 class="hero-title text-white display-3 fw-bold">BERITA & ARTIKEL</h1>
    <p class="hero-subtitle text-white">Rumah Sakit Gigi dan Mulut Universitas Mulawarman</p>
    <div class="d-flex justify-content-center gap-3 mt-3">
      <a href="{{ url('/') }}" class="btn btn-outline-light rounded-pill px-4 py-2 shadow-lg fw-semibold hero-btn">
        <i class="bi bi-house-door me-2"></i> HOME
      </a>
    </div>
  </div>
</section>

<!-- News Section -->
<section id="berita-section" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Informasi dan Kegiatan Terbaru dari RSGM Universitas Mulawarman</h2>
    </div>
    
    <div class="row g-4">
      @if(isset($newsList) && $newsList->count())
@foreach($newsList as $news)
      <!-- News Card -->
      <div class="col-lg-4 col-md-6">
        <div class="card news-card h-100 border-0 shadow-sm">
          <img src="{{ asset('storage/' . $news->image) }}" class="card-img-top news-img" alt="{{ $news->title }}" style="height: 200px; object-fit: cover;">
          <div class="card-body">
            <h5 class="card-title fw-bold">{{ $news->title }}</h5>
            <hr class="my-2">
            <p class="card-text text-muted">{{ $news->summary }}</p>
          </div>
          <div class="card-footer bg-transparent border-top-0 pt-0">
            <div class="d-flex justify-content-between align-items-center">
              <small class="text-muted"><i class="bi bi-calendar me-1"></i> {{ \Carbon\Carbon::parse($news->published_at)->translatedFormat('d F Y') }}</small>
              <a href="#" class="read-more text-decoration-none" data-bs-toggle="modal" data-bs-target="#newsModal{{ $news->id }}">
                Baca Selengkapnya <i class="bi bi-arrow-right ms-2"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      
      <!-- News Modal -->
      <div class="modal fade" id="newsModal{{ $news->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header" style="background-color: #8B0000; color: #fff;">
              <h5 class="modal-title">{{ $news->title }}</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <img src="{{ asset('storage/' . $news->image) }}" class="img-fluid w-100 mb-4 rounded" alt="{{ $news->title }}">
              <p class="text-muted"><i class="bi bi-calendar me-1"></i> {{ \Carbon\Carbon::parse($news->published_at)->translatedFormat('d F Y') }}</p>
              <div class="content">
                {!! $news->content !!}
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
          </div>
        </div>
      </div>
      @endforeach
@else
<div class="row g-4">
@foreach([
 ['img'=>'berita&artikel/PERESMIAN RSGM.jpeg','title'=>'Peresmian RSGM Universitas Mulawarman'],
 ['img'=>'berita&artikel/KERJA SAMA.jpeg','title'=>'Kerja Sama RSGM Universitas Mulawarman'],
 ['img'=>'berita&artikel/KUNJUNGAN.jpg','title'=>'Kunjungan RSGM Universitas Mulawarman'],
] as $item)
<div class="col-lg-4 col-md-6"><div class="card news-card h-100 border-0 shadow-sm"><img src="{{ $pageAsset($item['img']) }}" class="card-img-top news-img" style="height:220px;object-fit:cover" alt="{{ $item['title'] }}"><div class="card-body"><h5 class="card-title fw-bold">{{ $item['title'] }}</h5><p class="card-text text-muted">Informasi dan kegiatan terbaru Rumah Sakit Gigi dan Mulut Universitas Mulawarman.</p></div></div></div>
@endforeach
</div>
@endif
    </div>
    
    <div class="text-center mt-5">
      <a href="#" class="btn btn-outline-primary px-4 py-2 rounded-pill">
        <i class="bi bi-arrow-clockwise me-2"></i> Lihat Berita Lainnya
      </a>
    </div>
  </div>
</section>

