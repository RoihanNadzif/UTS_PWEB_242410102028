@extends('layout.app')

@section('title', 'Dashboard')

@section('content')
<div class="text-center mt-12">
    <h2 class="text-4xl font-bold mb-8 drop-shadow-md">
        Selamat Datang Admin Sehat, {{ session('username') ?? 'Member' }}
    </h2>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-5xl mx-auto text-white text-lg font-semibold">
        <div class="backdrop-blur-md bg-black/40 rounded-2xl py-8">
            <p>Total Member</p>
            <p class="text-3xl font-bold mt-2">120</p>
        </div>
        <div class="backdrop-blur-md bg-black/40 rounded-2xl py-8">
            <p>Member Aktif</p>
            <p class="text-3xl font-bold mt-2">98</p>
        </div>
        <div class="backdrop-blur-md bg-black/40 rounded-2xl py-8">
            <p>Paket Tersedia</p>
            <p class="text-3xl font-bold mt-2">3</p>
        </div>
        <div class="backdrop-blur-md bg-black/40 rounded-2xl py-8">
            <p>Total Pemasukan</p>
            <p class="text-3xl font-bold mt-2">Rp 15.000.000</p>
        </div>
    </div>
</div>
@endsection
