<?php
    $pageAsset = static function (string $relativePath): string {
        $path = resource_path(
            'views/pages/assets/' . ltrim($relativePath, '/')
        );

        if (! is_file($path)) {
            $placeholder = '
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="1200"
                     height="700">
                    <rect width="100%"
                          height="100%"
                          fill="#e9ecef"/>
                    <text x="50%"
                          y="50%"
                          dominant-baseline="middle"
                          text-anchor="middle"
                          fill="#6c757d"
                          font-family="Arial"
                          font-size="34">
                        RSGM Universitas Mulawarman
                    </text>
                </svg>
            ';

            return 'data:image/svg+xml;charset=UTF-8,' .
                rawurlencode($placeholder);
        }

        $ext = strtolower(
            pathinfo($path, PATHINFO_EXTENSION)
        );

        $mime = match ($ext) {
            'png' => 'image/png',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };

        return 'data:' . $mime . ';base64,' .
            base64_encode(
                (string) file_get_contents($path)
            );
    };

    /*
    |--------------------------------------------------------------------------
    | Tentukan halaman berdasarkan URL
    |--------------------------------------------------------------------------
    */

    $selectedView = match (request()->path()) {

        'layanan/rawat-jalan' =>
            'pages.layanan.rawatjalan',

        'layanan/rawat-inap' =>
            'pages.layanan.rawatinap',

        'layanan/igd' =>
            'pages.layanan.igd',

        'layanan/radiologi' =>
            'pages.layanan.radiologi',

        'layanan/apotek' =>
            'pages.layanan.apotek',

        'layanan/dental-lab' =>
            'pages.layanan.dentallab',

        'layanan/laboratorium-patologi' =>
            'pages.layanan.labpatologi',

        'informasi/berita' =>
            'pages.informasi.berita',

        'gallery' =>
            'pages.galery.galery',

        'tentang-kami/profil' =>
            'pages.tentangkami.profil',

        'tentang-kami/capaian' =>
            'pages.tentangkami.capaian',

        'tentang-kami/indikator' =>
            'pages.tentangkami.indikator',

        default =>
            'pages._shared.home-content',
    };
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="<?php echo e(csrf_token()); ?>">

    <title>
        RSGM Universitas Mulawarman
    </title>

    
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    
    <style>
        <?php echo file_get_contents(
            resource_path('views/pages/_shared/rsgm.css')
        ); ?>

    </style>

    <style>
        body {
            margin: 0;
            background: #ffffff;
        }

        .custom-navbar {
            z-index: 1030;
        }

        .nav-btn-group .btn {
            white-space: nowrap;
        }

        @media (max-width: 991.98px) {
            .nav-btn-group {
                padding: 1rem 0;
                flex-wrap: wrap;
            }
        }
    </style>

</head>

<body>

    
    <?php echo $__env->make('pages._shared.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    
    <main>
        <?php echo $__env->make($selectedView, array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </main>


    
    <?php echo $__env->make('pages._shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html><?php /**PATH C:\xampp\htdocs\hospital_information_system\resources\views/pages/homepage/home.blade.php ENDPATH**/ ?>