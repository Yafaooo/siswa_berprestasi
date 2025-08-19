<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>{{ config('app.name') }}</title>

  {{-- Tailwind & Flowbite (CDN) --}}
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />

  {{-- Chart.js --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    /* Sentuhan tema sekolah */
    .brand-gradient {
      background: linear-gradient(135deg, #2563eb 0%, #22c55e 100%);
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-800">
  <header class="brand-gradient text-white">
    <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded bg-white/20 grid place-items-center font-bold">SD</div>
        <div>
          <h1 class="font-semibold leading-tight">SD Negeri 060862 Medan Timur</h1>
          <p class="text-sm opacity-90">SPK Siswa Berprestasi — Decision Tree & SAW</p>
        </div>
      </div>
      <nav class="flex gap-2">
        <a href="{{ route('evaluation.index') }}" class="px-3 py-2 rounded hover:bg-white/10">Hasil</a>
        <a href="{{ route('students.index') }}" class="px-3 py-2 rounded hover:bg-white/10">Data Siswa</a>
        <a href="https://www.google.com/maps/place/SD+Negeri+060862,+Jl.+Mandala+By+Pass,+Medan+Timur"
           target="_blank"
           class="px-3 py-2 rounded hover:bg-white/10 hidden md:block">
           Lokasi Sekolah
        </a>
      </nav>
    </div>
  </header>

  <main class="max-w-6xl mx-auto px-4 py-6">
    @if (session('ok'))
      <div class="mb-4 rounded border-l-4 border-emerald-500 bg-emerald-50 p-3">
        {{ session('ok') }}
      </div>
    @endif
    @yield('content')
  </main>

  <footer class="mt-10 py-8 bg-white border-t">
    <div class="max-w-6xl mx-auto px-4 text-sm text-slate-500">
      © {{ date('Y') }} SD Negeri 060862 Medan Timur • Create By Roslin
      <div class="mt-2">
        📍 <a href="https://www.google.com/maps/place/SD+Negeri+060862,+Jl.+Mandala+By+Pass,+Medan+Timur"
              target="_blank" class="text-blue-600 hover:underline">
              Lihat Lokasi di Google Maps
           </a>
      </div>
    </div>
  </footer>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</body>
</html>
