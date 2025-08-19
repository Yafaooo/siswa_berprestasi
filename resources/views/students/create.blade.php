@extends('layouts.app')

@section('content')
<h2 class="text-xl font-semibold mb-4">Tambah Siswa</h2>
<form class="bg-white p-6 rounded-lg shadow space-y-4" method="POST" action="{{ route('students.store') }}">
  @csrf
  @include('students.partials.form')
  <div class="flex gap-2">
    <a href="{{ route('students.index') }}" class="px-4 py-2 rounded border">Batal</a>
    <button class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Simpan</button>
  </div>
</form>
@endsection
