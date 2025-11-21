@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-sm p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Dashboard</h1>
        <p class="text-lg text-gray-600 mb-6">Selamat datang, <strong>{{ auth()->user()->name }}</strong>!</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-indigo-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-indigo-900 mb-2">Informasi Akun</h3>
                <div class="space-y-2 text-sm text-gray-700">
                    <p><span class="font-medium">Username:</span> {{ auth()->user()->username }}</p>
                    <p><span class="font-medium">Email:</span> {{ auth()->user()->email }}</p>
                    <p><span class="font-medium">Role:</span> 
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ auth()->user()->role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                            {{ strtoupper(auth()->user()->role) }}
                        </span>
                    </p>
                </div>
            </div>
            
            <div class="bg-purple-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-purple-900 mb-2">Menu Cepat</h3>
                <div class="space-y-2">
                    <a href="{{ route('products.index') }}" class="block text-sm text-purple-700 hover:text-purple-900 hover:underline">
                        → Lihat Produk
                    </a>
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.products.index') }}" class="block text-sm text-purple-700 hover:text-purple-900 hover:underline">
                            → Kelola Produk
                        </a>
                        <a href="{{ route('admin.products.create') }}" class="block text-sm text-purple-700 hover:text-purple-900 hover:underline">
                            → Tambah Produk Baru
                        </a>
                    @endif
                </div>
            </div>
        </div>
        
        @if(auth()->user()->role === 'admin')
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <p class="text-sm text-yellow-800">
                    <strong>Administrator:</strong> Anda memiliki akses penuh untuk mengelola semua produk.
                </p>
            </div>
        @else
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-sm text-blue-800">
                    <strong>User:</strong> Anda dapat melihat daftar produk yang tersedia.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection
