<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen overflow-hidden">
  <img src="{{ asset('img/ncf.jpg') }}" class=" absolute object-cover h-screen w-full">
  <div class="z-20 flex flex-col translate-y-8 justify-center items-center ">
    <div class="w-fit flex flex-col  items-center justify-center rounded-2xl p-8 backdrop-blur-sm border-2 bg-accent-foreground bg-transparent">
      <img src="{{ asset('img/403.png') }}" alt="403" class="w-50 md:w-80">
      <div class="space-y-4 flex flex-col items-center justify-center">
        <h2 class="sm:text-4xl text-2xl font-bold text-red-700 text-center">HAK AKSES ANDA DIBATASI</h2>
        <p class="text-center text-xs sm:text-lg">Halaman ini tidak dapat di akses menggunakan akun anda<br>Hubungi
          administrator jika ingin mengakses</p>
        <a class="p-2 bg-accent rounded-md text-sm text-white" type="button" href="{{ route('dashboard') }}">Dashboard ✈</a>
      </div>
    </div>
  </div>
</body>

</html>