@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Hero Section -->
    <div class="bg-white rounded-lg shadow-sm p-8 mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Selamat Datang di E-Commerce</h1>
        <p class="text-lg text-gray-600 mb-6">Platform belanja online terpercaya dengan berbagai produk berkualitas</p>

        @guest
            <div class="space-x-4">
                <a href="{{ route('login') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                    Login
                </a>
                <a href="{{ route('register') }}" class="inline-block bg-white text-indigo-600 border border-indigo-600 px-6 py-3 rounded-lg hover:bg-indigo-50 transition">
                    Register
                </a>
            </div>
        @endguest

        @auth
            <a href="{{ route('products.index') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                Lihat Produk
            </a>
        @endauth
    </div>

    <!-- Features -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="text-indigo-600 text-3xl mb-3">🛍️</div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Produk Berkualitas</h3>
            <p class="text-gray-600">Kami menyediakan berbagai produk berkualitas tinggi untuk kebutuhan Anda</p>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="text-indigo-600 text-3xl mb-3">🚚</div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Pengiriman Cepat</h3>
            <p class="text-gray-600">Pengiriman cepat dan aman ke seluruh Indonesia</p>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="text-indigo-600 text-3xl mb-3">💳</div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Pembayaran Mudah</h3>
            <p class="text-gray-600">Berbagai metode pembayaran yang mudah dan aman</p>
        </div>
    </div>
</div>
@endsection
