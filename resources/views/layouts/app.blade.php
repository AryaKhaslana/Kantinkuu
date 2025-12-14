<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantinku - Modern Food Court</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa; /* Abu-abu muda banget biar mata adem */
        }
        
        /* Navbar Putih & Melayang */
        .navbar {
            background-color: #9c1414 !important;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); /* Bayangan halus */
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        .navbar-brand {
            font-weight: 700;
            color: #ffffff !important; /* Biru Bootstrap */
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }

        .nav-link {
            font-weight: 500;
            color: #eaeaea !important;
            margin-right: 15px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: #0d6efd !important;
            transform: translateY(-2px); /* Efek naik dikit pas di-hover */
        }

        /* Tombol Logout */
        .btn-logout {
            border-radius: 50px; /* Bulet lonjong */
            padding-left: 20px;
            padding-right: 20px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background-color: #dc3545;
            color: white;
            border-color: #dc3545;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            🥡 Kantinku
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @auth
                    @if(Auth::user()->role == 'admin')
                    <li class="nav-item">
                        <a href="{{ route('menus.index') }}" class="nav-link">Atur Menu</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('categories.index') }}" class="nav-link">Atur Kategori</a>
                    </li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav ms-auto align-items-center"> 
                
        

                @auth
                    <li class="nav-item ms-2">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-warning">
                                Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item ms-2">
                        <a href="{{ route('login') }}" class="nav-link">Login</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a href="{{ route('register') }}" class="nav-link">Daftar</a>
                    </li>
                @endauth

            </ul>

        </div>
    </div>
</nav>

<div class="container py-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
</body>
</html>