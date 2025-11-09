<nav class="fixed top-0 w-full bg-white shadow z-50">
    <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-blue-600">MyPortfolio</h1>

        <!-- Tombol hamburger (muncul di HP) -->
        <button id="menu-btn" class="md:hidden text-gray-700 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- Menu utama -->
        <ul id="menu" class="hidden md:flex space-x-6 text-sm font-medium">
            <li><a href="#home" class="hover:text-blue-600">Home</a></li>
            <li><a href="#about" class="hover:text-blue-600">About</a></li>
            <li><a href="#skills" class="hover:text-blue-600">Skills</a></li>
            <li><a href="#projects" class="hover:text-blue-600">Projects</a></li>
            <li><a href="#contact" class="hover:text-blue-600">Contact</a></li>
        </ul>
    </div>

    <!-- Menu dropdown untuk layar kecil -->
    <ul id="mobile-menu" class="md:hidden hidden flex-col space-y-2 px-4 pb-3 bg-white shadow">
        <li><a href="#home" class="block hover:text-blue-600">Home</a></li>
        <li><a href="#about" class="block hover:text-blue-600">About</a></li>
        <li><a href="#skills" class="block hover:text-blue-600">Skills</a></li>
        <li><a href="#projects" class="block hover:text-blue-600">Projects</a></li>
        <li><a href="#contact" class="block hover:text-blue-600">Contact</a></li>
    </ul>

    <script>
        // Toggle menu di layar kecil
        document.getElementById('menu-btn').addEventListener('click', function () {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
    <style>
/* Scroll halus untuk semua anchor link */
html {
    scroll-behavior: smooth;
}

/* Animasi turun lembut */
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Class sementara untuk trigger animasi */
.slide-down {
    animation: slideDown 0.6s ease forwards;
}
</style>
</nav>
