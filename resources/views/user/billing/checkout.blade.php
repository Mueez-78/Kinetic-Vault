@extends('layouts.user')

@section('content')
<!-- Import Font 'Inter' -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
</style>

<div class="min-h-screen bg-[#F8FAFC] pb-10" style="font-family: 'Inter', sans-serif;">
    
    <!-- HEADER (Background Putih Penuh) -->
    <div class="bg-white px-6 py-4 flex items-center gap-4 border-b border-gray-100 shadow-sm">
        <!-- Update butang Back supaya ia ingat loker mana yang dipilih -->
        <a href="/booking?locker_id={{ $locker->locker_code }}" class="text-gray-900 hover:text-[#2F65FF] transition text-lg">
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
                    <!-- ID Loker Dinamik -->
                    <h3 class="font-bold text-gray-900 text-[15px]">Locker #{{ $locker->locker_code }}</h3>
                    <!-- Masa Dinamik -->
                    <p class="text-[13px] text-gray-500 mt-0.5">Duration: {{ $duration }} {{ $duration > 1 ? 'hours' : 'hour' }}</p>
                </div>
            </div>

            <hr class="border-gray-100 my-4">

            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-[13px] font-medium">Total Amount</span>
                <!-- Harga Dinamik (Tukar $ ke RM) -->
                <span class="font-bold text-[#2F65FF] text-2xl tracking-tight">RM{{ number_format($totalPrice, 2) }}</span>
            </div>
        </div>

        <!-- PAYMENT METHOD TITLE -->
        <h2 class="font-bold text-gray-900 text-[15px] mb-3 px-1">Payment Method</h2>

        <div class="space-y-3 mb-6">
            <!-- METHOD 1: Touch 'n Go -->
            <div id="method-tng" onclick="selectPayment('tng')" class="bg-white p-4 rounded-2xl border border-gray-200 flex items-center justify-between shadow-sm cursor-pointer transition-all">
                <div class="flex items-center gap-3.5">
                    <!-- TNG Logo (Gambar Sebenar) -->
                    <div class="w-10 h-10 flex items-center justify-center overflow-hidden shadow-sm rounded-xl bg-white border border-gray-100">
                        <img src="{{ asset('images/tng.png') }}" alt="Touch 'n Go" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-[14px]">Touch 'n Go</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">e-wallet</p>
                    </div>
                </div>
                <!-- Radio Unselected -->
                <div id="radio-tng" class="w-5 h-5 rounded-full border-[1.5px] border-gray-300 bg-gray-100 transition-colors"></div>
            </div>

            <!-- METHOD 2: ToyyibPay (Default Selected) -->
            <div id="method-card" onclick="selectPayment('card')" class="bg-[#F4F7FF] p-4 rounded-2xl border border-[#2F65FF] flex items-center justify-between shadow-sm cursor-pointer transition-all">
                <div class="flex items-center gap-3.5">
                    <!-- Card Icon (Hitam mengikut gambar) -->
                    <div class="w-10 h-10 bg-gray-900 text-white rounded-xl flex items-center justify-center shadow-sm">
                        <i class="fa-regular fa-credit-card text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-[14px]">ToyyibPay</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Visa, Mastercard, Debit Card</p>
                    </div>
                </div>
                <!-- Radio Selected -->
                <div id="radio-card" class="w-5 h-5 rounded-full border-[6px] border-[#2F65FF] bg-white transition-colors shadow-sm"></div>
            </div>
        </div>

        <!-- FORM FIELDS (Bungkus dalam div ID supaya boleh disembunyikan) -->
        <div id="card-details-form" class="space-y-4 mb-8 transition-opacity duration-300">
            
            <!-- Card Number -->
            <div>
                <label class="block text-[13px] font-medium text-gray-900 mb-1.5 px-1">Card Number</label>
                <input type="text" placeholder="1234 5678 9012 3456" class="w-full px-4 py-3.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#2F65FF] focus:ring-1 focus:ring-[#2F65FF] shadow-sm placeholder-gray-400 transition">
            </div>

            <!-- Expiry Date & CVV (Grid 2 Column) -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-medium text-gray-900 mb-1.5 px-1">Expiry Date</label>
                    <input type="text" placeholder="MM/YY" class="w-full px-4 py-3.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#2F65FF] focus:ring-1 focus:ring-[#2F65FF] shadow-sm placeholder-gray-400 transition">
                </div>
                <div>
                    <label class="block text-[13px] font-medium text-gray-900 mb-1.5 px-1">CVV</label>
                    <input type="text" placeholder="123" class="w-full px-4 py-3.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#2F65FF] focus:ring-1 focus:ring-[#2F65FF] shadow-sm placeholder-gray-400 transition">
                </div>
            </div>

            <!-- Cardholder Name -->
            <div>
                <label class="block text-[13px] font-medium text-gray-900 mb-1.5 px-1">Cardholder Name</label>
                <input type="text" placeholder="John Wick" class="w-full px-4 py-3.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#2F65FF] focus:ring-1 focus:ring-[#2F65FF] shadow-sm placeholder-gray-400 transition">
            </div>

        </div>

        <!-- PAY BUTTON FORM -->
        <form action="/payment/process" method="POST">
            @csrf
            <input type="hidden" name="locker_id" value="{{ $locker->locker_code }}">
            <input type="hidden" name="duration" value="{{ $duration }}">
            <input type="hidden" name="total_price" value="{{ $totalPrice }}">
            
            <button type="submit" class="w-full bg-[#2F65FF] text-white font-bold py-4 px-4 rounded-xl shadow-md hover:bg-blue-700 transition active:scale-[0.98] mb-4">
                Pay RM{{ number_format($totalPrice, 2) }}
            </button>
        </form>

        <!-- TERMS OF SERVICE TEXT -->
        <p class="text-center text-[11px] text-gray-500 font-medium">
            By proceeding, you agree to our <a href="#" class="text-gray-600 hover:text-gray-900 transition">Terms of Service</a>
        </p>

    </div>

</div>
<!-- SCRIPT UNTUK TOGGLE PAYMENT METHOD -->
<script>
    function selectPayment(method) {
        const tngCard = document.getElementById('method-tng');
        const cardCard = document.getElementById('method-card');
        const tngRadio = document.getElementById('radio-tng');
        const cardRadio = document.getElementById('radio-card');
        const cardForm = document.getElementById('card-details-form');

        if (method === 'tng') {
            // Aktifkan visual TnG
            tngCard.className = "bg-[#F4F7FF] p-4 rounded-2xl border border-[#2F65FF] flex items-center justify-between shadow-sm cursor-pointer transition-all";
            tngRadio.className = "w-5 h-5 rounded-full border-[6px] border-[#2F65FF] bg-white transition-colors shadow-sm";
            
            // Nyahaktifkan visual Card
            cardCard.className = "bg-white p-4 rounded-2xl border border-gray-200 flex items-center justify-between shadow-sm cursor-pointer transition-all";
            cardRadio.className = "w-5 h-5 rounded-full border-[1.5px] border-gray-300 bg-gray-100 transition-colors";
            
            // Sembunyikan borang kad (sebab TnG tak pakai kad)
            cardForm.style.display = 'none';
        } else {
            // Aktifkan visual Card
            cardCard.className = "bg-[#F4F7FF] p-4 rounded-2xl border border-[#2F65FF] flex items-center justify-between shadow-sm cursor-pointer transition-all";
            cardRadio.className = "w-5 h-5 rounded-full border-[6px] border-[#2F65FF] bg-white transition-colors shadow-sm";
            
            // Nyahaktifkan visual TnG
            tngCard.className = "bg-white p-4 rounded-2xl border border-gray-200 flex items-center justify-between shadow-sm cursor-pointer transition-all";
            tngRadio.className = "w-5 h-5 rounded-full border-[1.5px] border-gray-300 bg-gray-100 transition-colors";
            
            // Tunjukkan semula borang kad
            cardForm.style.display = 'block';
        }
    }
</script>
@endsection