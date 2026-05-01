@extends('layouts.user')

@section('content')
<!-- Import Font 'Inter' -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
</style>

<div class="min-h-screen bg-[#F8FAFC] pb-10" style="font-family: 'Inter', sans-serif;">
    
    <!-- HEADER (Background Putih Penuh) -->
    <div class="bg-white px-6 py-4 flex items-center gap-4 border-b border-gray-100 shadow-sm">
        <a href="/booking" class="text-gray-900 hover:text-[#2F65FF] transition text-lg">
            <i class="fa-solid fa-chevron-left"></i>
        </a> 
        <h1 class="text-xl font-bold text-gray-900 tracking-tight">Payment</h1>
    </div>

    <!-- MAIN CONTENT PADDING -->
    <div class="p-6">

        <!-- BOOKING SUMMARY CARD -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-8">
            <h2 class="font-bold text-gray-900 text-[15px] mb-5">Booking Summary</h2>
            
            <div class="flex items-center gap-4 mb-5">
                <!-- Icon Lock Box -->
                <div class="w-12 h-12 bg-[#2F65FF] text-white rounded-[14px] flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-lock text-lg"></i>
                </div>
                <!-- Details -->
                <div>
                    <h3 class="font-bold text-gray-900 text-[15px]">Locker #A01</h3>
                    <p class="text-[13px] text-gray-500 mt-0.5">Duration: 2 hours</p>
                </div>
            </div>

            <hr class="border-gray-100 my-4">

            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-[13px] font-medium">Total Amount</span>
                <span class="font-bold text-[#2F65FF] text-2xl tracking-tight">$9.00</span>
            </div>
        </div>

        <!-- PAYMENT METHOD TITLE -->
        <h2 class="font-bold text-gray-900 text-[15px] mb-3 px-1">Payment Method</h2>

        <!-- SELECTED PAYMENT CARD -->
        <div class="bg-[#F4F7FF] p-4 rounded-2xl border border-[#2F65FF] flex items-center justify-between mb-6 shadow-sm cursor-pointer">
            <div class="flex items-center gap-3.5">
                <!-- Card Icon -->
                <div class="w-10 h-10 bg-[#2F65FF] text-white rounded-xl flex items-center justify-center shadow-sm">
                    <i class="fa-regular fa-credit-card text-sm"></i>
                </div>
                <!-- Details -->
                <div>
                    <h3 class="font-bold text-gray-900 text-[14px]">Credit / Debit Card</h3>
                    <p class="text-[11px] text-gray-500 mt-0.5">Visa, Mastercard, AMEX</p>
                </div>
            </div>
            <!-- Radio Button (Blue Dot) -->
            <div class="w-4 h-4 rounded-full bg-[#2F65FF]"></div>
        </div>

        <!-- FORM FIELDS -->
        <div class="space-y-4 mb-8">
            
            <!-- Card Number -->
            <div>
                <label class="block text-[13px] font-medium text-gray-900 mb-1.5 px-1">Card Number</label>
                <input type="text" placeholder="1234 5678 9012 3456" class="w-full px-4 py-3.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#2F65FF] focus:ring-1 focus:ring-[#2F65FF] shadow-sm placeholder-gray-500 transition">
            </div>

            <!-- Expiry Date & CVV (Grid 2 Column) -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-medium text-gray-900 mb-1.5 px-1">Expiry Date</label>
                    <input type="text" placeholder="MM/YY" class="w-full px-4 py-3.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#2F65FF] focus:ring-1 focus:ring-[#2F65FF] shadow-sm placeholder-gray-500 transition">
                </div>
                <div>
                    <label class="block text-[13px] font-medium text-gray-900 mb-1.5 px-1">CVV</label>
                    <input type="text" placeholder="123" class="w-full px-4 py-3.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#2F65FF] focus:ring-1 focus:ring-[#2F65FF] shadow-sm placeholder-gray-500 transition">
                </div>
            </div>

            <!-- Cardholder Name -->
            <div>
                <label class="block text-[13px] font-medium text-gray-900 mb-1.5 px-1">Cardholder Name</label>
                <input type="text" placeholder="John Doe" class="w-full px-4 py-3.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#2F65FF] focus:ring-1 focus:ring-[#2F65FF] shadow-sm placeholder-gray-500 transition">
            </div>

        </div>

        <!-- PAY BUTTON -->
        <button class="w-full bg-[#2F65FF] text-white font-bold py-4 px-4 rounded-xl shadow-md hover:bg-blue-700 transition active:scale-[0.98] mb-4">
            Pay $9.00
        </button>

        <!-- TERMS OF SERVICE TEXT -->
        <p class="text-center text-[11px] text-gray-500 font-medium">
            By proceeding, you agree to our <a href="#" class="text-gray-600 hover:text-gray-900 transition">Terms of Service</a>
        </p>

    </div>

</div>
@endsection