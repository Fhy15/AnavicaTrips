<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <link rel="icon" type="image/x-icon" href="css/gambar/Logo.png">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <title>Anavica</title>
    <style>
        body {
            background-image: url('css/gambar/gambarweb13.jpeg');
            background-repeat: no-repeat;
            background-size: 1440px 125vh;
        }
    </style>
</head>
<body>
@if(session()->has('Success'))
<div class="flex justify-center p-4 mt-0 mb-4 text-sm text-fg-brand-strong rounded-base bg-blue-500 rounde-md" role="alert">
  <span class="font-medium">Info-info!</span>
{{ session('Success') }}
</div>
@endif

@if(session()->has('loginError'))
<div class="flex justify-center p-4 mt-0 mb-4 text-sm text-fg-brand-strong rounded-base bg-blue-500 rounded-md" role="alert">
  <span class="font-medium">Info-info!</span>
{{ session('loginError') }}
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>

    <h1 class="flex justify-center mt-20 font-serif text-4xl md:text-base lg:text-4xl">Anavica</h1>
    <div class="flex justify-center m-8">
    <form action="login" method="post" name="login">
        @csrf
        <input type="text" id="name" name="name" placeholder="Username" class="flex justify-center bg-cyan-500 w-3xs md:w-full lg:w-md h-10 max-h-full md:max-h-screen rounded-md p-5 m-4" @error('name') is-invalid @enderror required autofocus value="{{ old('name') }}">
        @error('name')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
        <input type="text" id="email" name="email" placeholder="Email" class="flex justify-center bg-cyan-500 w-3xs md:w-full lg:w-md h-10 max-h-full md:max-h-screen rounded-md p-5 m-4 mt-6" @error('email') is-invalid @enderror required value="{{ old('email') }}">
        @error('email')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
        <input type="password" id="password" name="password" placeholder="Password" class="flex justify-center bg-cyan-500 w-3xs md:w-full lg:w-md h-10 max-h-full md:max-h-screen rounded-md p-5 m-4 mt-6" @error('password') is-invalid @enderror required>
        @error('password')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
        </div>
        <div class="flex justify-center">
        <p class="text-sm sm:text-base m-4">Anda belum mempunyai akun?<a href="{{ route('register') }}" class="underline">Buat akun anda disini!</a></p>
        </div>
        <div class="flex justify-center mt-3">
        <input type="submit" name="login" value="login" class="bg-blue-900 hover:bg-violet-500 w-30 sm:w-full lg:w-46 h-12 max-h-full rounded-2xl cursor-pointer">
        </div>

        <br>
        <div class="flex justify-center">
        <p>Atau lanjutkan dengan </p>
        <a href="{{ route('/auth/redirect') }}"><img src="css/gambar/google.png" class="size-6"></a>
        <a href=""><img src="css/gambar/facebook.png" class="size-6"></a>
        <a href=""><img src="css/gambar/github.png" class="size-6"></a>
    </div>
    </form>



<main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
    </div>
</main>
</body>
</html>