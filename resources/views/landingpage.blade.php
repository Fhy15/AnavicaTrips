<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css', 'resources/js/app.js')
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <link rel="icon" type="image/x-icon" href="css/gambar/Logo.png">
    <title>Anavica</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body>
<!-- Jumbotron -->
<div class="mask-b-from-68% mask-b-to-85% bg-[url(/public/css/gambar/Ggede1.jpg)] bg-cover bg-center">
<br>
<br>
<div class="flex justify-center">
<h1 class="text-7xl font-bold select-none">Bersama</h1>
</div>
<div class="flex justify-center">
<h1 class="bg-linear-to-l from-cyan-300 to-blue-900 rounded-md text-blue-500 text-shadow-lg/90 text-shadow-black text-7xl font-bold italic p-2">Anavica</h1>
</div>
<div class="flex justify-center">
<h1 class="text-7xl font-bold select-none">jelajahi</h1>
</div>
<div class="flex justify-center">
<h1 class="text-7xl font-bold select-none">dunia.</h1>
</div>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
</div>
<!-- Jumbotron -->
<div class="flex justify-center">
<h1 class="text-2xl">Kenapa harus Anavica?</h1>
</div>
<div class="m-5">
<p class="text-justify">
Anavica adalah salah satu organisasi open trip yang terpercaya, kami berkomitmen untuk selalu memberikan yang terbaik untuk pelanggan kami.
Kami tidak hanya akan membawa anda menikmati keindahan dunia, tetapi kami juga akan membawa anda menjadi salah satu orang yang ikut menjaga dan melestarikan seluruh keindahan alam yang ada di dunia.
Sejatinya bumi tidak membutuhkan kita tetapi kitalah yang membutuhkan bumi, persis seperti itu juga kita terhadap Tuhan.
Tidak perlu menunggu orang lain untuk bertindak, tidak perlu menunggu bumi bermasalah baru kita melangkah. Anda bisa memulainya dari sekarang, tetapi bagaimana dan mulai darimana untuk melakukan sesuatu yang bermanfaat untuk bumi?
Jawabannya adalah BERGABUNG BERSAMA ANAVICA, maka anda akan mengetahui langkah anda selanjutnya.
Tunggu apalagi? ayo bergabung. SAMPAI BERTEMU DIPETUALANGAN KITA!.
</p>
</div>
<br>
<br>
<div 
    x-data="{
        current: 0,
        images: [
            'css/gambar/anyer3.jpeg',
            'css/gambar/patuha2.jpeg',
            'css/gambar/carita3.jpeg',
            'css/gambar/karangbolong3.jpeg'
        ],
        next() {
            this.current = (this.current + 1) % this.images.length;
        },
        prev() {
            this.current = (this.current - 1 + this.images.length) % this.images.length;
        }
    }"
    class="w-full max-w-3xl mx-auto"
>

    <!-- Main Image -->
    <div class="relative">
        <img 
            :src="images[current]" 
            class="w-full h-72 object-cover rounded-xl shadow-lg transition-all duration-500"
        >

        <!-- Prev Button -->
        <button 
            @click="prev()" 
            class="absolute top-1/2 left-4 -translate-y-1/2 bg-white/70 hover:bg-white text-gray-700 p-2 rounded-full shadow"
        >
            ‹
        </button>

        <!-- Next Button -->
        <button 
            @click="next()" 
            class="absolute top-1/2 right-4 -translate-y-1/2 bg-white/70 hover:bg-white text-gray-700 p-2 rounded-full shadow"
        >
            ›
        </button>
    </div>

    <!-- Thumbnails -->
    <div class="flex gap-3 mt-4 justify-center">
        <template x-for="(img, index) in images" :key="index">
            <img 
                :src="img"
                @click="current = index"
                class="w-16 h-16 object-cover rounded-lg cursor-pointer border-2 transition
                      border-transparent hover:border-blue-500"
                :class="{'border-blue-500': current === index}"
            >
        </template>
    </div>
</div>
<br>
<br>
<div class="flex justify-center">
<h2 class="text-lg font-bold m-4">Klik tombol dibawah ini untuk bergabung!</h2>
</div>
<div class="flex justify-center">
<a href="{{ route('login') }}"><button type="button" class="bg-sky-400 rounded-xl p-5">Bergabung</button></a>
</div>
<br>
<br>
<section class="w-full bg-gray-100 py-12 px-6">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10">

        <!-- Tentang Perusahaan -->
        <div>
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Tentang Perusahaan</h2>
            <p class="text-gray-600 leading-relaxed">
                Kami adalah perusahaan perjalanan yang menyediakan layanan open trip, private trip, dan paket wisata terbaik dengan harga terjangkau. 
                Fokus kami adalah memberikan pengalaman perjalanan yang aman, nyaman, dan menyenangkan.
            </p>
        </div>

        <!-- Media Sosial -->
        <div>
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Media Sosial</h2>
            <div class="flex space-x-4">

                <!-- Instagram -->
                <a href="https://instagram.com" target="_blank" class="hover:opacity-75">
                    <svg class="w-8 h-8 text-pink-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 
                        0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm10 
                        2c1.65 0 3 1.35 3 3v10c0 1.65-1.35 3-3 
                        3H7c-1.65 0-3-1.35-3-3V7c0-1.65 1.35-3 3-3h10zm-5 
                        3a5 5 0 100 10 5 5 0 000-10zm0 2c1.66 0 
                        3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 
                        3-3zm4.5-.1a1.1 1.1 0 110 2.2 1.1 1.1 0 010-2.2z"/>
                    </svg>
                </a>

                <!-- Facebook -->
                <a href="https://facebook.com" target="_blank" class="hover:opacity-75">
                    <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M22 12c0-5.52-4.48-10-10-10S2 
                        6.48 2 12c0 5 3.66 9.13 
                        8.44 9.88v-6.99H7.9v-2.89h2.54V9.41c0-2.5 
                        1.49-3.89 3.78-3.89 1.1 0 2.24.2 
                        2.24.2v2.47h-1.26c-1.24 0-1.63.77-1.63 
                        1.56v1.87h2.78l-.44 2.89h-2.34v6.99C18.34 
                        21.13 22 17 22 12z"/>
                    </svg>
                </a>

                <!-- YouTube -->
                <a href="https://youtube.com" target="_blank" class="hover:opacity-75">
                    <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19.6 3.2H4.4A3.4 3.4 0 001 
                        6.6v10.8a3.4 3.4 0 003.4 3.4h15.2a3.4 3.4 
                        0 003.4-3.4V6.6a3.4 3.4 0 00-3.4-3.4zM10 
                        15.5V8.5l6 3.5-6 3.5z"/>
                    </svg>
                </a>

            </div>
        </div>

        <!-- Google Maps -->
        <div>
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Alamat Kantor</h2>

            <div class="w-full h-56 rounded-xl overflow-hidden shadow-lg">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.742959079856!2d106.826276!3d-6.173459!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3f497d4b8ef%3A0xdaa588e8b1ac85a4!2sMonas!5e0!3m2!1sen!2sid!4v1700000000000"
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>

    </div>
</section>

<br>
<br>
<div class="flex justify-center bg-linear-to-l from-blue-950 to-cyan-600 ">
<h1 class="text-5xl lg:text-9xl font-bold italic text-shadow-lg/80 text-shadow-cyan-400 select-none">Anavica</h1>
<img src="css/gambar/Logo.png" class="size-16 lg:size-40">
</div>
<br>
<br>
<br>
</body>
</html>