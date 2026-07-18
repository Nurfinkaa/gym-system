@extends('layouts.app')

@section('title', 'Data Member')
@section('page-title', 'Data Member')
@section('breadcrumb', 'Member')

@section('content')

    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" class="flex flex-1 gap-2 sm:max-w-sm">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, kode, email, no HP..."
                   class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            <button class="rounded-lg bg-slate-100 px-3 py-2 text-sm text-slate-600 hover:bg-slate-200">
                <i data-lucide="search" class="h-4 w-4"></i>
            </button>
        </form>

        <a href="{{ route('member.create') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700">
            <i data-lucide="plus" class="h-4 w-4"></i> Tambah Member
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-slate-100">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-400">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Kontak</th>
                    <th class="px-4 py-3">Membership</th>
                    <th class="px-4 py-3">Expired</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse ($members as $member)
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $member->kode_member }}</td>
                        <td class="px-4 py-3 font-medium text-slate-700">{{ $member->nama }}</td>
                        <td class="px-4 py-3 text-slate-500">
                            <div>{{ $member->no_hp }}</div>
                            <div class="text-xs text-slate-400">{{ $member->email ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3 capitalize text-slate-500">{{ $member->jenis_membership }}</td>
                        <td class="px-4 py-3 text-slate-500">
                            {{ optional($member->tanggal_expired)->translatedFormat('d M Y') ?? '-' }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-medium capitalize {{ $member->status_badge }}">
                                {{ $member->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('member.show', $member) }}" class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </a>
                                <a href="{{ route('member.edit', $member) }}" class="rounded-lg p-2 text-blue-500 hover:bg-blue-50">
                                    <i data-lucide="pencil" class="h-4 w-4"></i>
                                </a>
                                <form method="POST" action="{{ route('member.destroy', $member) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus member {{ $member->nama }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg p-2 text-red-500 hover:bg-red-50">
                                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-sm text-slate-400">
                            Belum ada data member.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $members->links() }}
    </div>

@endsection
