@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-4">
  <h2 class="text-xl font-semibold">Data Siswa</h2>
  <a href="{{ route('students.create') }}" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Tambah Siswa</a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-100">
      <tr>
        <th class="px-3 py-2 text-left">NISN</th>
        <th class="px-3 py-2 text-left">Nama</th>
        <th class="px-3 py-2 text-left">Kelas</th>
        <th class="px-3 py-2 text-center">Disiplin</th>
        <th class="px-3 py-2 text-center">Sikap</th>
        <th class="px-3 py-2 text-center">Nilai Rapor</th>
        <th class="px-3 py-2 text-right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($students as $s)
      <tr class="border-b">
        <td class="px-3 py-2">{{ $s->nis }}</td>
        <td class="px-3 py-2">{{ $s->nama }}</td>
        <td class="px-3 py-2">{{ $s->kelas }}</td>
        <td class="px-3 py-2 text-center">{{ $s->disiplin }}</td>
        <td class="px-3 py-2 text-center">{{ $s->sikap }}</td>
        <td class="px-3 py-2 text-center">{{ $s->nilai_rapor }}</td>
        <td class="px-3 py-2">
          <div class="flex gap-2 justify-end">
            <a href="{{ route('students.edit',$s) }}" class="px-3 py-1 rounded bg-amber-500 text-white hover:bg-amber-600">Edit</a>
            <form method="POST" action="{{ route('students.destroy',$s) }}" onsubmit="return confirm('Hapus data?')">
              @csrf @method('DELETE')
              <button class="px-3 py-1 rounded bg-rose-600 text-white hover:bg-rose-700">Hapus</button>
            </form>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="7" class="px-3 py-6 text-center text-slate-500">Belum ada data.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">
  {{ $students->links() }}
</div>
@endsection
