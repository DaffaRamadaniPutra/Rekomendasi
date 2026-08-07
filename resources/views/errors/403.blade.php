<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>403 - Akses Ditolak</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container">

    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-md-6 text-center">

            <div class="card shadow">

                <div class="card-body p-5">

                    <h1 class="display-1 text-danger">
                        403
                    </h1>

                    <h3 class="mb-3">
                        Akses Ditolak
                    </h3>

                    <p class="text-muted">

                        Maaf, Anda tidak memiliki izin untuk
                        mengakses halaman ini.

                    </p>

                    <div class="mt-4">

                        <a href="{{ route('dashboard') }}"
                           class="btn btn-success">

                            Kembali ke Dashboard

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>