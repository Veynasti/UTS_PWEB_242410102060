@extends('Layout.auth')
@section('title', 'login')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-linear-to-br from-purple-700 to-indigo-800">
    <div class="bg-white rounded-2xl shadow-2xl flex overflow-hidden w-[850px] max-w-full">
        <div class="w-1/2 bg-linear-to-br from-purple-600 to-indigo-700 flex flex-col justify-center items-center text-white p-10">
            <img src="{{ asset('images/headphone.png') }}" alt="headphone" class="w-64 mb-6">
            <h2 class="text-2xl font-bold mb-2">MY MUSIC</h2>
            <p class="text-sm text-purple-100">saatnya menikmati musik dengan santai</p>
        </div>

        <div class="w-1/2 p-10 flex flex-col justify-center">
            <h3 class="text-3xl font-semibold text-purple-700 mb-2">Hello!</h3>
            <p class="text-indigo-800 mb-6">Good Morning</p>

            <form action="{{ route('verifikasi') }}">
                <div class="mb-4">
                    <label for="username" class="block text-gray-700 text-sm font-medium mb-2">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="masukkan username"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-600 placeholder-gray-200">
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-gray-700 text-sm font-medium mb-2">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-600 placeholder-gray-200">
                </div>
                <button
                    type="submit"
                    class="w-full bg-purple-700 text-white py-2 rounded-md hover:bg-purple-800 transition duration-200">
                    Login
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
