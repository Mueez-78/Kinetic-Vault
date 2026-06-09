@extends('layouts.user')


@section('page_title')
<div class="flex items-center gap-3">
    <a href="/lockers" class="text-gray-900 hover:text-[#2F65FF] transition inline-flex items-center">
        <i class="fa-solid fa-chevron-left text-[20px]"></i>
    </a>
    <span>Confirm Booking</span>
</div>
@endsection

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
</style>

<div class="bg-[#F8FAFC] min-h-screen pb-24" style="font-family: 'Inter', sans-serif;">
    

    <div class="p-6 flex flex-col h-full">

        @if(session('error'))
            <div class="bg-red-50 text-red-600 p-3 rounded-xl text-sm font-semibold mb-4 border border-red-100 shadow-sm">
                {{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-600 p-3 rounded-xl text-sm font-semibold mb-4 border border-emerald-100 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-5 rounded-[18px] border border-[#E0E0E0] mb-4 shadow-sm">
            <div class="flex gap-4">
                <div class="flex flex-col items-center justify-start">
                    <div class="w-[52px] h-[52px] bg-[#2F65FF] text-white rounded-2xl flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-lock text-[22px]"></i>
                    </div>
                </div>
                <div class="flex-1">
                    <div class="flex justify-between items-start mb-1.5">
                        <h3 class="font-bold text-gray-900 text-[17px]">Locker #{{ $locker->locker_code }}</h3>
                        <span class="px-2.5 py-1 bg-[#F5F5F5] text-[#777587] text-[10px] font-semibold rounded-full">{{ $locker->size }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 text-[#777587] mb-3.5">
                        <i class="fa-solid fa-location-dot text-[11px]"></i>
                        <p class="text-[13px] font-medium tracking-tight">{{ $locker->location }}</p>
                    </div>
                    <div>
                        <p class="text-gray-900"><span class="font-bold text-[#2F65FF] text-[15px]">RM{{ number_format($locker->hourly_rate, 2) }}</span><span class="text-[11px] text-[#777587] font-semibold">/hour</span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-[18px] border border-[#E0E0E0] mb-4 shadow-sm">
            <div class="flex items-center gap-2.5 mb-5">
                <i class="fa-regular fa-clock text-[#2F65FF] text-[15px]"></i>
                <h2 class="font-bold text-gray-900 text-[15px]">Rental Duration</h2>
            </div>
            
            <div class="flex items-center justify-between px-3 py-3.5 bg-[#F9FAFB] rounded-[14px] mb-5 border border-[#E0E0E0]">
                <button type="button" onclick="changeDuration(-1)" class="w-9 h-9 flex items-center justify-center bg-white rounded-[10px] text-gray-700 hover:text-black border border-[#E0E0E0] shadow-sm transition active:scale-95">
                    <i class="fa-solid fa-minus text-[13px]"></i>
                </button>
                <div class="text-gray-900 flex items-baseline gap-1.5">
    <span id="durationDisplay" class="text-[22px] font-bold">1</span> <span id="durationLabel" class="text-[13px] font-semibold text-[#777587]">hours</span>
</div>
                <button type="button" onclick="changeDuration(1)" class="w-9 h-9 flex items-center justify-center bg-white rounded-[10px] text-gray-700 hover:text-black border border-[#E0E0E0] shadow-sm transition active:scale-95">
                    <i class="fa-solid fa-plus text-[13px]"></i>
                </button>
            </div>

            <div class="grid grid-cols-4 gap-2.5">
                <button type="button" id="btn-1" onclick="setDuration(1)" class="py-2.5 bg-white border border-[#E0E0E0] rounded-[10px] text-[13px] font-semibold text-[#777587] hover:bg-[#2F65FF] hover:text-white hover:border-[#2F65FF] transition">1h</button>
                <button type="button" id="btn-2" onclick="setDuration(2)" class="py-2.5 bg-white border border-[#E0E0E0] rounded-[10px] text-[13px] font-semibold text-[#777587] hover:bg-[#2F65FF] hover:text-white hover:border-[#2F65FF] transition">2h</button>
                <button type="button" id="btn-4" onclick="setDuration(4)" class="py-2.5 bg-white border border-[#E0E0E0] rounded-[10px] text-[13px] font-semibold text-[#777587] hover:bg-[#2F65FF] hover:text-white hover:border-[#2F65FF] transition">4h</button>
                <button type="button" id="btn-6" onclick="setDuration(6)" class="py-2.5 bg-white border border-[#E0E0E0] rounded-[10px] text-[13px] font-semibold text-[#777587] hover:bg-[#2F65FF] hover:text-white hover:border-[#2F65FF] transition">6h</button>
            </div>
        </div>

        <div class="bg-white p-5 rounded-[18px] border border-[#E0E0E0] mb-4 shadow-sm">
            <div class="flex items-center gap-2.5 mb-4">
                <i class="fa-solid fa-tag text-[#2F65FF] text-[15px] transform -scale-x-100"></i>
                <h2 class="font-bold text-gray-900 text-[15px]">Voucher Code</h2>
            </div>
            
            @if(session('applied_voucher'))
                <form action="{{ route('voucher.remove') }}" method="POST" class="flex gap-2.5 mb-1.5">
                    @csrf
                    <div class="flex-1 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-[12px] flex justify-between items-center">
                        <span class="text-[13px] font-bold text-emerald-700">{{ session('applied_voucher')['code'] }}</span>
                        <span class="text-[11px] font-semibold text-emerald-600">-RM{{ number_format(session('applied_voucher')['discount'], 2) }}</span>
                    </div>
                    <button type="submit" class="px-4 py-3 bg-red-50 border border-red-100 text-red-600 text-[13px] font-bold rounded-[12px] hover:bg-red-100 transition active:scale-95">Remove</button>
                </form>
            @else
                <form action="{{ route('voucher.apply') }}" method="POST" class="flex gap-2.5 mb-1.5">
                    @csrf
                    <input type="text" name="code" placeholder="Enter Voucher Code" required class="flex-1 px-4 py-3 bg-white border border-[#E0E0E0] rounded-[12px] text-[13px] font-medium text-gray-700 uppercase focus:outline-none focus:border-[#2F65FF]">
                    <button type="submit" class="px-5 py-3 bg-white border border-[#E0E0E0] text-gray-700 text-[13px] font-bold rounded-[12px] hover:bg-gray-50 transition active:scale-95">Apply</button>
                </form>
                <p class="text-[10px] text-[#777587] font-medium ml-1">Try to ask admin for promo codes!</p>
            @endif
        </div>

       <div class="bg-white p-5 rounded-[18px] border border-[#E0E0E0] mb-8 shadow-sm">
            <h2 class="font-bold text-gray-900 text-[15px] mb-4">Price Summary</h2>
            
            <div class="space-y-3 mb-5">
                <div class="flex justify-between items-center text-[13px]">
                    <span class="text-[#777587] font-semibold">Base Price / hour</span>
                    <span class="text-gray-900 font-bold">RM{{ number_format($locker->hourly_rate, 2) }}</span>
                </div>
                <div class="flex justify-between items-center text-[13px]">
                    <span class="text-amber-500 font-semibold">Voucher Discount</span>
                    <span class="text-amber-500 font-bold">-RM{{ number_format(session('applied_voucher') ? session('applied_voucher')['discount'] : 0, 2) }}</span>
                </div>
            </div>

            <hr class="border-[#E0E0E0] mb-4 border-dashed">

            <div class="flex justify-between items-center mt-1">
                <span class="font-bold text-gray-900 text-[15px]">Total Estimation</span>
                <span id="totalPriceDisplay" class="font-bold text-[#2F65FF] text-[17px]">RM0.00</span>
            </div>
        </div>

        <form action="/checkout" method="GET" class="mt-auto pt-2">
            <input type="hidden" name="locker_id" value="{{ $locker->locker_code }}">
            <input type="hidden" name="duration" id="inputDuration" value="1">
            <input type="hidden" name="total_price" id="inputTotalPrice" value="0">
            <input type="hidden" name="voucher_code" value="{{ session('applied_voucher') ? session('applied_voucher')['code'] : '' }}">
            
            <button type="submit" class="w-full flex items-center justify-center bg-[#2F65FF] text-white font-semibold text-[15px] py-4 px-4 rounded-[14px] hover:bg-blue-700 transition active:scale-[0.98] shadow-sm">
                Proceed to Payment
            </button>
        </form>

    </div>
</div>

<script>
    // Changed to hourly_rate and added ?? 0 as a safety measure
    const hourlyRate = {{ $locker->hourly_rate ?? 0 }};
    const discountAmount = {{ session('applied_voucher') ? session('applied_voucher')['discount'] : 0 }};
    let currentDuration = 1;
    
    // Define the exact demo duration (16 minutes out of 60 minutes)
    const DEMO_DURATION = 16 / 60; 

    // New function to control the preset button colors
    function updateActiveButton() {
        // List of available preset buttons (1, 2, 4, 6)
        const presetButtons = [1, 2, 4, 6];
        
        presetButtons.forEach(val => {
            let btn = document.getElementById('btn-' + val);
            if(btn) {
                // 1. Remove active color (blue) from all buttons
                btn.classList.remove('bg-[#2F65FF]', 'text-white', 'border-[#2F65FF]');
                // 2. Revert to original color (white/gray)
                btn.classList.add('bg-white', 'text-[#777587]', 'border-[#E0E0E0]');
            }
        });

        // 3. Apply color ONLY to the currently selected button
        let activeBtn = document.getElementById('btn-' + currentDuration);
        if(activeBtn) {
            // Remove original color
            activeBtn.classList.remove('bg-white', 'text-[#777587]', 'border-[#E0E0E0]');
            // Apply blue color
            activeBtn.classList.add('bg-[#2F65FF]', 'text-white', 'border-[#2F65FF]');
        }
    }

    // UPDATED SECTION FOR 16-MINUTE DEMO ---
    function updateUI() {
        // Display 16 mins if the value is the Demo Duration
        if (currentDuration === DEMO_DURATION) {
            document.getElementById('durationDisplay').innerText = "16";
            document.getElementById('durationLabel').innerText = "mins (Demo)";
        } else {
            document.getElementById('durationDisplay').innerText = currentDuration;
            document.getElementById('durationLabel').innerText = "hours";
        }
        
        document.getElementById('inputDuration').value = currentDuration;
        
        let total = (currentDuration * hourlyRate) - discountAmount;
        
        // Ensure total price doesn't go below 0
        if (total < 0) total = 0;
        
        document.getElementById('totalPriceDisplay').innerText = 'RM' + total.toFixed(2);
        document.getElementById('inputTotalPrice').value = total.toFixed(2);

        // Call the button color function here every time the UI updates
        updateActiveButton();
    }

    function changeDuration(amount) {
        if (currentDuration === 1 && amount === -1) {
            // FYP DEMO PHASE: Drop to 16 minutes
            currentDuration = DEMO_DURATION;
        } else if (currentDuration === DEMO_DURATION && amount === 1) {
            // Go back up to 1 hour
            currentDuration = 1;
        } else if (currentDuration === DEMO_DURATION && amount === -1) {
            // Do nothing, 16 minutes is the minimum duration
        } else if (currentDuration + amount >= 1) { 
            // Normal hour calculation (1, 2, 3...)
            currentDuration += amount;
        }
        updateUI();
    }
    // --- END OF UPDATED SECTION ---

    function setDuration(amount) {
        currentDuration = amount;
        updateUI();
    }

    // Initialize the UI on page load
    updateUI();
</script>
@endsection