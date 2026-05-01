@extends('layouts.user')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-8">
        <div>
            <p class="text-gray-500 text-sm font-medium">Welcome Back</p>
            <h1 class="text-2xl font-bold text-gray-900">{{ auth()->user()->username ?? auth()->user()->name }}</h1> 
        </div>
        <div class="flex items-center gap-3">
            <button class="text-gray-400 hover:text-gray-600">
                <i class="fa-regular fa-sun text-xl"></i>
            </button>
            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm overflow-hidden">
    <!-- Logik: Jika ada gambar, tunjuk gambar. Jika tiada, tunjuk huruf -->
    @if(auth()->user()->profile_image)
        <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="Profile" class="w-full h-full object-cover">
    @else
        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
    @endif
</div>
        </div>
    </div>

    <h2 class="text-sm font-bold text-gray-900 mb-4">Quick Actions</h2>
    <div class="grid grid-cols-4 gap-3 mb-8">
        
        <a href="/lockers" class="bg-white p-3 rounded-2xl shadow-sm border border-gray-50 flex flex-col items-center justify-center hover:bg-gray-50 transition">
            <div class="w-10 h-10 rounded-xl bg-blue-500 text-white flex items-center justify-center mb-2 shadow-sm">
                <i class="fa-solid fa-lock"></i>
            </div>
            <span class="text-[9px] font-bold text-center text-gray-700 leading-tight">Book<br>Locker</span>
        </a>

        <a href="#" class="bg-white p-3 rounded-2xl shadow-sm border border-gray-50 flex flex-col items-center justify-center hover:bg-gray-50 transition">
            <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center mb-2 shadow-sm">
                <i class="fa-regular fa-clock"></i>
            </div>
            <span class="text-[9px] font-bold text-center text-gray-700 leading-tight">Extend<br>Time</span>
        </a>

        <a href="#" class="bg-white p-3 rounded-2xl shadow-sm border border-gray-50 flex flex-col items-center justify-center hover:bg-gray-50 transition">
            <div class="w-10 h-10 rounded-xl bg-red-500 text-white flex items-center justify-center mb-2 shadow-sm">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <span class="text-[9px] font-bold text-center text-gray-700 leading-tight">Report<br>Issue</span>
        </a>

        <a href="#" class="bg-white p-3 rounded-2xl shadow-sm border border-gray-50 flex flex-col items-center justify-center hover:bg-gray-50 transition">
            <div class="w-10 h-10 rounded-xl bg-yellow-500 text-white flex items-center justify-center mb-2 shadow-sm">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <span class="text-[9px] font-bold text-center text-gray-700 leading-tight">Receipt</span>
        </a>

    </div>

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-sm font-bold text-gray-900">Available Lockers</h2>
        <a href="#" class="text-xs font-bold text-blue-500 hover:text-blue-700">View All <i class="fa-solid fa-chevron-right text-[10px] ml-1"></i></a>
    </div>
    
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-50 mb-4 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <i class="fa-solid fa-box text-xl"></i>
            </div>
            <div>
                <p class="font-bold text-gray-900">Small Locker</p>
                <p class="text-xs text-gray-500 font-medium">8 / 12 Available</p>
            </div>
        </div>
        <button class="px-4 py-2 bg-gray-50 hover:bg-gray-100 rounded-xl text-xs font-bold text-gray-700 transition">Book</button>
    </div>

</div>
@endsection