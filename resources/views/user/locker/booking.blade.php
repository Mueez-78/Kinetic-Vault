@extends('layouts.user')

@section('content')
<!-- Import Font 'Inter' -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
</style>

<div class="bg-[#F8FAFC] min-h-screen pb-24" style="font-family: 'Inter', sans-serif;">
    
    <!-- HEADER -->
    <div class="bg-white px-6 py-4 flex items-center border-b border-[#E0E0E0] shadow-sm gap-4">
        <a href="/lockers" class="text-gray-900 hover:text-[#2F65FF] transition text-lg">
            <i class="fa-solid fa-chevron-left"></i>
        </a> 
        <h1 class="text-[19px] font-bold text-gray-900 tracking-tight">Confirm Booking</h1>
    </div>

    <!-- MAIN CONTENT PADDING -->
    <div class="p-6 flex flex-col h-full">

        <!-- LOCKER DETAILS CARD  -->
        <div class="bg-white p-5 rounded-[18px] border border-[#E0E0E0] mb-4">
            <div class="flex gap-4">
                <!-- Icon Lock Box -->
                <div class="flex flex-col items-center justify-start">
                    <div class="w-[52px] h-[52px] bg-[#2F65FF] text-white rounded-2xl flex items-center justify-center">
                        <i class="fa-solid fa-lock text-[22px]"></i>
                    </div>
                </div>
                <!-- Details -->
                <div class="flex-1">
                    <div class="flex justify-between items-start mb-1.5">
                        <!-- ID Loker Dinamik -->
                        <h3 class="font-bold text-gray-900 text-[17px]">Locker #{{ $locker->locker_code }}</h3>
                        <!-- Saiz Loker Dinamik -->
                        <span class="px-2.5 py-1 bg-[#F5F5F5] text-[#777587] text-[10px] font-semibold rounded-full">{{ $locker->size }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 text-[#777587] mb-3.5">
                        <i class="fa-solid fa-location-dot text-[11px]"></i>
                        <!-- Lokasi Loker Dinamik -->
                        <p class="text-[13px] font-medium tracking-tight">{{ $locker->location }}</p>
                    </div>
                    <div>
                        <!-- Harga Loker Dinamik -->
                        <p class="text-gray-900"><span class="font-bold text-[#2F65FF] text-[15px]">RM{{ number_format($locker->hourly_rate, 2) }}</span><span class="text-[11px] text-[#777587] font-semibold">/hour</span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- RENTAL DURATION CARD -->
        <div class="bg-white p-5 rounded-[18px] border border-[#E0E0E0] mb-4">
            <div class="flex items-center gap-2.5 mb-5">
                <i class="fa-regular fa-clock text-[#2F65FF] text-[15px]"></i>
                <h2 class="font-bold text-gray-900 text-[15px]">Rental Duration</h2>
            </div>
            
            <!-- Counter Box -->
            <div class="flex items-center justify-between px-3 py-3.5 bg-[#F9FAFB] rounded-[14px] mb-5 border border-[#E0E0E0]">
                <button type="button" onclick="changeDuration(-1)" class="w-9 h-9 flex items-center justify-center bg-white rounded-[10px] text-gray-700 hover:text-black border border-[#E0E0E0] shadow-sm transition active:scale-95">
                    <i class="fa-solid fa-minus text-[13px]"></i>
                </button>
                <div class="text-gray-900 flex items-baseline gap-1.5">
                    <!-- Tambah id="durationDisplay" dan set default ke 1 -->
                    <span id="durationDisplay" class="text-[22px] font-bold">1</span> <span class="text-[13px] font-semibold text-[#777587]">hours</span>
                </div>
                <button type="button" onclick="changeDuration(1)" class="w-9 h-9 flex items-center justify-center bg-white rounded-[10px] text-gray-700 hover:text-black border border-[#E0E0E0] shadow-sm transition active:scale-95">
                    <i class="fa-solid fa-plus text-[13px]"></i>
                </button>
            </div>

            <!-- Duration Pills -->
            <div class="grid grid-cols-4 gap-2.5">
                <button type="button" onclick="setDuration(1)" class="py-2.5 bg-white border border-[#E0E0E0] rounded-[10px] text-[13px] font-semibold text-[#777587] hover:bg-[#2F65FF] hover:text-white hover:border-[#2F65FF] transition">1h</button>
                <button type="button" onclick="setDuration(2)" class="py-2.5 bg-white border border-[#E0E0E0] rounded-[10px] text-[13px] font-semibold text-[#777587] hover:bg-[#2F65FF] hover:text-white hover:border-[#2F65FF] transition">2h</button>
                <button type="button" onclick="setDuration(4)" class="py-2.5 bg-white border border-[#E0E0E0] rounded-[10px] text-[13px] font-semibold text-[#777587] hover:bg-[#2F65FF] hover:text-white hover:border-[#2F65FF] transition">4h</button>
                <button type="button" onclick="setDuration(6)" class="py-2.5 bg-white border border-[#E0E0E0] rounded-[10px] text-[13px] font-semibold text-[#777587] hover:bg-[#2F65FF] hover:text-white hover:border-[#2F65FF] transition">6h</button>
            </div>
        </div>

        <!-- VOUCHER CODE CARD (Kekal sama) -->
        <div class="bg-white p-5 rounded-[18px] border border-[#E0E0E0] mb-4">
            <div class="flex items-center gap-2.5 mb-4">
                <i class="fa-solid fa-tag text-[#2F65FF] text-[15px] transform -scale-x-100"></i>
                <h2 class="font-bold text-gray-900 text-[15px]">Voucher Code</h2>
            </div>
            <div class="flex gap-2.5 mb-1.5">
                <input type="text" placeholder="Enter Voucher Code" class="flex-1 px-4 py-3 bg-white border border-[#E0E0E0] rounded-[12px] text-[13px] font-medium text-gray-700 focus:outline-none focus:border-[#2F65FF]">
                <button type="button" class="px-5 py-3 bg-white border border-[#E0E0E0] text-gray-700 text-[13px] font-bold rounded-[12px] hover:bg-gray-50 transition active:scale-95">Apply</button>
            </div>
            <p class="text-[10px] text-[#777587] font-medium ml-1">Try: SAVE10 for 10% Discount</p>
        </div>

       <!-- PRICE SUMMARY CARD -->
        <div class="bg-white p-5 rounded-[18px] border border-[#E0E0E0] mb-8">
            <h2 class="font-bold text-gray-900 text-[15px] mb-4">Price Summary</h2>
            
            <div class="space-y-3 mb-5">
                <div class="flex justify-between items-center text-[13px]">
                    <span class="text-[#777587] font-semibold">Base Price / hour</span>
                    <span class="text-gray-900 font-bold">RM{{ number_format($locker->hourly_rate, 2) }}</span>
                </div>
                <div class="flex justify-between items-center text-[13px]">
                    <span class="text-amber-500 font-semibold">Voucher Discount (10%)</span>
                    <span class="text-amber-500 font-bold">-RM0.00</span>
                </div>
            </div>

            <hr class="border-[#E0E0E0] mb-4 border-dashed">

            <div class="flex justify-between items-center mt-1">
                <span class="font-bold text-gray-900 text-[15px]">Total Estimation</span>
                <!-- Tambah id="totalPriceDisplay" -->
                <span id="totalPriceDisplay" class="font-bold text-[#2F65FF] text-[17px]">RM{{ number_format($locker->hourly_rate, 2) }}</span>
            </div>
        </div>

        <!-- PROCEED TO PAYMENT FORM -->
        <form action="/checkout" method="GET" class="mt-auto pt-2">
            <!-- Data tersembunyi yang akan dihantar ke checkout -->
            <input type="hidden" name="locker_id" value="{{ $locker->locker_code }}">
            <input type="hidden" name="duration" id="inputDuration" value="1">
            <input type="hidden" name="total_price" id="inputTotalPrice" value="{{ $locker->hourly_rate }}">
            
            <button type="submit" class="w-full flex items-center justify-center bg-[#2F65FF] text-white font-semibold text-[15px] py-4 px-4 rounded-[14px] hover:bg-blue-700 transition active:scale-[0.98]">
                Proceed to Payment
            </button>
        </form>

    </div>
</div>
<!-- JAVASCRIPT For Calculate Price and Time -->
<script>
    // Ambil harga sejam dari database
    const hourlyRate = {{ $locker->hourly_rate }};
    let currentDuration = 1; // Default 1 jam

    // Fungsi untuk kemas kini paparan UI dan input tersembunyi
    function updateUI() {
        // Kemas kini teks jam
        document.getElementById('durationDisplay').innerText = currentDuration;
        document.getElementById('inputDuration').value = currentDuration;
        
        // Kira harga total (masa x harga sejam)
        let total = currentDuration * hourlyRate;
        
        // Kemas kini teks harga
        document.getElementById('totalPriceDisplay').innerText = 'RM' + total.toFixed(2);
        document.getElementById('inputTotalPrice').value = total.toFixed(2);
    }

    // Fungsi untuk butang (+) dan (-)
    function changeDuration(amount) {
        if (currentDuration + amount >= 1) { // Minimum kena sewa 1 jam
            currentDuration += amount;
            updateUI();
        }
    }

    // Fungsi untuk butang pil (1h, 2h, 4h, 6h)
    function setDuration(amount) {
        currentDuration = amount;
        updateUI();
    }
</script>
@endsection