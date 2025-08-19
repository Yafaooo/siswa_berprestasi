@php
  $s = $student ?? null;
@endphp
<div class="grid md:grid-cols-3 gap-4">
  <div>
    <label class="block text-sm mb-1">NISN</label>
    <input name="nis" value="{{ old('nis',$s->nis ?? '') }}" class="w-full rounded border px-3 py-2" required>
    @error('nis') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror
  </div>
  <div>
    <label class="block text-sm mb-1">Nama</label>
    <input name="nama" value="{{ old('nama',$s->nama ?? '') }}" class="w-full rounded border px-3 py-2" required>
    @error('nama') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror
  </div>
  <div>
    <label class="block text-sm mb-1">Kelas</label>
    <input name="kelas" value="{{ old('kelas',$s->kelas ?? '') }}" class="w-full rounded border px-3 py-2">
    @error('kelas') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror
  </div>

  <div>
    <label class="block text-sm mb-1">Disiplin (0-100)</label>
    <input type="number" min="0" max="100" name="disiplin" value="{{ old('disiplin',$s->disiplin ?? '') }}" class="w-full rounded border px-3 py-2" required>
    @error('disiplin') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror
  </div>
  <div>
    <label class="block text-sm mb-1">Sikap (0-100)</label>
    <input type="number" min="0" max="100" name="sikap" value="{{ old('sikap',$s->sikap ?? '') }}" class="w-full rounded border px-3 py-2" required>
    @error('sikap') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror
  </div>
  <div>
    <label class="block text-sm mb-1">Nilai Rapor (0-100)</label>
    <input type="number" min="0" max="100" name="nilai_rapor" value="{{ old('nilai_rapor',$s->nilai_rapor ?? '') }}" class="w-full rounded border px-3 py-2" required>
    @error('nilai_rapor') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror
  </div>
</div>
<div>
    <label class="block text-sm mb-1">UCOK</label>
    <input name="nis" value="{{ old('nis',$s->nis ?? '') }}" class="w-full rounded border px-3 py-2" required>
    @error('nis') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror
  </div>
  <div>
    <label class="block text-sm mb-1">Nama</label>
    <input name="nama" value="{{ old('nama',$s->nama ?? '') }}" class="w-full rounded border px-3 py-2" required>
    @error('nama') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror
  </div>
  <div>
    <label class="block text-sm mb-1">Kelas</label>
    <input name="kelas" value="{{ old('kelas',$s->kelas ?? '') }}" class="w-full rounded border px-3 py-2">
    @error('kelas') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror
  </div>

  <div>
    <label class="block text-sm mb-1">Disiplin (0-100)</label>
    <input type="number" min="0" max="100" name="disiplin" value="{{ old('disiplin',$s->disiplin ?? '') }}" class="w-full rounded border px-3 py-2" required>
    @error('disiplin') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror
  </div>
  <div>
    <label class="block text-sm mb-1">Sikap (0-100)</label>
    <input type="number" min="0" max="100" name="sikap" value="{{ old('sikap',$s->sikap ?? '') }}" class="w-full rounded border px-3 py-2" required>
    @error('sikap') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror
  </div>
  <div>
    <label class="block text-sm mb-1">Nilai Rapor (0-100)</label>
    <input type="number" min="0" max="100" name="nilai_rapor" value="{{ old('nilai_rapor',$s->nilai_rapor ?? '') }}" class="w-full rounded border px-3 py-2" required>
    @error('nilai_rapor') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror
  </div>
</div>
