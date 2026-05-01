@extends('layouts.user')

@section('content')
<!-- Import Font 'Inter' untuk nampak sebijik macam rekaan asal -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
</style>

<div class="p-6 pb-24 bg-[#F9FAFB] min-h-screen" style="font-family: 'Inter', sans-serif;">
    
    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6 mt-2">
        <h1 class="text-xl font-bold text-gray-900 tracking-tight">Confirm Booking</h1>
        
        <!-- Gambar Profil Dinamik -->
        <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs shadow-sm overflow-hidden border border-blue-200">
            @if(auth()->check() && auth()->user()->profile_image)
                <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="Profile" class="w-full h-full object-cover">
            @else
                {{ strtoupper(substr(auth()->user()->username ?? auth()->user()->name ?? 'US', 0, 2)) }}
            @endif
        </div>
    </div>

    <!-- LOCKER DETAILS CARD -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-4">
        <div class="flex gap-4">
            <!-- Icon Lock Box -->
            <div class="flex flex-col items-center justify-start">
                <div class="w-12 h-12 bg-[#2F65FF] text-white rounded-[14px] flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-lock text-lg"></i>
                </div>
            </div>
            <!-- Details -->
            <div class="flex-1">
                <div class="flex justify-between items-start mb-1">
                    <h3 class="font-bold text-gray-900 text-[15px]">Locker #A-132</h3>
                    <span class="px-2.5 py-0.5 bg-gray-100 text-gray-500 text-[9px] font-bold rounded-full">Medium</span>
                </div>
                <div class="flex items-center gap-1.5 text-gray-400 mb-3">
                    <i class="fa-solid fa-location-dot text-[10px]"></i>
                    <p class="text-[11px]">Level 1, Quill Mall</p>
                </div>
                <div>
                    <p class="text-gray-900"><span class="font-bold text-[#2F65FF] text-sm">RM3</span><span class="text-[10px] text-gray-500 font-medium">/hour</span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- RENTAL DURATION CARD -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-4">
        <div class="flex items-center gap-2.5 mb-4">
            <i class="fa-regular fa-clock text-[#2F65FF] text-sm"></i>
            <h2 class="font-bold text-gray-900 text-[13px]">Rental Duration</h2>
        </div>
        
        <!-- Counter Box -->
        <div class="flex items-center justify-between px-3 py-3 bg-gray-50 rounded-xl mb-4 border border-gray-100">
            <button class="w-8 h-8 flex items-center justify-center bg-white rounded-lg shadow-sm text-gray-600 hover:text-black border border-gray-100 transition active:scale-95">
                <i class="fa-solid fa-minus text-xs"></i>
            </button>
            <div class="text-gray-900">
                <span class="text-xl font-bold">8</span> <span class="text-xs font-medium text-gray-400">hours</span>
            </div>
            <button class="w-8 h-8 flex items-center justify-center bg-white rounded-lg shadow-sm text-gray-600 hover:text-black border border-gray-100 transition active:scale-95">
                <i class="fa-solid fa-plus text-xs"></i>
            </button>
        </div>

        <!-- Duration Pills -->
        <div class="grid grid-cols-4 gap-2">
            <button class="py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-semibold text-gray-600 hover:bg-[#2F65FF] hover:text-white hover:border-[#2F65FF] transition">1h</button>
            <button class="py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-semibold text-gray-600 hover:bg-[#2F65FF] hover:text-white hover:border-[#2F65FF] transition">2h</button>
            <button class="py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-semibold text-gray-600 hover:bg-[#2F65FF] hover:text-white hover:border-[#2F65FF] transition">4h</button>
            <button class="py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-semibold text-gray-600 hover:bg-[#2F65FF] hover:text-white hover:border-[#2F65FF] transition">6h</button>
        </div>
    </div>

    <!-- VOUCHER CODE CARD -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-4">
        <div class="flex items-center gap-2.5 mb-3">
            <i class="fa-solid fa-tag text-[#2F65FF] text-sm transform -scale-x-100"></i>
            <h2 class="font-bold text-gray-900 text-[13px]">Voucher Code</h2>
        </div>
        <div class="flex gap-2">
            <input type="text" placeholder="Enter Voucher Code" class="flex-1 px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-[#2F65FF] shadow-sm">
            <button class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 text-xs font-bold rounded-xl shadow-sm hover:bg-gray-50 transition active:scale-95">Apply</button>
        </div>
        <p class="text-[9px] text-gray-400 mt-2 ml-1 font-medium">Try: SAVE10 for 10% Discount</p>
    </div>

    <!-- PRICE SUMMARY CARD -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-8">
        <h2 class="font-bold text-gray-900 text-[13px] mb-4">Price Summary</h2>
        
        <div class="space-y-2.5 mb-4">
            <div class="flex justify-between items-center text-xs">
                <span class="text-gray-400 font-medium">Base Price (2 hours)</span>
                <span class="text-gray-700 font-semibold">RM3.00</span>
            </div>
            <div class="flex justify-between items-center text-xs">
                <span class="text-amber-500 font-medium">Voucher Discount (10%)</span>
                <span class="text-amber-500 font-semibold">-RM1.00</span>
            </div>
        </div>

        <hr class="border-gray-100 mb-4 border-dashed">

        <div class="flex justify-between items-center">
            <span class="font-bold text-gray-900 text-sm">Total</span>
            <span class="font-bold text-[#2F65FF] text-base">RM2.00</span>
        </div>
    </div>

    <!-- PROCEED TO PAYMENT BUTTON -->
    <a href="/checkout" class="w-full flex items-center justify-center gap-2 bg-[#2F65FF] text-white font-bold py-3.5 px-4 rounded-xl shadow-md hover:bg-blue-700 transition active:scale-[0.98]">
        <i class="fa-solid fa-wallet text-sm"></i>
        Proceed to Payment
    </a>

</div>
@endsection