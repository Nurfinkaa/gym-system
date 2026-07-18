@php $member = $member ?? null; @endphp

<div class="grid grid-cols-1 gap-4 md:grid-cols-2">

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-600">Nama Lengkap</label>
        <input type="text" name="nama" value="{{ old('nama', $member->nama ?? '') }}"
               class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
        @error('nama') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-600">Email</label>
        <input type="email" name="email" value="{{ old('email', $member->email ?? '') }}"
               class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
        @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-600">No. HP</label>
        <input type="text" name="no_hp" value="{{ old('no_hp', $member->no_hp ?? '') }}"
               class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
        @error('no_hp') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-600">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            <option value="L" @selected(old('jenis_kelamin', $member->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $member->jenis_kelamin ?? '') === 'P')>Perempuan</option>
        </select>
        @error('jenis_kelamin') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium text-slate-600">Alamat</label>
        <textarea name="alamat" rows="2"
                  class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('alamat', $member->alamat ?? '') }}</textarea>
        @error('alamat') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-600">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($member->tanggal_lahir ?? null)->format('Y-m-d')) }}"
               class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
        @error('tanggal_lahir') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-600">Jenis Membership</label>
        <select name="jenis_membership" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            @foreach (['harian', 'bulanan', 'tahunan'] as $jenis)
                <option value="{{ $jenis }}" @selected(old('jenis_membership', $member->jenis_membership ?? 'bulanan') === $jenis)>
                    {{ ucfirst($jenis) }}
                </option>
            @endforeach
        </select>
        @error('jenis_membership') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-600">Tanggal Daftar</label>
        <input type="date" name="tanggal_daftar" value="{{ old('tanggal_daftar', optional($member->tanggal_daftar ?? now())->format('Y-m-d')) }}"
               class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
        @error('tanggal_daftar') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-600">Tanggal Expired</label>
        <input type="date" name="tanggal_expired" value="{{ old('tanggal_expired', optional($member->tanggal_expired ?? null)->format('Y-m-d')) }}"
               class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
        @error('tanggal_expired') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-600">Status</label>
        <select name="status" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            @foreach (['aktif', 'nonaktif', 'expired'] as $status)
                <option value="{{ $status }}" @selected(old('status', $member->status ?? 'aktif') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
        @error('status') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium text-slate-600">Foto (opsional)</label>
        <input type="file" name="foto" accept="image/*"
               class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-sm file:text-blue-600">
        @error('foto') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
    </div>

</div>

<div class="mt-6 flex justify-end gap-3">
    <a href="{{ route('member.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Batal</a>
    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Simpan</button>
</div>
