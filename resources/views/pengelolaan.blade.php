@extends('layout.app')

@section('title', 'Pengelolaan')

@section('content')
<div class="max-w-3xl mx-auto bg-[#1E2240]/90 p-6 rounded-xl text-white">
    <h2 class="text-2xl font-bold mb-4">Data Member</h2>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-blue-600">
                <th class="p-3">Nama</th>
                <th class="p-3">Paket</th>
                <th class="p-3">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $member)
            <tr class="border-t border-gray-600 hover:bg-blue-700/30">
                <td class="p-3">{{ $member['nama'] }}</td>
                <td class="p-3">{{ $member['paket'] }}</td>
                <td class="p-3">{{ $member['status'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
