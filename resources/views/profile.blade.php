@extends('Layout.app')
@section('title', 'Profile')
@section('content')

<div class="min-h-screen bg-gray-50 p-6 pt-20">
    <div class="max-w-2xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Profile</h1>
            <div class="w-20 h-1 bg-purple-600"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Name</label>
                        <p class="text-lg text-gray-800">{{ $nama ?? 'User' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
                        <p class="text-lg text-gray-800">{{ $nama ? $nama . '@gmail.com' : 'User' }}</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Phone Number</label>
                        <p class="text-lg text-gray-800">082139494165</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Address</label>
                        <p class="text-lg text-gray-800">Provinsi Jawa Timur, Kabupaten Jember, Kecamatan Ambulu,</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                <button class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                    Edit Profile
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
