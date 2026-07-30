<!doctype html>
<html  lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BookList')</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    
    <style>
        html {
    overflow-y: scroll;
}
        body {
            background-color: #f4fcf6; 
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .navbar-custom {
            background-color: #85abff !important; 
            box-shadow: 0 4px 6px rgba(248, 152, 255, 0.2);
        }

        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: #ffffff !important;
            font-weight: 600;
        }

        .navbar-custom .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 6px;
        }

        
        .btn-primary {
            background-color: #6ec7ff; 
            border-color: #b4e5fd;
            color: #ffffff;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #7aa6d6; 
            border-color: #b4d5fd;
 
        }

        .content-box {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            margin-top: 20px;
        }

        .table thead th {
            background-color: #e8f5e9; 
            color: #333;
        }
    </style>
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-custom py-3">
    
    <div class="container d-flex flex-column flex-lg-row justify-content-center align-items-center gap-3 gap-lg-4 w-100">
        
        
        <a class="navbar-brand fs-4 fw-bold m-0" href="{{ route('posts.index') }}">BookList</a>

        
        <div class="navbar-nav flex-row gap-3" id="navbarNav">
            <a class="nav-link {{ request()->routeIs('posts.*') ? 'active' : '' }}" href="{{ route('posts.index') }}">Tasks</a>
            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
            <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
        </div>

    </div>
</nav>
    
    <main class="container content-box">
        @include('partials.alert') 
        
        @yield('content')
    </main>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>