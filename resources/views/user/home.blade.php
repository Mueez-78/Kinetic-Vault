@extends('layouts.user')

@section('content')
<!-- Import Font 'Inter' supaya seragam dengan halaman lain -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
</style>

<div class="bg-[#F8FAFC] min-h-screen pb-24" style="font-family: 'Inter', sans-serif;">
    
    <!-- HEADER (Background Putih Penuh & Border Bawah) -->
    <div class="bg-white px-6 py-4 flex justify-between items-center border-b border-gray-100 shadow-sm">
        <div>
            <p class="text-gray-500 text-[11px] font-bold uppercase tracking-wider mb-0.5">Welcome Back</p>
            <h1 class="text-xl font-bold text-gray-900 tracking-tight">{{ auth()->user()->username ?? auth()->user()->name }}</h1> 
        </div>
        <div class="flex items-center gap-4">
            <!-- Icon Sun (Boleh dibuang kalau tak perlukan Dark Mode) -->
            <button class="text-gray-400 hover:text-gray-600 transition">
                <i class="fa-regular fa-sun text-lg"></i>
            </button>
            
            <!-- Gambar Profil Dinamik -->
            <div class="w-9 h-9 rounded-full bg-blue-100 text-[#2F65FF] flex items-center justify-center font-bold text-xs shadow-sm overflow-hidden border border-blue-200">
                @if(auth()->check() && auth()->user()->profile_image)
                    <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="Profile" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr(auth()->user()->username ?? auth()->user()->name ?? 'US', 0, 2)) }}
                @endif
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT PADDING -->
    <div class="p-6">
        
        <h2 class="text-[13px] font-bold text-gray-900 mb-4 px-1">Quick Actions</h2>
        
        <div class="grid grid-cols-4 gap-3 mb-8">
            <!-- Action 1: Book Locker -->
            <a href="/lockers" class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center hover:border-[#2F65FF] hover:shadow-md transition">
                <div class="w-10 h-10 rounded-xl bg-[#2F65FF] text-white flex items-center justify-center mb-2 shadow-sm">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <span class="text-[10px] font-bold text-center text-gray-700 leading-tight">Book<br>Locker</span>
            </a>

            <!-- Action 2: Extend Time -->
            <a href="#" class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center hover:border-emerald-500 hover:shadow-md transition">
                <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center mb-2 shadow-sm">
                    <i class="fa-regular fa-clock"></i>
                </div>
                <span class="text-[10px] font-bold text-center text-gray-700 leading-tight">Extend<br>Time</span>
            </a>

            <!-- Action 3: Report Issue -->
            <a href="/report" class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center hover:border-red-500 hover:shadow-md transition">
                <div class="w-10 h-10 rounded-xl bg-red-500 text-white flex items-center justify-center mb-2 shadow-sm">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <span class="text-[10px] font-bold text-center text-gray-700 leading-tight">Report<br>Issue</span>
            </a>

            <!-- Action 4: Receipt -->
            <a href="#" class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center hover:border-amber-500 hover:shadow-md transition">
                <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center mb-2 shadow-sm">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <span class="text-[10px] font-bold text-center text-gray-700 leading-tight">Receipt</span>
            </a>
        </div>

        <!-- Available Lockers Section -->
        <div class="flex justify-between items-center mb-4 px-1">
            <h2 class="text-[13px] font-bold text-gray-900">Available Lockers</h2>
            <a href="/lockers" class="text-[11px] font-bold text-[#2F65FF] hover:text-blue-700 transition">View All <i class="fa-solid fa-chevron-right text-[9px] ml-1"></i></a>
        </div>
        
        <!-- Small Locker Item -->
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 mb-4 flex items-center justify-between hover:shadow-md transition">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-[14px] bg-[#F4F7FF] text-[#2F65FF] flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-box text-lg"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-900 text-[14px]">Small Locker</p>
                    <p class="text-[11px] text-gray-500 font-medium mt-0.5">8 / 12 Available</p>
                </div>
            </div>
            <!-- Butang Book dipautkan terus ke halaman Find Lockers -->
            <a href="/lockers" class="px-4 py-2 bg-gray-50 border border-gray-100 hover:bg-[#2F65FF] hover:text-white hover:border-[#2F65FF] rounded-xl text-xs font-bold text-gray-700 transition shadow-sm">Book</a>
        </div>

    </div>
</div>
@endsection