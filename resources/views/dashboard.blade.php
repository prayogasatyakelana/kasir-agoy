@extends('layouts.pos')

@section('title', 'Dashboard Utama')
@section('subtitle', 'Ringkasan performa bisnis Anda hari ini')

@section('content')
<!-- Welcome Banner -->
<div class="relative bg-gradient-to-r from-[#0b1121] via-indigo-950 to-[#1e1b4b] rounded-[24px] p-8 sm:p-10 mb-10 overflow-hidden shadow-[0_20px_40px_-15px_rgba(79,70,229,0.3)] border border-indigo-900/50 group">
    <!-- Decorative background elements -->
    <div class="absolute top-0 right-0 -mt-10 -mr-10 w-72 h-72 bg-indigo-600 rounded-full blur-[100px] opacity-40 mix-blend-screen pointer-events-none group-hover:opacity-60 transition-opacity duration-1000"></div>
    <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-72 h-72 bg-blue-600 rounded-full blur-[100px] opacity-30 mix-blend-screen pointer-events-none group-hover:opacity-50 transition-opacity duration-1000"></div>
    
    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between">
        <div class="mb-8 md:mb-0 md:w-2/3 pr-0 md:pr-8">
            <div class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-500/20 border border-indigo-500/30 text-indigo-300 text-xs font-bold uppercase tracking-widest mb-5 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-indigo-400 mr-2 animate-pulse"></span>
                AgoyPOS v2.0
            </div>
            <h1 class="text-3xl sm:text-[40px] leading-tight font-extrabold text-white mb-4 font-outfit tracking-tight drop-shadow-md">
                Selamat Datang kembali, <br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-sky-400">{{ Auth::user()->name }}! 👋</span>
            </h1>
            <p class="text-indigo-200 text-base sm:text-lg mb-8 max-w-xl leading-relaxed font-medium">Kelola produk, pantau transaksi, dan lihat perkembangan bisnis Anda secara instan dengan sistem manajemen tercanggih.</p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('kasir.index') }}" class="px-7 py-3.5 bg-white text-indigo-900 font-bold rounded-xl shadow-[0_0_20px_rgba(255,255,255,0.3)] hover:shadow-[0_0_25px_rgba(255,255,255,0.5)] hover:-translate-y-1 hover:bg-indigo-50 transition-all duration-300 font-outfit flex items-center">
                    <svg class="w-5 h-5 mr-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Buka Kasir Sekarang
                </a>
                @if(Auth::user()->role === 'admin')
                <a href="{{ route('products.index') }}" class="px-7 py-3.5 bg-indigo-800/40 text-indigo-100 font-semibold rounded-xl border border-indigo-500/30 hover:bg-indigo-700/60 hover:text-white transition-all duration-300 backdrop-blur-md flex items-center">
                    Cek Stok Produk
                </a>
                @endif
            </div>
        </div>
        
        <!-- The Generated 3D Image -->
        <div class="md:w-1/3 flex justify-center md:justify-end relative">
            <div class="absolute inset-0 bg-indigo-500/20 blur-[50px] rounded-full"></div>
            <img src="{{ asset('images/dashboard_banner.png') }}" alt="3D Dashboard Illustration" class="relative z-10 w-56 sm:w-72 h-auto object-contain drop-shadow-[0_30px_30px_rgba(0,0,0,0.5)] animate-[bounce_5s_ease-in-out_infinite] hover:scale-110 transition-transform duration-700">
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <!-- Total Pendapatan -->
    <div class="bg-white rounded-2xl shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-slate-100 p-6 flex flex-col justify-between hover:shadow-[0_8px_30px_-4px_rgba(79,70,229,0.15)] hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-all"></div>
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-emerald-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
        <div>
            <h3 class="text-[28px] font-black text-slate-800 font-outfit mb-1">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</h3>
            <p class="text-sm font-bold text-slate-500 tracking-wide uppercase">Total Pendapatan</p>
        </div>
    </div>

    <!-- Total Produk -->
    <div class="bg-white rounded-2xl shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-slate-100 p-6 flex flex-col justify-between hover:shadow-[0_8px_30px_-4px_rgba(79,70,229,0.15)] hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 transition-all"></div>
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
        </div>
        <div>
            <h3 class="text-[28px] font-black text-slate-800 font-outfit mb-1">{{ $totalProduk ?? 0 }}</h3>
            <p class="text-sm font-bold text-slate-500 tracking-wide uppercase">Total Produk</p>
        </div>
    </div>

    <!-- Total Transaksi -->
    <div class="bg-white rounded-2xl shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-slate-100 p-6 flex flex-col justify-between hover:shadow-[0_8px_30px_-4px_rgba(79,70,229,0.15)] hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-500/10 rounded-full blur-2xl group-hover:bg-purple-500/20 transition-all"></div>
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-purple-400 to-purple-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-purple-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
        </div>
        <div>
            <h3 class="text-[28px] font-black text-slate-800 font-outfit mb-1">{{ $totalTransaksi ?? 0 }}</h3>
            <p class="text-sm font-bold text-slate-500 tracking-wide uppercase">Total Transaksi</p>
        </div>
    </div>

    <!-- Total Petugas -->
    <div class="bg-white rounded-2xl shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-slate-100 p-6 flex flex-col justify-between hover:shadow-[0_8px_30px_-4px_rgba(79,70,229,0.15)] hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-orange-500/10 rounded-full blur-2xl group-hover:bg-orange-500/20 transition-all"></div>
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-orange-400 to-rose-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-orange-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
        </div>
        <div>
            <h3 class="text-[28px] font-black text-slate-800 font-outfit mb-1">{{ $totalPetugas ?? 0 }}</h3>
            <p class="text-sm font-bold text-slate-500 tracking-wide uppercase">Total Petugas</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Transaksi Terakhir -->
    <div class="bg-white rounded-2xl shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-slate-100 p-7">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-slate-800 font-outfit">Transaksi Terakhir</h3>
            <a href="{{ route('transaksi.index') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800 transition-colors">Lihat Semua</a>
        </div>
        <div class="text-slate-500">
            @if(isset($transaksiTerakhir) && $transaksiTerakhir->count() > 0)
                <ul class="space-y-4">
                    @foreach($transaksiTerakhir as $trx)
                    <li class="flex justify-between items-center py-3 border-b border-slate-50 last:border-0 hover:bg-slate-50/50 rounded-lg transition-colors px-2 -mx-2">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold mr-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800">TRX-{{ str_pad($trx->id, 4, '0', STR_PAD_LEFT) }}</p>
                                <p class="text-xs text-slate-400">{{ $trx->created_at->diffForHumans() ?? 'Baru saja' }}</p>
                            </div>
                        </div>
                        <span class="font-black text-slate-800 bg-slate-100 px-3 py-1.5 rounded-lg text-sm">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</span>
                    </li>
                    @endforeach
                </ul>
            @else
                <div class="flex flex-col items-center justify-center py-8">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center text-slate-300 mb-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                    </div>
                    <p class="font-medium">Belum ada transaksi</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Stok Menipis -->
    <div class="bg-white rounded-2xl shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-slate-100 p-7">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-slate-800 font-outfit">Stok Menipis</h3>
            <span class="bg-rose-100 text-rose-600 text-xs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Perhatian</span>
        </div>
        <div class="text-slate-500">
            @if(isset($stokMenipis) && $stokMenipis->count() > 0)
                <ul class="space-y-4">
                    @foreach($stokMenipis as $item)
                    <li class="flex justify-between items-center py-3 border-b border-slate-50 last:border-0 hover:bg-slate-50/50 rounded-lg transition-colors px-2 -mx-2">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-lg bg-rose-50 text-rose-500 flex items-center justify-center font-bold mr-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800">{{ $item->nama_produk }}</p>
                                <p class="text-xs text-slate-400">Tersisa {{ $item->stok }} unit</p>
                            </div>
                        </div>
                        <span class="font-black text-rose-600 bg-rose-50 px-3 py-1.5 rounded-lg text-sm">{{ $item->stok }} unit</span>
                    </li>
                    @endforeach
                </ul>
            @else
                <div class="flex flex-col items-center justify-center py-8">
                    <div class="w-16 h-16 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-400 mb-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <p class="font-medium text-emerald-600">Semua stok produk aman</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
