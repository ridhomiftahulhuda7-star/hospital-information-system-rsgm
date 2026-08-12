<!-- Carousel -->
<div id="carouselExampleCaptions"
     class="carousel slide position-relative"
     data-bs-ride="carousel">

    <div class="carousel-indicators">
        <button type="button"
                data-bs-target="#carouselExampleCaptions"
                data-bs-slide-to="0"
                class="active"
                aria-current="true"
                aria-label="Slide 1"></button>

        <button type="button"
                data-bs-target="#carouselExampleCaptions"
                data-bs-slide-to="1"
                aria-label="Slide 2"></button>

        <button type="button"
                data-bs-target="#carouselExampleCaptions"
                data-bs-slide-to="2"
                aria-label="Slide 3"></button>
    </div>

    <div class="carousel-inner">

        <div class="carousel-item active">
            <img src="<?php echo e($pageAsset('home/14.JPG')); ?>"
                 class="d-block w-100 h-50"
                 style="filter: brightness(50%);"
                 alt="RSGM Universitas Mulawarman">
        </div>

        <div class="carousel-item">
            <img src="<?php echo e($pageAsset('home/12.JPG')); ?>"
                 class="d-block w-100 h-50"
                 style="filter: brightness(50%);"
                 alt="Pelayanan RSGM Universitas Mulawarman">
        </div>

        <div class="carousel-item">
            <img src="<?php echo e($pageAsset('home/15.JPG')); ?>"
                 class="d-block w-100 h-50"
                 style="filter: brightness(50%);"
                 alt="Fasilitas RSGM Universitas Mulawarman">
        </div>

    </div>

    <div class="carousel-caption d-none d-md-block position-absolute top-50 start-50 translate-middle text-white">
        <h1>Selamat datang di RSGM Universitas Mulawarman</h1>
        <p>Pelayanan kesehatan gigi dan mulut terbaik untuk Anda</p>
    </div>

    <button class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExampleCaptions"
            data-bs-slide="prev">
        <span class="carousel-control-prev-icon"
              aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>

    <button class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExampleCaptions"
            data-bs-slide="next">
        <span class="carousel-control-next-icon"
              aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>


<!-- Informasi RSGM -->
<div class="container my-5">

    <div class="row align-items-center">

        <div class="col-md-6">

            <p class="fw-bold fs-5">
                Rumah Sakit Gigi dan Mulut Universitas Mulawarman
                (RSGM UNMUL) sebagai salah satu rumah sakit khusus
                di Kota Samarinda...
            </p>

            <div class="d-flex align-items-start mb-4">

                <div class="icon-box me-3">
                    <i class="bi bi-house-fill section-icon"></i>
                </div>

                <div>
                    <h6 class="fw-bold"
                        style="color: #1a4d80;">
                        Tenaga Medis Berkompeten
                    </h6>

                    <p class="mb-0">
                        Kami memiliki tim medis dengan berbagai macam
                        bidang spesialistik...
                    </p>
                </div>

            </div>

            <div class="d-flex align-items-start mb-4">

                <div class="icon-box me-3">
                    <i class="bi bi-hospital-fill section-icon"></i>
                </div>

                <div>
                    <h6 class="fw-bold"
                        style="color: #1a4d80;">
                        Sarana Penunjang
                    </h6>

                    <p class="mb-0">
                        RSGM UNMUL dilengkapi dengan Radiologi Gigi,
                        Dental Laboratorium, dll.
                    </p>
                </div>

            </div>

            <a href="https://maps.app.goo.gl/a6kmHZ77NhaVWYGQ7"
               target="_blank"
               rel="noopener noreferrer"
               class="btn btn-outline-primary mt-3"
               style="color: #1a4d80;">

                <i class="bi bi-geo-alt-fill me-2"></i>
                View On Google Map
            </a>

        </div>

        <div class="col-md-6 text-center">

            <img src="<?php echo e($pageAsset('home/13.JPG')); ?>"
                 class="img-fluid rounded shadow"
                 style="filter: brightness(90%);"
                 alt="RSGM Universitas Mulawarman">

        </div>

    </div>

</div>


<!-- Jam Pelayanan dan Kontak -->
<div class="container-fluid bg-light">

    <div class="row g-0">

        <div class="col-lg-6 p-5 bg-gradient-blue text-white position-relative">

            <div class="position-absolute top-0 start-0 w-100 h-100 bg-maroon opacity-90"></div>

            <div class="position-relative">

                <h2 class="fw-bold mb-4 display-5 text-white">
                    Jam Pelayanan
                </h2>

                <div class="row g-4">

                    <div class="col-md-6">

                        <div class="card bg-dark-transparent h-100 border-0">

                            <div class="card-body">

                                <h5 class="card-title text-warning">
                                    UMUM/ASURANSI
                                </h5>

                                <div class="d-flex justify-content-between align-items-center mt-3">

                                    <span class="badge bg-primary rounded-pill">
                                        Senin-Sabtu
                                    </span>

                                    <span class="fw-bold">
                                        08.00-21.00
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="card bg-dark-transparent h-100 border-0">

                            <div class="card-body">

                                <h5 class="card-title text-warning">
                                    PELAYANAN BPJS
                                </h5>

                                <div class="d-flex justify-content-between align-items-center mt-3">

                                    <span class="badge bg-primary rounded-pill">
                                        Senin-Sabtu
                                    </span>

                                    <span class="fw-bold">
                                        08.00-21.00
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-12">

                        <div class="card bg-dark-transparent border-0">

                            <div class="card-body text-center py-4">

                                <h5 class="card-title text-warning">
                                    UNIT GAWAT DARURAT
                                </h5>

                                <h2 class="fw-bold mt-2"
                                    style="color: var(--color-primary);">
                                    24 JAM
                                </h2>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="mt-5 pt-4 border-top border-warning">

                    <div class="d-flex align-items-center">

                        <div class="bg-warning rounded-circle p-3 me-3">
                            <i class="bi bi-telephone-fill text-dark fs-4"></i>
                        </div>

                        <div>

                            <p class="mb-1 text-warning fw-bold">
                                BUTUH BANTUAN DARURAT?
                            </p>

                            <span class="fw-bold"
                                  style="color: #ffffff; font-size: 2rem;">
                                (+62) 811-442-9191
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Form Kontak -->
        <div class="text-hub col-lg-6 p-5 bg-white">

            <div class="text-center mb-5">

                <h2 class="fw-bold display-5"
                    style="color: var(--color-primary);">
                    Hubungi Kami
                </h2>

                <p class="text-muted">
                    Isi formulir berikut untuk pertanyaan atau informasi lebih lanjut
                </p>

            </div>

            <form class="needs-validation"
                  novalidate
                  onsubmit="return false;">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label for="name"
                               class="form-label">
                            Nama Lengkap *
                        </label>

                        <input type="text"
                               class="form-control border-2 border-bottom"
                               id="name"
                               required>

                    </div>

                    <div class="col-md-6">

                        <label for="email"
                               class="form-label">
                            Email *
                        </label>

                        <input type="email"
                               class="form-control border-2 border-bottom"
                               id="email"
                               required>

                    </div>

                    <div class="col-12">

                        <label for="phone"
                               class="form-label">
                            Nomor Telepon/WA *
                        </label>

                        <input type="tel"
                               class="form-control border-2 border-bottom"
                               id="phone"
                               required>

                    </div>

                    <div class="col-12">

                        <label for="message"
                               class="form-label">
                            Pesan *
                        </label>

                        <textarea class="form-control border-2 border-bottom"
                                  id="message"
                                  rows="3"
                                  required></textarea>

                    </div>

                    <div class="col-12 mt-4">

                        <button type="submit"
                                class="btn-submit-custom">

                            <span class="btn-submit-icon">
                                <i class="bi bi-send-fill"></i>
                            </span>

                            <span class="btn-submit-text">
                                Kirim Pesan
                            </span>

                            <span class="btn-submit-pulse"></span>

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- Visi & Misi -->
<div class="container my-5">

    <div class="row align-items-center">

        <div class="col-md-6 text-center mb-4 mb-md-0">

            <img src="<?php echo e($pageAsset('home/12.JPG')); ?>"
                 class="img-fluid rounded shadow"
                 style="filter: brightness(90%);"
                 alt="RSGM Universitas Mulawarman">

        </div>

        <div class="col-md-6">

            <h2 class="fw-bold display-5 text-center"
                style="color: var(--color-primary);">
                Visi Misi
            </h2>

            <div class="mb-4">

                <h3 class="fw-bold text-center"
                    style="color: var(--color-primary);">
                    Visi
                </h3>

                <p class="mb-0 text-center">
                    "Menjadi pusat rujukan pelayanan, pendidikan dan riset
                    yang berkualitas internasional dengan mengutamakan
                    kepentingan masyarakat"
                </p>

            </div>

            <div>

                <h3 class="fw-bold text-center"
                    style="color: var(--color-primary);">
                    Misi
                </h3>

                <p class="mb-2 text-center">
                    "Menyelenggarakan pelayanan kesehatan gigi dan mulut
                    secara paripurna, bermutu yang berorientasi pada
                    kepuasan masyarakat"
                </p>

                <p class="mb-2 text-center">
                    "Menyelenggarakan pendidikan di bidang kesehatan
                    gigi dan mulut dengan profesional"
                </p>

                <p class="mb-2 text-center">
                    "Menyelenggarakan penelitian dalam rangka mendukung
                    jejaring pendidikan di bidang kesehatan gigi dan mulut"
                </p>

                <p class="mb-0 text-center">
                    "Menyelenggarakan kegiatan yang berorientasi pada
                    pengabdian masyarakat yang terjangkau dan berkeadilan"
                </p>

            </div>

        </div>

    </div>

</div>


<!-- Lokasi -->
<div class="container my-5">

    <h2 class="text-center fw-bold mb-4"
        style="color: #1a4d80;">
        Cara Menemukan Kami
    </h2>

    <div class="text-white p-4 rounded shadow mb-3"
         style="background-color: #1a4d80;">

        <div class="row text-center">

            <div class="col-md-4 mb-3 mb-md-0">

                <i class="bi bi-geo-alt-fill fs-3 mb-2 d-block"></i>

                <strong>Address</strong>

                <p class="mb-0">
                    Jl. Tanah Grogot, Gn. Kelua,
                    Kec. Samarinda Ulu,
                    Kota Samarinda,
                    Kalimantan Timur 75242
                </p>

            </div>

            <div class="col-md-4 mb-3 mb-md-0">

                <i class="bi bi-telephone-fill fs-3 mb-2 d-block"></i>

                <strong>Phone</strong>

                <p class="mb-0">
                    (0411) 3616336
                    <br>
                    (0811) 4429191
                </p>

            </div>

            <div class="col-md-4">

                <i class="bi bi-envelope-fill fs-3 mb-2 d-block"></i>

                <strong>Email</strong>

                <p class="mb-0">
                    fakultas@fk.unmul.ac.id
                </p>

            </div>

        </div>

    </div>

    <div class="ratio ratio-16x9 shadow rounded overflow-hidden">

        <iframe
            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d997.4215649663631!2d117.1554443!3d-0.4661747!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2df678b49085ad3d%3A0xf5075aa28ebe44de!2sRumah%20Sakit%20Gigi%20dan%20Mulut%20Universitas%20Mulawarman!5e0!3m2!1sid!2sid!4v1747108316169!5m2!1sid!2sid"
            height="450"
            style="border: 0;"
            allowfullscreen
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>

    </div>

</div><?php /**PATH C:\xampp\htdocs\hospital_information_system\resources\views/pages/_shared/home-content.blade.php ENDPATH**/ ?>