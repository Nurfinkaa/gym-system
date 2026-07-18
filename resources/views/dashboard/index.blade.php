@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')

    <div class="mb-6 rounded-2xl bg-gradient-to-r from-blue-600 to-blue-500 p-6 text-white shadow-md">
        <h2 class="text-xl font-semibold">Selamat Datang di Dashboard Admin</h2>
        <p class="mt-1 text-sm text-blue-50/90">
            Kelola member, pengunjung, transaksi, kelas, dan stok barang gym Anda dari satu tempat.
        </p>
    </div>

    {{-- STAT CARDS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 lg:grid-cols-6">
        @php
            $cards = [
                ['label' => 'Total Member', 'value' => $stats['total_member'], 'icon' => 'users', 'color' => 'text-blue-600 bg-blue-50'],
                ['label' => 'Pengunjung Hari Ini', 'value' => $stats['pengunjung_hari_ini'], 'icon' => 'user-check', 'color' => 'text-emerald-600 bg-emerald-50'],
                ['label' => 'Total Transaksi', 'value' => $stats['total_transaksi'], 'icon' => 'credit-card', 'color' => 'text-amber-600 bg-amber-50'],
                ['label' => 'Kelas Aktif', 'value' => $stats['kelas_aktif'], 'icon' => 'dumbbell', 'color' => 'text-violet-600 bg-violet-50'],
                ['label' => 'Total Stok', 'value' => $stats['total_stok'], 'icon' => 'package', 'color' => 'text-cyan-600 bg-cyan-50'],
                ['label' => 'Pendapatan Bulan Ini', 'value' => 'Rp ' . number_format($stats['pendapatan_bulan_ini'], 0, ',', '.'), 'icon' => 'wallet', 'color' => 'text-red-600 bg-red-50'],
            ];
        @endphp

        @foreach ($cards as $card)
            <div class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-100 transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="mb-3 grid h-10 w-10 place-items-center rounded-lg {{ $card['color'] }}">
                    <i data-lucide="{{ $card['icon'] }}" class="h-5 w-5"></i>
                </div>
                <p class="text-xl font-bold text-slate-800">{{ $card['value'] }}</p>
                <p class="text-xs text-slate-400">{{ $card['label'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- QUICK ACTIONS --}}
    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('member.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700">+ Tambah Member</a>
        <a href="#" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-emerald-700">+ Tambah Pengunjung</a>
        <a href="#" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-amber-600">+ Tambah Transaksi</a>
        <a href="#" class="rounded-lg bg-violet-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-violet-700">+ Tambah Kelas</a>
        <a href="#" class="rounded-lg bg-cyan-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-cyan-700">+ Tambah Barang</a>
        <a href="#" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-600 shadow-sm hover:bg-slate-50">Cetak Laporan</a>
    </div>

    {{-- CHARTS --}}
    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-100 lg:col-span-2">
            <h3 class="mb-3 text-sm font-semibold text-slate-700">Pendapatan per Bulan</h3>
            <canvas id="chartPendapatan" height="110"></canvas>
        </div>
        <div class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-100">
            <h3 class="mb-3 text-sm font-semibold text-slate-700">Member Baru per Bulan</h3>
            <canvas id="chartMemberBaru" height="110"></canvas>
        </div>
    </div>

    <div class="mt-4 rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-100">
        <h3 class="mb-3 text-sm font-semibold text-slate-700">Pengunjung Mingguan</h3>
        <canvas id="chartPengunjung" height="90"></canvas>
    </div>

    {{-- RECENT ACTIVITY --}}
    <div class="mt-6 overflow-x-auto rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-100">
        <h3 class="mb-3 text-sm font-semibold text-slate-700">Aktivitas Terbaru</h3>
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-slate-100 text-xs uppercase text-slate-400">
                    <th class="py-2 pr-4">Tanggal</th>
                    <th class="py-2 pr-4">Aktivitas</th>
                    <th class="py-2 pr-4">User</th>
                    <th class="py-2 pr-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <tr>
                    <td class="py-2 pr-4 text-slate-500">-</td>
                    <td class="py-2 pr-4 text-slate-500">Belum ada aktivitas (akan terisi setelah modul lain dibuat)</td>
                    <td class="py-2 pr-4 text-slate-500">-</td>
                    <td class="py-2 pr-4">
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-500">Info</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

@endsection

@push('scripts')
<script>
    const labels = @json($chartLabels);

    new Chart(document.getElementById('chartMemberBaru'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Member Baru',
                data: @json($memberBaruPerBulan),
                backgroundColor: '#2563EB',
                borderRadius: 6,
            }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    // Placeholder — diganti data asli setelah modul Transaksi & Pengunjung dibuat
    new Chart(document.getElementById('chartPendapatan'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{ label: 'Pendapatan', data: labels.map(() => 0), borderColor: '#2563EB', tension: 0.4, fill: true, backgroundColor: 'rgba(37,99,235,0.08)' }]
        },
        options: { plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('chartPengunjung'), {
        type: 'bar',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [{ label: 'Pengunjung', data: [0,0,0,0,0,0,0], backgroundColor: '#10B981', borderRadius: 6 }]
        },
        options: { plugins: { legend: { display: false } } }
    });
</script>
@endpush
