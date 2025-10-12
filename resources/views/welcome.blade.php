<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Sistem Beasiswa Edukar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
    </style>
</head>

<body class="bg-white text-gray-900">

    <x-navbar />

    <section id="hero" class="pt-32 pb-20 px-6">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <div data-aos="fade-up" data-aos-duration="1000">
                <p class="text-sm text-gray-500 mb-6">Sistem Beasiswa ScholarGate</p>
                <h1 class="text-5xl md:text-6xl font-light leading-tight mb-6">
                    Wujudkan Mimpi<br>Melalui Beasiswa Terbaik
                </h1>
                <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                    Kami percaya setiap siswa berhak mendapatkan kesempatan untuk meraih pendidikan tinggi tanpa batas.
                    Daftarkan diri Anda dan dapatkan dukungan penuh untuk masa depan yang lebih cerah.
                </p>
                <a href="/daftar"
                    class="inline-block bg-gray-900 text-white px-6 py-3 text-sm hover:bg-gray-800 transition">
                    Daftar Sekarang
                </a>
            </div>
            <div class="hidden md:block" data-aos="zoom-in" data-aos-duration="1000" data-aos-once="true">
                <img src="{{ asset('images/univ.jpg') }}" alt="Mahasiswa Belajar"
                    class="w-full h-[400px] object-cover rounded-lg shadow-xl">
            </div>
        </div>
    </section>

    <section class="py-20 px-6 bg-gray-50">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-16">
            <div data-aos="fade-right" data-aos-duration="1000">
                <p class="text-sm text-gray-500 mb-4">Tentang Program</p>
                <h2 class="text-3xl md:text-4xl font-light leading-tight mb-6">
                    Membuka Akses Pendidikan untuk Semua
                </h2>
            </div>
            <div data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                <p class="text-gray-600 leading-relaxed mb-8">
                    Sistem Beasiswa Edukar hadir untuk membantu siswa berprestasi agar dapat melanjutkan pendidikan
                    tanpa terkendala biaya. Kami bekerja sama dengan berbagai lembaga dan mitra pendidikan untuk
                    menyediakan program beasiswa yang adil dan transparan.
                </p>
                <ul class="space-y-3 mb-10">
                    <li class="text-gray-700">Pendaftaran online yang mudah dan cepat</li>
                    <li class="text-gray-700">Seleksi berdasarkan prestasi dan kebutuhan</li>
                    <li class="text-gray-700">Dukungan penuh selama masa studi</li>
                </ul>
                <a href="#" class="text-sm underline hover:no-underline">Pelajari Lebih Lanjut</a>
            </div>
        </div>
    </section>

    <section class="py-20 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="mb-16" data-aos="fade-up">
                <p class="text-sm text-gray-500 mb-4">Layanan Kami</p>
                <h2 class="text-3xl md:text-4xl font-light">Apa yang Kami Tawarkan</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-12">
                <div data-aos="fade-up" data-aos-delay="100">
                    <div class="text-3xl mb-4 text-gray-700">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h3 class="text-xl font-medium mb-3">Beasiswa Akademik</h3>
                    <p class="text-gray-600 mb-4">
                        Diberikan kepada siswa berprestasi dengan nilai akademik tinggi dan semangat belajar luar biasa.
                    </p>
                    <a href="#" class="text-sm underline hover:no-underline">Selengkapnya</a>
                </div>

                <div data-aos="fade-up" data-aos-delay="300">
                    <div class="text-3xl mb-4 text-gray-700">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="text-xl font-medium mb-3">Beasiswa Non-Akademik</h3>
                    <p class="text-gray-600 mb-4">
                        Untuk siswa yang berprestasi di bidang olahraga, seni, organisasi, atau kegiatan sosial.
                    </p>
                    <a href="#" class="text-sm underline hover:no-underline">Selengkapnya</a>
                </div>

                <div data-aos="fade-up" data-aos-delay="500">
                    <div class="text-3xl mb-4 text-gray-700">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3 class="text-xl font-medium mb-3">Panduan dan Informasi</h3>
                    <p class="text-gray-600 mb-4">
                        Dapatkan informasi lengkap tentang jadwal pendaftaran, syarat, dan proses seleksi beasiswa.
                    </p>
                    <a href="#" class="text-sm underline hover:no-underline">Selengkapnya</a>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-12 px-6 border-t border-gray-100">
        <div class="max-w-6xl mx-auto text-center">
            <p class="text-sm text-gray-500">© 2025 Sistem Beasiswa Edukar</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 1000,
        });
    </script>

</body>

</html>
