<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <h2 class="text-center fw-bold">BIODATAKU</h2>
    <nav class="navbar navbar-expand-lg bg-dark" data-bs-theme='dark'>
        <div class="container-fluid">
            <a class="navbar-brand" href="#">BioKu</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link active" aria-current="page" href="#">Beranda</a>
                    <a class="nav-link" href="#">Profil</a>
                    <a class="nav-link" href="#">Hobi</a>
                </div>
            </div>
        </div>
    </nav>
    <div class="container m-5 mt-3">
        <h6>Latihan membuat function pada controller Laravel 11</h6>
        <a class="btn btn-success" href="lihat">Lihat</a>
        <a class="btn btn-primary" href="tambah">Tambah</a>
        <a class="btn btn-warning" href="edit">Edit</a>
        <a class="btn btn-danger" href="delete">Delete</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
