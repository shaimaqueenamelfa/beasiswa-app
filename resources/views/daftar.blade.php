<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Beasiswa - Edukar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        .form-input {
            width: 100%;
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            padding: 0.75rem;
            font-size: 0.9375rem;
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            background-color: #ffffff;
        }

        .form-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        .form-input:disabled,
        .form-input:read-only {
            background-color: #f3f4f6;
            color: #6b7280;
            cursor: default;
        }

        .alert-box {
            padding: 1.25rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: start;
            gap: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        }

        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fca5a5;
            color: #b91c1c;
        }

        .alert-info {
            background-color: #eff6ff;
            border: 1px solid #93c5fd;
            color: #1e40af;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-indigo-50 via-gray-50 to-blue-100 min-h-screen">

    <x-navbar />


    <div class="pt-32 px-4 pb-20">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-xl shadow-2xl shadow-blue-200/50 overflow-hidden mb-8" data-aos="fade-down">
                <div class="bg-gradient-to-r from-blue-700 to-indigo-600 px-8 py-8">
                    <h1 class="text-3xl font-extrabold text-white flex items-center gap-3">
                        <i class="fas fa-user-graduate text-blue-300"></i> Form Pendaftaran Beasiswa
                    </h1>
                    <p class="text-blue-200 mt-2 text-md">Lengkapi semua kolom bertanda bintang (<span
                            class="text-red-300">*</span>) dengan data yang valid.</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-2xl p-6 md:p-10 border border-gray-100" data-aos="fade-up"
                data-aos-delay="200">
                <div class="alert-box alert-info">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                            clip-rule="evenodd" />
                    </svg>
                    <div>
                        <p class="font-bold text-sm">Persyaratan Kelayakan</p>
                        <p class="text-sm mt-1">IPK minimal **3.0** harus terpenuhi untuk dapat mendaftar beasiswa.</p>
                    </div>
                </div>

                @if (session('error'))
                    <div class="alert-box alert-error">
                        <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                        <div>
                            <p class="font-bold text-sm">Tidak Memenuhi Syarat</p>
                            <p class="text-sm mt-1">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <form id="beasiswa-form" action="/daftar" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf

                    <div data-aos="fade-up" data-aos-delay="300">
                        <label class="form-label" for="nama">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nama" name="nama" class="form-input"
                            placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div data-aos="fade-up" data-aos-delay="350">
                        <label class="form-label" for="email">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" class="form-input"
                            placeholder="contoh@email.com" required>
                    </div>

                    <div data-aos="fade-up" data-aos-delay="400">
                        <label class="form-label" for="no_hp">
                            Nomor HP <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" id="no_hp" name="no_hp" class="form-input"
                            placeholder="08xxxxxxxxxx" required pattern="[0-9]{10,14}">
                    </div>

                    <div data-aos="fade-up" data-aos-delay="450">
                        <label class="form-label" for="semester">
                            Semester Saat Ini <span class="text-red-500">*</span>
                        </label>
                        <select id="semester" name="semester" class="form-input" required>
                            <option value="" disabled selected>Pilih Semester</option>
                            <option value="1">Semester 1</option>
                            <option value="2">Semester 2</option>
                            <option value="3">Semester 3</option>
                            <option value="4">Semester 4</option>
                            <option value="5">Semester 5</option>
                            <option value="6">Semester 6</option>
                            <option value="7">Semester 7</option>
                            <option value="8">Semester 8</option>
                        </select>
                    </div>

                    <div data-aos="fade-up" data-aos-delay="550">
                        <label class="form-label" for="beasiswa">
                            Pilihan Beasiswa <span class="text-red-500">*</span>
                        </label>
                        <select id="beasiswa" name="beasiswa" class="form-input" required>
                            <option value="" disabled selected>Pilih Beasiswa</option>
                            <option value="Akademik">Akademik</option>
                            <option value="Non Akademik">Non Akademik</option>
                        </select>
                    </div>

                    <div data-aos="fade-up" data-aos-delay="600">
                        <label class="form-label" for="berkas">
                            Upload Berkas Syarat <span class="text-red-500">*</span>
                        </label>
                        <input type="file" id="berkas" name="berkas" class="form-input"
                            accept=".pdf,.jpg,.jpeg,.png" required>
                        <p class="text-xs text-gray-500 mt-1">Unggah file PDF atau gambar maksimal 2MB.</p>
                    </div>


                    <div data-aos="fade-up" data-aos-delay="500">
                        <label class="form-label" for="ipk-input">
                            IPK Terakhir
                        </label>
                        <input type="text" id="ipk-input" name="ipk" class="form-input" readonly
                            value="{{ $ipk }}">
                        <p class="text-xs text-gray-500 mt-1">IPK Anda terisi otomatis dari sistem akademik.</p>
                    </div>

                    <div id="conditional-fields"></div>

                    <div id="alert-error" class="alert-box alert-error hidden">
                        <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                        <div>
                            <p class="font-bold text-sm">Tidak Memenuhi Syarat</p>
                            <p class="text-sm mt-1">Maaf, IPK Anda (<span id="current-ipk"></span>) belum memenuhi
                                syarat
                                minimal (3.0) untuk mendaftar beasiswa.</p>
                        </div>
                    </div>

                    <div id="submit-container" class="pt-4" data-aos="zoom-in" data-aos-delay="600">
                        <button type="submit" id="submit-btn"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl transition-all duration-300 shadow-lg shadow-blue-500/50 hover:shadow-xl hover:shadow-blue-500/70 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                            <i class="fas fa-paper-plane"></i>
                            Daftar Beasiswa
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-8 text-center text-sm text-gray-600">
                <p>Butuh bantuan? Hubungi <a href="#"
                        class="text-blue-600 hover:text-blue-700 hover:underline font-semibold transition-colors">admin@edukar.ac.id</a>
                </p>
            </div>
        </div>
    </div>

    <footer class="py-12 px-6 border-t border-gray-100">
        <div class="max-w-6xl mx-auto text-center">
            <p class="text-sm text-gray-500">© 2025 Edukar University</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init({
            once: true,
            duration: 800,
        });
    </script>

</body>

</html>
