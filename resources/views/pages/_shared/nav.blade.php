<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">

        {{-- LOGO + RSGM --}}
        <a class="navbar-brand d-flex align-items-center gap-2"
           href="{{ route('home') }}">

            <img
                src="data:image/png;base64,{{ base64_encode(file_get_contents(resource_path('views/pages/assets/logo/unmul.png'))) }}"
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


        {{-- TOGGLE MOBILE --}}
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

                {{-- HOME --}}
                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('home') }}">
                        HOME
                    </a>
                </li>


                {{-- LAYANAN --}}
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
                               href="{{ route('layanan.rawat-jalan') }}">
                                Rawat Jalan
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('layanan.rawat-inap') }}">
                                Rawat Inap
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('layanan.igd') }}">
                                IGD
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('layanan.radiologi') }}">
                                Radiologi
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('layanan.apotek') }}">
                                Apotek
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('layanan.dental-lab') }}">
                                Dental Lab
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('layanan.lab-patologi') }}">
                                Laboratorium Patologi
                            </a>
                        </li>

                    </ul>

                </li>


                {{-- INFORMASI --}}
                <li class="nav-item">

                    <a class="nav-link"
                       href="{{ route('informasi.berita') }}">
                        INFORMASI
                    </a>

                </li>


                {{-- GALLERY --}}
                <li class="nav-item">

                    <a class="nav-link"
                       href="{{ route('gallery') }}">
                        GALLERY
                    </a>

                </li>


                {{-- TENTANG KAMI --}}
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
                               href="{{ route('tentang-kami.profil') }}">
                                Profil
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('tentang-kami.capaian') }}">
                                Capaian
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('tentang-kami.indikator') }}">
                                Indikator
                            </a>
                        </li>

                    </ul>

                </li>


                {{-- LOGIN / DASHBOARD --}}
                @guest

                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">

                        <a class="btn btn-outline-danger"
                           href="{{ route('login') }}">

                            <i class="bi bi-box-arrow-in-right me-1"></i>

                            Login Staff

                        </a>

                    </li>

                @else

                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">

                        <a class="btn btn-primary"
                           href="{{ route('dashboard') }}">

                            <i class="bi bi-speedometer2 me-1"></i>

                            Dashboard

                        </a>

                    </li>

                @endguest

            </ul>

        </div>

    </div>
</nav>