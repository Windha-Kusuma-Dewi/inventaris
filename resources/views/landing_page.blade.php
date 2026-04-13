<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris | SMK Wikrama Bogor</title>
    {{-- link cdn bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- link cdn bootstrap icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    {{-- link google fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center py-3">
            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo SMK Wikrama Bogor" class="img-fluid" style="max-width: 80px;">
            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        </div>
        <div class="text-center">
            <h1 class="fw-bold">Inventaris SMK Wikrama Bogor</h1>
            <img src="{{ asset('assets/img/landing-page.png') }}" alt="Inventaris SMK Wikrama Bogor" class="img-fluid" style="max-width: 500px;">
        </div>
    </div>
</body>

</html>