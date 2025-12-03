<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anavica Splash Screen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Custom CSS jika diperlukan, misalnya untuk efek gelombang */
        /* Untuk efek gelombang, kita akan menggambar SVG atau menggunakan background-image */
        /* Contoh dasar untuk gradasi latar belakang */
        .gradient-blue-bg {
            background: linear-gradient(to bottom, #d6e8fa, #80c8f9, #4da9ed);
        }
        /* Style untuk gelombang (ini bisa jadi SVG atau background image) */
        .wave-top {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 50%; /* Sesuaikan tinggi sesuai kebutuhan */
            background: linear-gradient(to bottom, #d6e8fa, #80c8f9); /* Gradasi biru */
            -webkit-mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23ffffff' fill-opacity='1' d='M0,160L48,160C96,160,192,160,288,170.7C384,181,480,203,576,186.7C672,171,768,117,864,106.7C960,96,1056,128,1152,144C1248,160,1344,160,1392,160L1440,160L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z'%3E%3C/path%3E%3C/svg%3E");
            mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23ffffff' fill-opacity='1' d='M0,160L48,160C96,160,192,160,288,170.7C384,181,480,203,576,186.7C672,171,768,117,864,106.7C960,96,1056,128,1152,144C1248,160,1344,160,1392,160L1440,160L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z'%3E%3C/path%3E%3C/svg%3E");
            -webkit-mask-size: cover;
            mask-size: cover;
        }

        .wave-bottom {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 50%; /* Sesuaikan tinggi sesuai kebutuhan */
            background: linear-gradient(to top, #d6e8fa, #80c8f9); /* Gradasi biru terbalik */
            -webkit-mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23ffffff' fill-opacity='1' d='M0,160L48,160C96,160,192,160,288,170.7C384,181,480,203,576,186.7C672,171,768,117,864,106.7C960,96,1056,128,1152,144C1248,160,1344,160,1392,160L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E");
            mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23ffffff' fill-opacity='1' d='M0,160L48,160C96,160,192,160,288,170.7C384,181,480,203,576,186.7C672,171,768,117,864,106.7C960,96,1056,128,1152,144C1248,160,1344,160,1392,160L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E");
            -webkit-mask-size: cover;
            mask-size: cover;
            transform: rotate(180deg); /* Balik gelombang agar terlihat seperti di gambar bawah */
        }
    </style>
</head>
<body class="bg-gray-100 h-screen w-screen overflow-hidden flex items-center justify-center">

    <div x-data="{ showSplash1: true, showSplash2: false }" x-init="
        setTimeout(() => { showSplash1 = false; }, 2000); // Tampilkan splash 1 selama 2 detik
        setTimeout(() => { showSplash2 = true; }, 3000);  // Tampilkan splash 2 setelah 2.5 detik
        setTimeout(() => { /* Redirect atau tampilkan konten utama */ window.location.href = '/landingpage'; }, 4500); // Redirect setelah total 4.5 detik
    " class="relative w-full h-full flex items-center justify-center">

        <div x-show="showSplash1" x-transition:leave.duration.500ms
             class="absolute inset-0 flex flex-col items-center justify-center gradient-blue-bg">
            
            <div class="wave-top"></div>
            <div class="wave-bottom"></div>

            <div class="absolute inset-0 bg-white z-0
                        flex items-center justify-center"
                 style="clip-path: polygon(0% 25%, 100% 25%, 100% 75%, 0% 75%); /* Ini adalah representasi paling sederhana untuk area putih tengah. Untuk gelombang sebenarnya akan lebih kompleks atau menggunakan SVG */
                        /* Atau gunakan SVG untuk bentuk gelombang yang persis */
                 ">
                <img src="css/gambar/Logo.png" alt="Logo Awal" class="w-24 h-24 z-10">
                </div>
        </div>

        <div x-show="showSplash2" x-transition:enter.duration.500ms
             class="absolute inset-0 flex flex-col items-center justify-center gradient-blue-bg">
             <img src="css/gambar/Logo.png" alt="Logo Anavica" class="w-32 h-32 mb-4">
            <h1 class="text-4xl font-bold text-gray-800" style="font-family: 'Times New Roman', serif;">Anavica</h1>
            </div>

        <div x-show="!showSplash1 && !showSplash2" x-transition:enter.duration.300ms
             class="absolute inset-0 flex items-center justify-center text-xl text-gray-700">
            <p>Selamat Datang di Aplikasi Anavica!</p>
        </div>

    </div>

</body>
</html>