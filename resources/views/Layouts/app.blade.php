<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | MyPortfolio</title>

    <!-- Bootstrap & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary: #007bff;
            --secondary: #f8f9fa;
            --dark-bg: #121212;
            --dark-text: #f1f1f1;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--secondary);
            color: #333;
            transition: all 0.4s ease-in-out;
        }

        header {
            background: linear-gradient(90deg, #007bff, #0056b3);
            color: white;
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            transition: 0.4s;
        }

        header h2 {
            font-weight: 700;
        }

        nav a {
            color: white;
            margin-right: 20px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        nav a:hover {
            color: #ffeb3b;
        }

        footer {
            background: #1a1a1a;
            color: #fff;
            text-align: center;
            padding: 25px;
            margin-top: 80px;
        }

        .hero {
            background: url('https://images.unsplash.com/photo-1522199710521-72d69614c702') center/cover no-repeat;
            color: white;
            padding: 160px 0;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
            position: relative;
        }

        .hero::after {
            content: "";
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
            transition: 0.3s;
        }

        /* Dark Mode */
        body.dark-mode {
            background-color: var(--dark-bg);
            color: var(--dark-text);
        }

        body.dark-mode header {
            background: linear-gradient(90deg, #222, #444);
        }

        body.dark-mode footer {
            background: #000;
        }

        .dark-toggle {
            cursor: pointer;
            font-size: 1.4rem;
            color: white;
        }
    </style>
</head>
<body>

<header>
    <div class="container d-flex justify-content-between align-items-center">
        <h2>MyPortfolio</h2>
        <nav>
    <a href="{{ url('/') }}">Home</a>
    <a href="{{ url('/service') }}">Service</a>
    <a href="{{ url('/about') }}">About</a>
    <a href="{{ url('/contact') }}">Contact</a>
     </nav>

    </div>
</header>

<main class="container my-5">
    @yield('content')
</main>

<footer>
    <p>© {{ date('Y') }} MyPortfolio — All rights reserved.</p>
</footer>

<!-- JS Libraries -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    // Inisialisasi AOS
    AOS.init({ duration: 1000, once: true });

    // Toggle Dark Mode
    const toggle = document.getElementById('darkModeToggle');
    toggle.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        toggle.classList.toggle('bi-brightness-high');
        toggle.classList.toggle('bi-moon-stars');
    });
</script>

</body>
</html>
