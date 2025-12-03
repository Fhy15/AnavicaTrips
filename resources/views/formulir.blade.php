<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css', 'resources/js/app.js')
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <link rel="icon" type="image/x-icon" href="css/gambar/Logo.png">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <title>Anavica</title>

</head>
<body>
<script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
@if(session()->has('ahay'))
<div class="flex justify-center p-4 mt-0 mb-4 text-sm text-fg-brand-strong rounded-base bg-blue-500 rounde-md" role="alert">
  <span class="font-medium">Info-info!</span>
{{ session('ahay') }}
</div>
@endif


@if(session()->has('yes'))
<div class="flex justify-center p-4 mt-0 mb-4 text-sm text-fg-brand-strong rounded-base bg-blue-500 rounde-md" role="alert">
  <span class="font-medium">Info-info!</span>
{{ session('yes') }}
</div>
@endif


<div class="min-h-full">
  <nav class="bg-gradient-to-r from-cyan-500 to-blue-500">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex h-16 items-center justify-between">
        <div class="flex items-center">
            <a href="{{ route('beranda') }}"><h1 class="text-xl italic font-bold">Anavica</h1></a>
          <div class="shrink-0">
            <a href="{{ route('beranda') }}"><img src="css/gambar/logo.png" alt="Your Company" class="size-8" /></a>
          </div>
          <div class="hidden md:block">
            <div class="ml-10 flex items-baseline space-x-4">
              <!-- Current: "bg-gray-950/50 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->
              <a href="{{ route('beranda') }}" aria-current="page" class="rounded-md bg-gray-950/50 px-3 py-2 text-sm font-medium text-white">Beranda</a>
              <a href="{{ route('wishlist') }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">Wishlist</a>
              <a href="{{ route('riwayat') }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">Riwayat</a>
              <a href="{{ route('pesan') }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">Pesan</a>
              <a href="#" class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">IDN</a>
            </div>
          </div>
        </div>
        <div class="hidden md:block">
          <div class="ml-4 flex items-center md:ml-6">
            <button type="button" class="relative rounded-full p-1 text-gray-400 hover:text-white focus:outline-2 focus:outline-offset-2 focus:outline-indigo-500">
              <span class="absolute -inset-1.5"></span>
              <span class="sr-only">View notifications</span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </button>

            <!-- Profile dropdown -->
            <el-dropdown class="relative ml-3">
              <button class="relative flex max-w-xs items-center rounded-full focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
                <span class="absolute -inset-1.5"></span>
                <span class="sr-only">Open user menu</span>
                <img src="css/gambar/hahah.png" alt="" class="size-8 rounded-full outline -outline-offset-1 outline-white/10" />
              </button>
@auth
              <el-menu anchor="bottom end" popover class="w-48 origin-top-right rounded-md bg-gray-800 py-1 outline-1 -outline-offset-1 outline-white/10 transition transition-discrete [--anchor-gap:--spacing(2)] data-closed:scale-95 data-closed:transform data-closed:opacity-0 data-enter:duration-100 data-enter:ease-out data-leave:duration-75 data-leave:ease-in">
                <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-gray-300 focus:bg-white/5 focus:outline-hidden">Your profile</a>
                <form action="logout" method="post">
                  @csrf
                <button type="submit" class="block px-4 py-2 text-sm text-gray-300 focus:bg-white/5 focus:outline-hidden w-48">Sign out</button>
                </form>
              </el-menu>
            </el-dropdown>
@else
          <div class="flex items-center space-x-6 rtl:space-x-reverse">
              <a href="{{ route('login') }}" class="text-sm font-medium text-fg-brand hover:underline">Login</a>
          </div>
@endauth

          </div>
        </div>
        <div class="-mr-2 flex md:hidden">
          <!-- Mobile menu button -->
          <button type="button" command="--toggle" commandfor="mobile-menu" class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-white/5 hover:text-white focus:outline-2 focus:outline-offset-2 focus:outline-indigo-500">
            <span class="absolute -inset-0.5"></span>
            <span class="sr-only">Open main menu</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 in-aria-expanded:hidden">
              <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 not-in-aria-expanded:hidden">
              <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <el-disclosure id="mobile-menu" hidden class="block md:hidden">
      <div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
        <!-- Current: "bg-gray-950/50 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->
        <a href="{{ route('beranda') }}" aria-current="page" class="block rounded-md bg-gray-950/50 px-3 py-2 text-base font-medium text-white">Beranda</a>
        <a href="{{ route('wishlist') }}" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">Wishlist</a>
        <a href="{{ route('riwayat') }}" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">Riwayat</a>
        <a href="{{ route('pesan') }}" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">Pesan</a>
      </div>
@auth
      <div class="border-t border-white/10 pt-4 pb-3">
        <div class="flex items-center px-5">
          <div class="shrink-0">
            <img src="css/gambar/hahah.png" alt="" class="size-10 rounded-full outline -outline-offset-1 outline-white/10" />
          </div>
          <div class="ml-3">
            <div class="text-base/5 font-medium text-white">{{ auth()->user()->name }}</div>
            <div class="text-sm font-medium text-gray-400">{{ auth()->user()->email }}</div>
          </div>
          <button type="button" class="relative ml-auto shrink-0 rounded-full p-1 text-gray-400 hover:text-white focus:outline-2 focus:outline-offset-2 focus:outline-indigo-500">
            <span class="absolute -inset-1.5"></span>
            <span class="sr-only">View notifications</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
              <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </button>
        </div>
        <div class="mt-3 space-y-1 px-2">
          <a href="{{ route('profile') }}" class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-white/5 hover:text-white">Your profile</a>
          <form action="logout" method="post">
            @csrf
          <button type="submit" class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-white/5 hover:text-white">Sign out</button>
          </form>
        </div>
      </div>
@else
<div class="">
  <a href="{{ route('login') }}"><button type="submit" class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-white/5 hover:text-white">Login</button></a>
</div>
@endauth
    </el-disclosure>
  </nav>
</div>




<h1 class="flex justify-center text-sm sm:text-base">Mohon, isi data-data anda terlebih dahulu!</h1>
<br>
<div class="flex justify-center">
<form action="{{ route('formulir', $trip->id) }}" method="post" name="formulir" enctype="multipart/form-data">
  @csrf
<p class="text-sm sm:text-base">Isi nama lengkap!</p>
<label class= "border-2 rounded-md">
<input type="text" id="user_id" name="user_id" placeholder="nama" class="w-full sm:w-32 md:w-48 lg:w-96 p-3" @error('user_id') is-invalid @enderror required value="{{ old('user_id') }}">
        @error('user_id')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
</label>
<p class="text-sm sm:text-base">Isi kewarganegaraan Anda!</p>
<label class="border-2 rounded-md">
<input type="text" name="kewarganegaraan" id="kewarganegaraan" placeholder="kewarganegaraan" class="w-full sm:w-32 md:w-48 lg:w-96 p-3" @error('kewarganegaraan') is-invalid @enderror required value="{{ old('kewarganegaraan') }}">
        @error('kewarganegaraan')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
</label>
<p class="text-sm sm:text-base">Isi Tanggal lahir Anda!</p>
<label class= "border-2 rounded-md">
<input type="date" id="ttl_peserta" name="ttl_peserta" placeholder="TanggalLahir" class="w-full sm:w-32 md:w-48 lg:w-96 p-3" @error('ttl_peserta') is-invalid @enderror required value="{{ old('ttl_peserta') }}">
        @error('ttl_peserta')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
</label>
<p class="text-sm sm:text-base">Isi nomor telepon Anda!</p>
<label class= "border-2 rounded-md">
<input type="tel" id="nomertp_peserta" name="nomertp_peserta" placeholder="" class="w-full sm:w-32 md:w-48 lg:w-96 p-3" @error('nomertp_peserta') is-invalid @enderror required value="{{ old('nomertp_peserta') }}">
        @error('nomertp_peserta')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
</label>
<p class="text-sm sm:text-base">Isi nomor kartu identitas Anda!</p>
<label class= "border-2 rounded-md">
<input type="tel" id="nip_peserta" name="nip_peserta" placeholder="" class="w-full sm:w-32 md:w-48 lg:w-96 p-3" @error('nip_peserta') is-invalid @enderror required value="{{ old('nip_peserta') }}">
        @error('nip_peserta')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
</label>
<p class="text-sm sm:text-base">Isi alamat domisili Anda!</p>
<label class= "border-2 rounded-md">
        @error('alamat_peserta')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
<input type="text" id="alamat_peserta" name="alamat_peserta" placeholder="alamat" class="w-full sm:w-32 md:w-48 lg:w-96 p-3" @error('alamat_peserta') is-invalid @enderror required value="{{ old('alamat_peserta') }}">
</label>
<p class="text-sm sm:text-base">Upload gambar kartu identitas Anda!</p>
<label class= "border-2 rounded-md">
<input type="file" id="path" name="path" accept=".jpeg, .jpg, .png" class="w-full sm:w-32 md:w-48 lg:w-96 p-3" @error('path') is-invalid @enderror required value="{{ old('path') }}">
        @error('path')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror
</label>
<div class="flex justify-center">
<input type="submit" name="formulir" value="kirim!" class="bg-blue-400 w-32 h-12 rounded-lg">
</div>
</form>
</div>












<main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
    </div>
</main>
</body>
</html>