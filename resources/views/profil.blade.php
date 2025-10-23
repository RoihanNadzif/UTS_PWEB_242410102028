@extends('layout.app')

@section('title', 'Profile')

@section('content')
<div class="flex flex-col md:flex-row items-center justify-center gap-8 bg-[#1E2240]/90 text-white p-8 rounded-xl max-w-3xl mx-auto">
    <img src="{{ asset('asset/my.jpg') }}" alt="Foto Profile" class="w-48 h-48 rounded-full object-cover border-4 border-blue-400">

    <div>
        <h3 class="text-2xl font-semibold mb-2">{{ session('username') ?? 'Nama User' }}</h3>
        <p class="text-gray-300">Jabatan: Admin dan Pemilik Gym</p>
        <p class="mt-2 text-gray-300">Email: Roihannadzif22@gmail.com</p>
        <p class="text-gray-300">No HP: 0812-5957-7179</p>
    </div>
</div>
@endsection
