<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>E-Ticket System</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <a href="/dashboard" class="nav-brand">E-Ticket.</a>
            <div class="nav-links">
                @auth
                    <!-- If user is logged in -->
                    <span class="nav-link" style="color: var(--dark); font-weight: 600;">Hai, {{ Auth::user()->name }}</span>
                    
                    <!-- Need to check if user is admin or regular user to show relevant links -->
                    <!-- The project doesn't have explicit role column checked, but routes separate user/admin -->
                    <!-- I'll just show 'Riwayat' or 'Create Schedule' based on URL or generic -->
                    <a href="/dashboard" class="nav-link">Dashboard</a>
                    <a href="/history" class="nav-link">Riwayat</a>
                    <a href="/logout" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Logout</a>
                @else
                    <a href="/" class="nav-link">Login</a>
                    <a href="/register" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container-main">
        @yield('content')
    </main>

</body>
</html>
