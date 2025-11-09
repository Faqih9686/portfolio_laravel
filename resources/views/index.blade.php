@extends('layout')

@section('content')

{{-- Home Section --}}
<section id="home" class="flex flex-col items-center justify-center text-center py-24 bg-gradient-to-b from-blue-50 to-white">
    <span class="text-blue-600" id="typed-text"></span>

    <img src="{{ asset('image/foto.jpeg') }}" alt="Foto Profil" class="w-32 h-32 rounded-full shadow-lg mb-4">
    <h2 class="text-3xl font-bold text-gray-800">Muhammad Faqih</h2>
    <p class="text-gray-600 mt-2">Web Developer | Laravel & TailwindCSS Enthusiast</p>
    <a href="#contact" class="mt-4 inline-block bg-blue-600 text-white px-6 py-2 rounded-lg shadow hover:bg-blue-700">Hubungi Saya</a>
</section>

{{-- About Section --}}
<section id="about" class="max-w-4xl mx-auto py-16 px-6 text-center">
    <h2 class="text-2xl font-bold mb-4 text-blue-600">Tentang Saya</h2>
    <p class="text-gray-700 leading-relaxed">
    Saya adalah seorang Mahasiswa D3 Teknik Komputer Universitas Harkat Negeri yang berfokus kepada bidang software terutama pada pengembangan atau pembuatan aplikasi berbasis Laravel dan berfokus pada Backend Developer.
     Saya memiliki minat di bidang teknologi, pengembangan sistem berbasis data, dan analisis data
    </p>
    <br><br>

    <div>
        <h4 class="text-blue-600 font-semibold">2025 – Sekarang</h4>
        <p>Mahasiswa Teknik Komputer | Fokus pada Web Development & IoT</p>
    </div>
    <div>
        <h4 class="text-blue-600 font-semibold">2023</h4>
        <p>Mahasiswa Teknik Komputer | Fokus pada bidang Software Enginner</p>
    </div>


</section>

{{-- Skills Section --}}
<section id="skills" class="bg-blue-50 py-16">
    <div class="max-w-5xl mx-auto px-6 text-center">
        <h2 class="text-2xl font-bold mb-8 text-blue-600">Keahlian</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl shadow p-4 hover:shadow-md">
                <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg" class="w-10 mx-auto mb-2">
                <p>HTML</p>
            </div>
            <div class="bg-white rounded-xl shadow p-4 hover:shadow-md">
                <img src="{{ asset('image/nde.png') }}" class="w-10 mx-auto mb-2">
                <p>Node JS</p>
            </div>
            <div class="bg-white rounded-xl shadow p-4 hover:shadow-md">
                <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" class="w-10 mx-auto mb-2">
                <p>PHP</p>
            </div>
            <div class="bg-white rounded-xl shadow p-4 hover:shadow-md">
                <img src="{{ asset('image/laravel.png') }}" class="w-10 mx-auto mb-2">
                <p>Laravel</p>
            </div>
        </div>
    </div>
</section>

{{-- Projects Section --}}
<section id="projects" class="max-w-6xl mx-auto py-16 px-6">
    <h2 class="text-2xl font-bold text-center mb-8 text-blue-600">Proyek Saya</h2>
    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white shadow-lg rounded-xl p-4 hover:-translate-y-2 transition">
            <img src="{{ asset('image/udara.jpeg') }}" alt="Project" class="rounded-lg mb-3">
            <h3 class="font-semibold text-lg">Monitoring Kualitas Udara</h3>
            <p class="text-sm text-gray-600">Web app real-time berbasis Laravel dan IoT sensor debu.</p>
            <a href="#" class="text-blue-600 text-sm mt-2 inline-block">View More →</a>
        </div>
        <div class="bg-white shadow-lg rounded-xl p-4 hover:-translate-y-2 transition">
            <img src="{{ asset('image/titikvisual.jpeg') }}" alt="Project" class="rounded-lg mb-3">
            <h3 class="font-semibold text-lg">Titik Visual</h3>
            <p class="text-sm text-gray-600">Web app untuk pemesanan berbagai jasa seperti Program website, UI/UX desain, Digital Marketing,Dll</p>
            <a href="#" class="text-blue-600 text-sm mt-2 inline-block">View More →</a>
        </div>
        <div class="bg-white shadow-lg rounded-xl p-4 hover:-translate-y-2 transition">
            <img src="{{ asset('image/sekolah.jpeg') }}" alt="Project" class="rounded-lg mb-3">
            <h3 class="font-semibold text-lg">Website Sekolah</h3>
            <p class="text-sm text-gray-600">Website sekolah yang menampilkan profil, berita, kegiatan, serta informasi akademik.
                 Dibangun dengan tampilan modern dan responsif untuk memudahkan siswa, guru, dan orang tua dalam mengakses informasi pendidikan. </p>
            <a href="#" class="text-blue-600 text-sm mt-2 inline-block">View More →</a>
        </div>
        <div class="bg-white shadow-lg rounded-xl p-4 hover:-translate-y-2 transition">
            <img src="{{ asset('image/gofoott.jpeg') }}" alt="Project" class="rounded-lg mb-3">
            <h3 class="font-semibold text-lg">Backend Gofoot</h3>
            <p class="text-sm text-gray-600">Sistem backend berbasis Laravel untuk platform pemesanan makanan, tiket pesawat, dan layanan guide. Dilengkapi fitur manajemen layanan, transaksi, pembayaran, serta dashboard admin dan mitra yang interaktif.</p>
            <a href="#" class="text-blue-600 text-sm mt-2 inline-block">View More →</a>
        </div>
        <div class="bg-white shadow-lg rounded-xl p-4 hover:-translate-y-2 transition">
            <img src="{{ asset('image/gudang.jpeg') }}" alt="Project" class="rounded-lg mb-3">
            <h3 class="font-semibold text-lg">Website Gudang</h3>
            <p class="text-sm text-gray-600">Aplikasi web untuk pengelolaan stok barang dan logistik gudang. Menyediakan fitur pencatatan barang masuk/keluar, monitoring stok minimum, dan laporan inventori secara otomatis.</p>
            <a href="#" class="text-blue-600 text-sm mt-2 inline-block">View More →</a>
        </div>
        <div class="bg-white shadow-lg rounded-xl p-4 hover:-translate-y-2 transition">
            <img src="{{ asset('image/backendgudang.jpeg') }}" alt="Project" class="rounded-lg mb-3">
            <h3 class="font-semibold text-lg">Backend Gudang Toko</h3>
            <p class="text-sm text-gray-600">Sistem backend yang mengatur distribusi dan stok barang antara gudang pusat dan toko. Mencakup fitur manajemen produk, pengiriman, dan laporan stok real time untuk efisiensi operasional.</p>
            <a href="#" class="text-blue-600 text-sm mt-2 inline-block">View More →</a>
        </div>
    </div>
</section>

{{-- Contact Section --}}
<section id="contact" class="bg-blue-50 py-16">
    <div class="max-w-md mx-auto text-center">
        <h2 class="text-2xl font-bold mb-6 text-blue-600">Hubungi Saya</h2>
        <form class="space-y-4">
            <input type="text" placeholder="Nama" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <input type="email" placeholder="Email" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <textarea placeholder="Pesan Anda..." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>
            <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 shadow">Kirim Pesan</button>
        </form>
        <div class="flex justify-center space-x-4 mt-6">
            <a href="#" class="text-blue-600 hover:text-blue-800"><i class="bi bi-github text-xl"></i></a>
            <a href="#" class="text-blue-600 hover:text-blue-800"><i class="bi bi-linkedin text-xl"></i></a>
            <a href="#" class="text-blue-600 hover:text-blue-800"><i class="bi bi-envelope-fill text-xl"></i></a>
        </div>
        <div class="flex space-x-9">
            <!-- LinkedIn -->
            <a href="https://www.linkedin.com/in/muhammad-faqih-685307353?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank"
                class="text-gray-600 hover:text-blue-700 transition-transform transform hover:-translate-y-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 
                2.761 2.239 5 5 5h14c2.761 0 
                5-2.239 5-5v-14c0-2.761-2.239-5-5-5zm-11 
                19h-3v-10h3v10zm-1.5-11.268c-.966 
                0-1.75-.784-1.75-1.75s.784-1.75 
                1.75-1.75 1.75.784 
                1.75 1.75-.784 1.75-1.75 
                1.75zm13.5 11.268h-3v-5.604c0-1.337-.027-3.061-1.865-3.061-1.868 
                0-2.154 1.46-2.154 2.969v5.696h-3v-10h2.879v1.367h.041c.402-.761 
                1.385-1.563 2.85-1.563 3.048 
                0 3.609 2.007 3.609 4.617v5.579z" />
                </svg>
            </a>

            <!-- GitHub -->
            <a href="https://github.com/Faqih9686" target="_blank"
                class="text-gray-600 hover:text-black transition-transform transform hover:-translate-y-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 .297c-6.63 
                0-12 5.373-12 12 0 5.303 3.438 9.8 
                8.205 11.387.6.113.82-.258.82-.577 
                0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61-.546-1.387-1.333-1.757-1.333-1.757-1.089-.744.083-.729.083-.729 
                1.205.084 1.84 1.237 1.84 1.237 
                1.07 1.835 2.809 1.304 3.495.997.108-.776.418-1.305.762-1.605-2.665-.3-5.466-1.334-5.466-5.93 
                0-1.31.465-2.381 1.235-3.221-.135-.303-.54-1.523.105-3.176 
                0 0 1.005-.322 3.3 1.23a11.48 
                11.48 0 0 1 3-.404c1.02.005 2.045.137 
                3 .404 2.28-1.552 3.285-1.23 
                3.285-1.23.645 1.653.24 2.873.12 
                3.176.765.84 1.23 1.911 1.23 
                3.221 0 4.61-2.805 5.625-5.475 
                5.92.435.372.81 1.102.81 
                2.222 0 1.606-.015 2.896-.015 
                3.286 0 .315.21.69.825.57 
                4.765-1.587 8.2-6.084 
                8.2-11.386 0-6.627-5.373-12-12-12z" />
                </svg>
            </a>

            <!-- Instagram -->
            <a href="https://www.instagram.com/_mhmd.faqih?igsh=YjJydG8xazQ3aTY3" target="_blank"
                class="text-gray-600 hover:text-pink-500 transition-transform transform hover:-translate-y-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2.163c3.204 0 3.584.012 
                4.85.07 1.366.062 2.633.35 
                3.608 1.325.975.975 1.263 2.242 
                1.325 3.608.058 1.266.07 1.646.07 
                4.85s-.012 3.584-.07 4.85c-.062 
                1.366-.35 2.633-1.325 
                3.608-.975.975-2.242 1.263-3.608 
                1.325-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.366-.062-2.633-.35-3.608-1.325-.975-.975-1.263-2.242-1.325-3.608-.058-1.266-.07-1.646-.07-4.85s.012-3.584.07-4.85c.062-1.366.35-2.633 
                1.325-3.608.975-.975 2.242-1.263 
                3.608-1.325 1.266-.058 1.646-.07 
                4.85-.07zm0-2.163c-3.259 
                0-3.667.014-4.947.072-1.568.072-2.97.342-4.083 
                1.455-1.113 1.113-1.383 2.515-1.455 
                4.083-.058 1.28-.072 1.688-.072 
                4.947s.014 3.667.072 
                4.947c.072 1.568.342 2.97 1.455 
                4.083 1.113 1.113 2.515 1.383 
                4.083 1.455 1.28.058 1.688.072 
                4.947.072s3.667-.014 
                4.947-.072c1.568-.072 2.97-.342 
                4.083-1.455 1.113-1.113 
                1.383-2.515 1.455-4.083.058-1.28.072-1.688.072-4.947s-.014-3.667-.072-4.947c-.072-1.568-.342-2.97-1.455-4.083-1.113-1.113-2.515-1.383-4.083-1.455-1.28-.058-1.688-.072-4.947-.072z" />
                    <path d="M12 5.838a6.162 6.162 0 1 0 0 12.324 
                6.162 6.162 0 0 0 0-12.324zm0 
                10.162a3.999 3.999 0 1 1 0-7.998 
                3.999 3.999 0 0 1 0 7.998zm7.2-11.406a1.44 
                1.44 0 1 0 0 2.88 1.44 1.44 0 0 0 0-2.88z" />
                </svg>
            </a>
        </div>
    </div>

</section>

@endsection