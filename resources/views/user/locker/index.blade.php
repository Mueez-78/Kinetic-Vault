@extends('layouts.user')

@section('content')
<!-- Tambah pb-24 supaya content tak tertutup dengan bottom navbar -->
<div class="p-6 pb-24 bg-[#F8FAFC] min-h-screen font-sans">
    
    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Find Lockers</h1>
        
        <!-- Gambar Profil Dinamik -->
        <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm shadow-sm overflow-hidden border border-blue-200">
            @if(auth()->check() && auth()->user()->profile_image)
                <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="Profile" class="w-full h-full object-cover">
            @else
                {{ strtoupper(substr(auth()->user()->username ?? auth()->user()->name ?? 'US', 0, 2)) }}
            @endif
        </div>
    </div>

    <!-- SEARCH & FILTER BAR -->
    <div class="flex gap-3 mb-6">
        <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
            </div>
            <input type="text" placeholder="Search Locker..." class="w-full pl-11 pr-4 py-3.5 bg-white border border-gray-200 rounded-xl shadow-sm focus:outline-none focus:border-[#2F65FF] focus:ring-1 focus:ring-[#2F65FF] text-sm">
        </div>
        <button class="w-12 h-[50px] bg-white border-2 border-[#2F65FF] text-[#2F65FF] rounded-xl flex items-center justify-center shadow-sm hover:bg-blue-50 transition">
            <i class="fa-solid fa-filter"></i>
        </button>
    </div>

    <!-- SIZE PILLS -->
    <div class="flex gap-2 overflow-x-auto pb-2 mb-4 scrollbar-hide">
        <button class="whitespace-nowrap px-5 py-2 bg-[#2F65FF] text-white text-sm font-bold rounded-full shadow-sm">All Sizes</button>
        <button class="whitespace-nowrap px-5 py-2 bg-white text-gray-600 text-sm font-bold rounded-full shadow-sm border border-gray-100 hover:bg-gray-50 transition">Small</button>
        <button class="whitespace-nowrap px-5 py-2 bg-white text-gray-600 text-sm font-bold rounded-full shadow-sm border border-gray-100 hover:bg-gray-50 transition">Medium</button>
        <button class="whitespace-nowrap px-5 py-2 bg-white text-gray-600 text-sm font-bold rounded-full shadow-sm border border-gray-100 hover:bg-gray-50 transition">Large</button>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="grid grid-cols-3 gap-3 mb-6">
        <div class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-center">
            <span class="text-xl font-bold text-gray-900">6</span>
            <span class="text-[10px] text-blue-500 font-medium">Available</span>
        </div>
        <div class="bg-red-50 p-3 rounded-xl shadow-sm border border-red-100 flex flex-col justify-center">
            <span class="text-xl font-bold text-red-500">2</span>
            <span class="text-[10px] text-blue-500 font-medium">Available</span>
        </div>
        <div class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-center">
            <span class="text-xl font-bold text-gray-900">1</span>
            <span class="text-[10px] text-blue-500 font-medium">Maintenance</span>
        </div>
    </div>

    <!-- LOCKER LIST TITLE -->
    <p class="text-sm text-gray-500 mb-4 font-medium">9 Lockers Found</p>

    <!-- LOCKER GRID -->
    <div class="grid grid-cols-2 gap-4">
        
        <!-- CARD 1: OCCUPIED -->
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
            <div class="flex justify-between items-start mb-3">
                <div class="w-8 h-8 rounded-xl bg-teal-500 text-white flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-lock text-sm"></i>
                </div>
                <span class="px-2.5 py-1 bg-gray-200 text-gray-600 text-[10px] font-bold rounded-full">Occupied</span>
            </div>
            <h3 class="font-bold text-gray-900 text-lg">#A-102</h3>
            <div class="flex items-center gap-1.5 mt-1 mb-3">
                <i class="fa-solid fa-location-dot text-gray-300 text-[10px]"></i>
                <p class="text-[10px] text-gray-400 truncate">Level 1, Quill Mall</p>
            </div>
            <hr class="border-gray-100 mb-3">
            <div class="flex justify-between items-center mt-auto">
                <span class="px-2 py-1 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-md">Small</span>
                <p class="text-gray-900"><span class="font-bold text-sm">RM3</span><span class="text-[10px] text-gray-500">/hr</span></p>
            </div>
        </div>

        <!-- CARD 2: AVAILABLE -->
        <a href="/booking" class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex flex-col hover:border-[#2F65FF] hover:shadow-md transition cursor-pointer">
            <div class="flex justify-between items-start mb-3">
                <div class="w-8 h-8 rounded-xl bg-[#2F65FF] text-white flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-lock text-sm"></i>
                </div>
                <span class="text-gray-400 text-[10px] font-medium mt-1">Available</span>
            </div>
            <h3 class="font-bold text-gray-900 text-lg">#A-102</h3>
            <div class="flex items-center gap-1.5 mt-1 mb-3">
                <i class="fa-solid fa-location-dot text-gray-300 text-[10px]"></i>
                <p class="text-[10px] text-gray-400 truncate">Level 1, Quill Mall</p>
            </div>
            <hr class="border-gray-100 mb-3">
            <div class="flex justify-between items-center mt-auto">
                <span class="px-2 py-1 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-md">Small</span>
                <p class="text-gray-900"><span class="font-bold text-sm">RM3</span><span class="text-[10px] text-gray-500">/hr</span></p>
            </div>
        </a>

        <!-- CARD 3: MAINTENANCE -->
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex flex-col opacity-80">
            <div class="flex justify-between items-start mb-3">
                <div class="w-8 h-8 rounded-xl bg-red-400 text-white flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-wrench text-sm"></i>
                </div>
                <span class="px-2.5 py-1 bg-red-100 text-red-500 text-[10px] font-bold rounded-full">Maintenance</span>
            </div>
            <h3 class="font-bold text-gray-900 text-lg">#C-112</h3>
            <div class="flex items-center gap-1.5 mt-1 mb-3">
                <i class="fa-solid fa-location-dot text-gray-300 text-[10px]"></i>
                <p class="text-[10px] text-gray-400 truncate">Level 1, Quill Mall</p>
            </div>
            <hr class="border-gray-100 mb-3">
            <div class="flex justify-between items-center mt-auto">
                <span class="px-2 py-1 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-md">Large</span>
                <p class="text-gray-900"><span class="font-bold text-sm">RM5</span><span class="text-[10px] text-gray-500">/hr</span></p>
            </div>
        </div>

    </div>
</div>

<!-- Gaya tambahan untuk menyembunyikan scrollbar pada pill menu -->
<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
@endsection