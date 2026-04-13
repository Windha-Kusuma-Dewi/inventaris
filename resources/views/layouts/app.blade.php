<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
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

    <style>
        #sidebar {
            min-width: 250px;
            max-width: 250px;
            min-height: 100vh;
            background-color: navy;
            color: white;
        }

        .sidebar-header {
            padding: 20px;
            font-size: 20px;
            font-weight: bold;
        }

        #sidebar ul li a {
            padding: 15px 20px;
            display: block;
            color: white;
            text-decoration: none;
        }

        #sidebar ul li a i {
            margin-right: 15px;
            font-size: 18px;
        }

        .top-header {
            background-color: #68a1da;
            padding: 10px 20px;
            height: 250px;
            padding: 20px;
            color: white;
        }

        .main-content {
            padding: 0 30px;
            margin-top: -60px
        }

        .info-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        {{-- SIDEBAR --}}
        <nav id="sidebar">
            <div class="sidebar-header">Menu</div>

            {{-- Admin --}}
            @if (auth()->user()->role == 'admin')
                <ul class="list-unstyled">
                    <li>
                        <a href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-grid"></i>
                            Dashboard
                        </a>
                    </li>
                </ul>

                <ul class="list-unstyled">
                    <li>
                        <a href="{{ route('admin.categories') }}">
                            Categories
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.items') }}">
                            Items
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users_admin') }}">
                            Admin
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users_staff') }}">
                            Staff
                        </a>
                    </li>
            @endif

                {{-- Staff menu --}}
                @if (auth()->user()->role == 'staff')
                    <ul class="list-unstyled">
                        <li>
                            <a href="{{ route('staff.dashboard') }}">
                                <i class="bi bi-grid"></i>
                                Dashboard
                            </a>
                        </li>
                    </ul>
                    <ul class="list-unstyled">
                        <li>
                            <a href="{{ route('staff.items') }}">
                                Items
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('staff.lendings.index') }}">
                                Lending
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('staff.edit', Auth::user()->id) }}">
                                Edit
                            </a>
                        </li>
                    </ul>
                @endif
            </ul>
        </nav>

        {{-- CONTENT --}}
        <div class="flex-grow-1">
            {{-- NAVBAR --}}
            <header class="top-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <img src="{{ asset('assets/img/logo.png') }}" width="40px" class="me-2">
                        <h4 class="mb-0 fw-bold">SMK Wikrama Bogor</h4>
                    </div>
                </div>
            </header>

            {{-- MAIN --}}
            <div class="main-content">
                @yield('content')
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>