@extends('layout.guest')

@section('content')

<div class="text-center space-y-4 bg-white/75">
    <h2 class="text-black text-4xl font-bold ">Login To Website</h2>

    @if(session('error'))
        <div class="bg-red-600/70 inline-block px-4 py-2 rounded">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="bg-green-600/70 inline-block px-4 py-2 rounded">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('login.proses') }}" class="mt-6 flex flex-col gap-4 w-80 mx-auto">
        @csrf
        <input type="text" name="username" placeholder="Username" class="px-4 py-2 rounded text-black" />
        <input type="password" name="password" placeholder="Password" class="px-4 py-2 rounded text-black" />
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 py-2 rounded font-semibold">Login</button>
    </form>
</div>
@endsection
