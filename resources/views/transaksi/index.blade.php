@extends('layouts.pos')

@section('title', 'Detail Penjualan')
@section('subtitle', 'Riwayat transaksi penjualan')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <p class="text-sm font-medium text-gray-500 mb-1">Total Transaksi</p>
        <h3 class="text-2xl font-bold text-gray-800">{{ $totalTransaksi ?? 0 }}</h3>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <p class="text-sm font-medium text-gray-500 mb-1">Total Pendapatan</p>
        <h3 class="text-2xl font-bold text-green-500">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</h3>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <p class="text-sm font-medium text-gray-500 mb-1">Rata-rata/Transaksi</p>
        <h3 class="text-2xl font-bold text-blue-600">Rp {{ number_format($rataRata ?? 0, 0, ',', '.') }}</h3>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Transaksi</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal & Waktu</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kasir</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Item</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Harga</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($transactions as $trx)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">TRX-{{ str_pad($trx->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $trx->user->name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $trx->total_item }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada transaksi</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    @if(isset($transactions) && $transactions->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $transactions->links() }}
    </div>
    @endif
</div>
@endsection
