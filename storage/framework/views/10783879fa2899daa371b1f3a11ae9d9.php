<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">

        
        <a class="navbar-brand d-flex align-items-center gap-2"
           href="<?php echo e(route('home')); ?>">

            <img
                src="data:image/png;base64,<?php echo e(base64_encode(file_get_contents(resource_path('views/pages/assets/logo/unmul.png')))); ?>"
                alt="Logo Universitas Mulawarman"
                style="
                    width: 42px;
                    height: 42px;
                    object-fit: contain;
                "
            >

            <strong class="fs-4">
                RSGM
            </strong>

        </a>


        
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#rsgmNavbar"
                aria-controls="rsgmNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>


        <div class="collapse navbar-collapse"
             id="rsgmNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                
                <li class="nav-item">
                    <a class="nav-link"
                       href="<?php echo e(route('home')); ?>">
                        HOME
                    </a>
                </li>


                
                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       id="layananDropdown"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">

                        LAYANAN

                    </a>

                    <ul class="dropdown-menu"
                        aria-labelledby="layananDropdown">

                        <li>
                            <a class="dropdown-item"
                               href="<?php echo e(route('layanan.rawat-jalan')); ?>">
                                Rawat Jalan
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="<?php echo e(route('layanan.rawat-inap')); ?>">
                                Rawat Inap
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="<?php echo e(route('layanan.igd')); ?>">
                                IGD
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="<?php echo e(route('layanan.radiologi')); ?>">
                                Radiologi
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="<?php echo e(route('layanan.apotek')); ?>">
                                Apotek
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="<?php echo e(route('layanan.dental-lab')); ?>">
                                Dental Lab
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="<?php echo e(route('layanan.lab-patologi')); ?>">
                                Laboratorium Patologi
                            </a>
                        </li>

                    </ul>

                </li>


                
                <li class="nav-item">

                    <a class="nav-link"
                       href="<?php echo e(route('informasi.berita')); ?>">
                        INFORMASI
                    </a>

                </li>


                
                <li class="nav-item">

                    <a class="nav-link"
                       href="<?php echo e(route('gallery')); ?>">
                        GALLERY
                    </a>

                </li>


                
                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       id="tentangDropdown"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">

                        TENTANG KAMI

                    </a>

                    <ul class="dropdown-menu"
                        aria-labelledby="tentangDropdown">

                        <li>
                            <a class="dropdown-item"
                               href="<?php echo e(route('tentang-kami.profil')); ?>">
                                Profil
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="<?php echo e(route('tentang-kami.capaian')); ?>">
                                Capaian
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="<?php echo e(route('tentang-kami.indikator')); ?>">
                                Indikator
                            </a>
                        </li>

                    </ul>

                </li>


                
                <?php if(auth()->guard()->guest()): ?>

                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">

                        <a class="btn btn-outline-danger"
                           href="<?php echo e(route('login')); ?>">

                            <i class="bi bi-box-arrow-in-right me-1"></i>

                            Login Staff

                        </a>

                    </li>

                <?php else: ?>

                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">

                        <a class="btn btn-primary"
                           href="<?php echo e(route('dashboard')); ?>">

                            <i class="bi bi-speedometer2 me-1"></i>

                            Dashboard

                        </a>

                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>
</nav><?php /**PATH C:\xampp\htdocs\hospital_information_system\resources\views/pages/_shared/nav.blade.php ENDPATH**/ ?>