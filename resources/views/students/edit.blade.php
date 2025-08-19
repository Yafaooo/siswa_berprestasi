@extends('layouts.app')

@section('content')
<h2 class="text-xl font-semibold mb-4">Edit Siswa</h2>
<form class="bg-white p-6 rounded-lg shadow space-y-4" method="POST" action="{{ route('students.update',$student) }}">
  @csrf @method('PUT')
  @include('students.partials.form', ['student'=>$student])
  <div class="flex gap-2">
    <a href="{{ route('students.index') }}" class="px-4 py-2 rounded border">Batal</a>
    <button class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Update</button>
  </div>
</form>
@endsection
