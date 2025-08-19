@extends('layouts.app')

@section('content')
<div class="mb-6">
  <h2 class="text-xl font-semibold">Hasil Evaluasi Siswa Berprestasi</h2>
  <p class="text-slate-600">Metode: Decision Tree (klasifikasi) & Simple Additive Weighting (ranking).</p>
</div>

{{-- Keterangan Kriteria --}}
<div class="grid md:grid-cols-3 gap-4 mb-6">
  <div class="bg-white rounded-lg shadow p-4">
    <h3 class="font-semibold mb-2">Kriteria & Bobot (SAW)</h3>
    <ul class="text-sm space-y-1">
      <li>Disiplin: <strong>{{ config('saw.weights.disiplin') }}</strong></li>
      <li>Sikap: <strong>{{ config('saw.weights.sikap') }}</strong></li>
      <li>Nilai Rapor: <strong>{{ config('saw.weights.nilai_rapor') }}</strong></li>
    </ul>
    <p class="text-xs mt-2 text-slate-500">Semua kriteria benefit (semakin tinggi semakin baik).</p>
  </div>
  <div class="bg-white rounded-lg shadow p-4">
    <h3 class="font-semibold mb-2">Kategori Nilai</h3>
    <ol class="text-sm space-y-1 list-decimal list-inside">
      <li>90–100: <b>Sangat baik</b></li>
      <li>80–88: <b>Baik</b></li>
      <li>70–79: <b>Cukup</b></li>
      <li>0–69: <b>Kurang</b></li>
    </ol>
  </div>
  <div class="bg-white rounded-lg shadow p-4">
    <h3 class="font-semibold mb-2">Aturan Decision Tree</h3>
    <ul class="text-sm space-y-1">
      <li>Jika ada kriteria &lt; 70 → <b>Tidak</b></li>
      <li>Jika ≥ 2 kriteria ≥ 90 → <b>Berprestasi</b></li>
      <li>Selain itu → <b>Pertimbangan</b></li>
    </ul>
  </div>
</div>

{{-- Chart Top N --}}
<div class="bg-white rounded-lg shadow p-4 mb-6">
  <div class="flex items-center justify-between mb-3">
    <h3 class="font-semibold">Diagram Batang — Skor SAW (Top {{ count($top) }})</h3>
    <span class="text-xs text-slate-500">Semakin tinggi = semakin baik</span>
  </div>
  <canvas id="barChart" height="120"></canvas>
</div>

{{-- Tabel Hasil SAW + DT --}}
<div class="bg-white rounded-lg shadow overflow-hidden">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-100">
      <tr>
        <th class="px-3 py-2 text-left">#</th>
        <th class="px-3 py-2 text-left">NISN</th>
        <th class="px-3 py-2 text-left">Nama</th>
        <th class="px-3 py-2 text-center">Disiplin</th>
        <th class="px-3 py-2 text-center">Sikap</th>
        <th class="px-3 py-2 text-center">Nilai Rapor</th>
        <th class="px-3 py-2 text-center">DT Klasifikasi</th>
        <th class="px-3 py-2 text-center">Skor SAW</th>
      </tr>
    </thead>
    <tbody>
      @foreach($sawRows as $i => $row)
      @php
        $s = $row['student'];
      @endphp
      <tr class="border-b">
        <td class="px-3 py-2">{{ $i+1 }}</td>
        <td class="px-3 py-2">{{ $s->nis }}</td>
        <td class="px-3 py-2">
          <div class="font-medium">{{ $s->nama }}</div>
          <div class="text-xs text-slate-500">Kelas: {{ $s->kelas }}</div>
          <div class="text-xs text-slate-500">
            ({{ $categories[$s->id]['disiplin'] }}, {{ $categories[$s->id]['sikap'] }}, {{ $categories[$s->id]['nilai_rapor'] }})
          </div>
        </td>
        <td class="px-3 py-2 text-center">{{ $s->disiplin }}</td>
        <td class="px-3 py-2 text-center">{{ $s->sikap }}</td>
        <td class="px-3 py-2 text-center">{{ $s->nilai_rapor }}</td>
        <td class="px-3 py-2 text-center">
          @php $cls = $dtResults[$s->id] ?? '-'; @endphp
          <span class="px-2 py-1 rounded text-xs
            @if($cls==='Berprestasi') bg-emerald-100 text-emerald-700
            @elseif($cls==='Pertimbangan') bg-amber-100 text-amber-700
            @else bg-rose-100 text-rose-700 @endif">
            {{ $cls }}
          </span>
        </td>
        <td class="px-3 py-2 text-center font-semibold">{{ number_format($row['score'], 4) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

<script>
  const labels = @json(array_map(fn($r)=>$r['student']->nama, $top));
  const data = @json(array_map(fn($r)=>$r['score'], $top));

  const ctx = document.getElementById('barChart');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{
        label: 'Skor SAW',
        data: data,
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      scales: { y: { beginAtZero: true } },
      plugins: {
        legend: { display: false },
        tooltip: { callbacks: {
          label: (ctx) => 'Skor: ' + ctx.parsed.y
        }}
      }
    }
  });
</script>
@endsection
