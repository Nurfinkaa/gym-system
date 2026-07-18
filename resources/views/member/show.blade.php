@extends('layouts.app')

@section('title', 'Detail Member')
@section('page-title', 'Detail Member')
@section('breadcrumb', 'Member / Detail')

@section('content')
    <div class="mx-auto max-w-2xl rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
        <div class="mb-6 flex items-center gap-4">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($member->nama) }}&background=2563EB&color=fff"
                 class="h-16 w-16 rounded-full" alt="{{ $member->nama }}">
            <div>
                <h2 class="text-lg font-semibold text-slate-800">{{ $member->nama }}</h2>
                <p class="font-mono text-xs text-slate-400">{{ $member->kode_member }}</p>
                <span class="mt-1 inline-block rounded-full px-2.5 py-0.5 text-xs font-medium capitalize {{ $member->status_badge }}">
                    {{ $member->status }}
                </span>
            </div>
        </div>

        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <dt class="text-xs uppercase text-slate-400">Email</dt>
                <dd class="text-sm text-slate-700">{{ $member->email ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase text-slate-400">No. HP</dt>
                <dd class="text-sm text-slate-700">{{ $member->no_hp }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase text-slate-400">Jenis Kelamin</dt>
                <dd class="text-sm text-slate-700">{{ $member->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase text-slate-400">Tanggal Lahir</dt>
                <dd class="text-sm text-slate-700">{{ optional($member->tanggal_lahir)->translatedFormat('d M Y') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase text-slate-400">Jenis Membership</dt>
                <dd class="text-sm capitalize text-slate-700">{{ $member->jenis_membership }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase text-slate-400">Berlaku Hingga</dt>
                <dd class="text-sm text-slate-700">{{ optional($member->tanggal_expired)->translatedFormat('d M Y') ?? '-' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs uppercase text-slate-400">Alamat</dt>
                <dd class="text-sm text-slate-700">{{ $member->alamat ?? '-' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('member.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Kembali</a>
            <a href="{{ route('member.edit', $member) }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Edit</a>
        </div>
    </div>
@endsection
