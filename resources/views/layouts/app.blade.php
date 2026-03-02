<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel.ID — Premium Journey</title>

    @vite('resources/css/app.css')

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #0f172a;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* NAVBAR DEFAULT (TRANSPARENT) */
        #navbarWrapper {
            transition: all .4s ease;
        }

        /* NAVBAR SAAT SCROLL */
        .navbar-scrolled {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* SCROLL PROGRESS */
        #scrollProgress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(to right, #3b82f6, #06b6d4);
            width: 0%;
            z-index: 9999;
        }

        /* BACK TO TOP */
        #backToTop {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #2563eb;
            padding: 12px 14px;
            border-radius: 50%;
            display: none;
            cursor: pointer;
            transition: all .3s ease;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .3);
        }

        #backToTop:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body class="text-gray-200">

    {{-- Scroll Progress --}}
    <div id="scrollProgress"></div>

    {{-- NAVBAR --}}
    <div id="navbarWrapper" class="fixed w-full top-0 z-50">
        @include('components.navbar')
    </div>

    {{-- CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-slate-950 text-white pt-24 pb-12 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-6 text-center text-gray-400 text-sm">
            © 2026 Travel.ID — Premium Experience
        </div>
    </footer>

    {{-- BACK TO TOP --}}
    <div id="backToTop" onclick="window.scrollTo({top:0, behavior:'smooth'})">
        ↑
    </div>

    <script>
        const navbar = document.getElementById('navbarWrapper');
        const backToTop = document.getElementById('backToTop');
        const scrollProgress = document.getElementById('scrollProgress');

        window.addEventListener('scroll', function () {

            // Navbar effect
            if (window.scrollY > 80) {
                navbar.classList.add('navbar-scrolled');
                backToTop.style.display = "block";
            } else {
                navbar.classList.remove('navbar-scrolled');
                backToTop.style.display = "none";
            }

            // Scroll progress
            const scrollTop = document.documentElement.scrollTop;
            const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            scrollProgress.style.width = ((scrollTop / scrollHeight) * 100) + "%";
        });
    </script>

</body>
</html>
