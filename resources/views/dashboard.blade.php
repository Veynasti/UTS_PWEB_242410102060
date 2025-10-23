@extends('Layout.app')
@section('title', 'dashboard')
@section('content')
<div class="min-h-screen p-10">
    <h1 class="text-2xl font-bold bg-linear-to-br from-purple-600 to-indigo-700 bg-clip-text text-transparent mb-6">
        Selamat Datang, {{ $nama ?? 'Pengguna' }}!
    </h1>

    <h2 class="text-2xl font-bold mb-6">Albums</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-6">

        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:scale-105 transform transition duration-300">
            <img src="{{ asset('images/SOS Album.jpeg') }}" alt="Sza" class="w-full h-48 object-cover">
            <div class="p-3 flex items-start justify-between">
                <div class="flex-1">
                    <h3 class="text-md font-semibold bg-linear-to-r from-purple-600 to-indigo-700 bg-clip-text text-transparent">Good Days</h3>
                    <p class="text-sm text-gray-500">Sza</p>
                </div>
                <button class="bg-green-500 text-white rounded-full p-2 shadow-lg ml-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:scale-105 transform transition duration-300">
            <img src="{{ asset('images/STAND HERE ALONE _ Rock from Bandung, ID.jpeg') }}" alt="SHA" class="w-full h-48 object-cover">
            <div class="p-3 flex items-start justify-between">
                <div class="flex-1">
                    <h3 class="text-md font-semibold bg-linear-to-r from-purple-600 to-indigo-700 bg-clip-text text-transparent">Introvert</h3>
                    <p class="text-sm text-gray-500">Sha</p>
                </div>
                <button class="bg-green-500 text-white rounded-full p-2 shadow-lg ml-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:scale-105 transform transition duration-300">
            <img src="{{ asset('images/Tulus - Baru.jpeg') }}" alt="Tulus" class="w-full h-48 object-cover">
            <div class="p-3 flex items-start justify-between">
                <div class="flex-1">
                    <h3 class="text-md font-semibold bg-linear-to-r from-purple-600 to-indigo-700 bg-clip-text text-transparent">Monolog</h3>
                    <p class="text-sm text-gray-500">Tulus</p>
                </div>
                <button class="bg-green-500 text-white rounded-full p-2 shadow-lg ml-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:scale-105 transform transition duration-300">
            <img src="{{ asset('images/garam dan madu - sakit dadaku ( album).jpeg') }}" alt="Tenxi" class="w-full h-48 object-cover">
            <div class="p-3 flex items-start justify-between">
                <div class="flex-1">
                    <h3 class="text-md font-semibold bg-linear-to-r from-purple-600 to-indigo-700 bg-clip-text text-transparent">Mejikuhibiniu</h3>
                    <p class="text-sm text-gray-500">Tenxi X Naykilla X Jemsi</p>
                </div>
                <button class="bg-green-500 text-white rounded-full p-2 shadow-lg ml-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:scale-105 transform transition duration-300">
            <img src="{{ asset('images/Baskara Putra _ Hindia.jpeg') }}" alt="Hindia" class="w-full h-48 object-cover">
            <div class="p-3 flex items-start justify-between">
                <div class="flex-1">
                    <h3 class="text-md font-semibold bg-linear-to-r from-purple-600 to-indigo-700 bg-clip-text text-transparent">Tarot</h3>
                    <p class="text-sm text-gray-500">Hindia</p>
                </div>
                <button class="bg-green-500 text-white rounded-full p-2 shadow-lg ml-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:scale-105 transform transition duration-300">
            <img src="{{ asset('images/song cover.jpeg') }}" alt="The 1975" class="w-full h-48 object-cover">
            <div class="p-3 flex items-start justify-between">
                <div class="flex-1">
                    <h3 class="text-md font-semibold bg-linear-to-r from-purple-600 to-indigo-700 bg-clip-text text-transparent">About You</h3>
                    <p class="text-sm text-gray-500">The 1975</p>
                </div>
                <button class="bg-green-500 text-white rounded-full p-2 shadow-lg ml-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:scale-105 transform transition duration-300">
            <img src="{{ asset('images/garam dan madu - sakit dadaku ( album).jpeg') }}" alt="tenxi" class="w-full h-48 object-cover">
            <div class="p-3 flex items-start justify-between">
                <div class="flex-1">
                    <h3 class="text-md font-semibold bg-linear-to-r from-purple-600 to-indigo-700 bg-clip-text text-transparent">Garam & Madu</h3>
                    <p class="text-sm text-gray-500">Tenxi X Naykilla X Jemsi</p>
                </div>
                <button class="bg-green-500 text-white rounded-full p-2 shadow-lg ml-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:scale-105 transform transition duration-300">
            <img src="{{ asset('images/_Love Me_ by Justin Bieber added to D playlist on Spotify.jpeg') }}" alt="Justin Bieber" class="w-full h-48 object-cover">
            <div class="p-3 flex items-start justify-between">
                <div class="flex-1">
                    <h3 class="text-md font-semibold bg-linear-to-r from-purple-600 to-indigo-700 bg-clip-text text-transparent">Favorite Girl</h3>
                    <p class="text-sm text-gray-500">Justin Bieber</p>
                </div>
                <button class="bg-green-500 text-white rounded-full p-2 shadow-lg ml-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:scale-105 transform transition duration-300">
            <img src="{{ asset('images/SZA - Saturn.jpeg') }}" alt="Sza" class="w-full h-48 object-cover">
            <div class="p-3 flex items-start justify-between">
                <div class="flex-1">
                    <h3 class="text-md font-semibold bg-linear-to-r from-purple-600 to-indigo-700 bg-clip-text text-transparent">Saturn</h3>
                    <p class="text-sm text-gray-500">Sza</p>
                </div>
                <button class="bg-green-500 text-white rounded-full p-2 shadow-lg ml-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:scale-105 transform transition duration-300">
            <img src="{{ asset('images/Akon_ Beautiful - reminds me of someone_ __Sylwia Zaremba__.jpeg') }}" alt="Akon" class="w-full h-48 object-cover">
            <div class="p-3  flex items-start justify-between">
                <div class="flex-1">
                    <h3 class="text-md font-semibold bg-linear-to-r from-purple-600 to-indigo-700 bg-clip-text text-transparent">Beautiful</h3>
                    <p class="text-sm text-gray-500">Akon</p>
                </div>
                <button class="bg-green-500 text-white rounded-full p-2 shadow-lg ml-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
