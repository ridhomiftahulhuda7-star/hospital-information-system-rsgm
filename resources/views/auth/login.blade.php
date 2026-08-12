<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login UNMUL</title>

    @vite([
        'resources/css/app.scss',
        'resources/js/app.js'
    ])
</head>

<body class="bg-body-tertiary">

<main class="min-vh-100 d-flex align-items-center justify-content-center p-3">

    <div class="card border-0 shadow-lg" style="width:430px">

        <div class="card-body p-5">

            {{-- LOGO DAN JUDUL --}}
            <div class="text-center mb-4">

                <img
                    src="data:image/png;base64,{{ base64_encode(file_get_contents(resource_path('views/pages/assets/logo/unmul.png'))) }}"
                    alt="Logo Universitas Mulawarman"
                    class="mb-3"
                    style="
                        width: 90px;
                        height: 90px;
                        object-fit: contain;
                    "
                >

                <h1 class="h2 fw-bold mb-2">
                    UNMUL
                </h1>

                <p class="text-secondary mb-0">
                    Masuk sebagai Admin atau Staff
                </p>

            </div>

            {{-- ERROR LOGIN --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- FORM LOGIN --}}
            <form method="POST" action="{{ route('login') }}">

                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email
                    </label>

                    <input
                        id="email"
                        class="form-control form-control-lg"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        id="password"
                        class="form-control form-control-lg"
                        type="password"
                        name="password"
                        required
                    >
                </div>

                <div class="form-check mb-4">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="remember"
                        id="remember"
                    >

                    <label class="form-check-label" for="remember">
                        Ingat saya
                    </label>

                </div>

                <button
                    type="submit"
                    class="btn btn-success btn-lg w-100"
                >
                    Masuk
                </button>

            </form>

        </div>

    </div>

</main>

</body>
</html>