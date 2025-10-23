@extends('Layout.app')
@section('title', 'Pengelolaan')

@section('content')
<div class="p-10">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Lagu Favorit Saya</h1>
    <div class="w-67 h-1 bg-purple-600 my-3"></div>
    <p class="text-gray-600 mb-6">Dengarkan ulang musik kesukaanmu</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach ($lagufavorit as $lagu)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:scale-105 transform transition duration-300">
                <img src="{{ asset($lagu['foto']) }}" alt="{{ $lagu['judul'] }}" class="w-full h-48 object-cover">
                <div class="p-4 flex items-center justify-between">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-800">{{ $lagu['judul'] }}</h3>
                        <p class="text-sm text-gray-500">{{ $lagu['penyanyi'] }}</p>
                        <span class="inline-block mt-2 bg-green-100 text-green-700 text-xs font-medium px-2 py-1 rounded">
                            {{ $lagu['genre'] }}
                        </span>
                    </div>
                    <button class="bg-green-500 hover:bg-green-600 text-white rounded-full p-2 shadow-lg ml-3 shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
