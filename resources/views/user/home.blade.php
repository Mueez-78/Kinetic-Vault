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
        
        <!-- MULA: ACTIVE RENTAL BANNER (Dari Gambar Kedua) -->
        @if($activeRental)
        <div class="bg-[#EEF2FF] p-5 rounded-[20px] mb-8 shadow-sm border border-indigo-100">
            <!-- Header Card -->
            <div class="flex justify-between items-start mb-4">
                <div class="flex gap-3">
                    <div class="w-11 h-11 rounded-xl bg-[#2F65FF] text-white flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-lock text-[18px]"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-bold text-gray-900 text-[16px]">Locker #{{ $activeRental->locker->locker_code }}</h3>
                            <span class="px-2 py-0.5 bg-gray-200 text-gray-600 text-[10px] font-bold rounded-md">{{ $activeRental->locker->size }}</span>
                        </div>
                        <p class="text-[12px] text-gray-500 font-medium mt-0.5">{{ $activeRental->locker->location }}</p>
                    </div>
                </div>
                <span class="text-[11px] font-bold text-gray-700">Active</span>
            </div>

            <!-- Timer Box (Gaya Gambar Kedua: HH : MM : SS) -->
            <div class="bg-white rounded-2xl p-4 flex flex-col items-center justify-center mb-4 shadow-sm border border-white">
                <div class="text-[11px] text-gray-400 font-semibold mb-1 flex items-center gap-1.5">
                    <i class="fa-regular fa-clock"></i> Time Remaining
                </div>
                
                <div class="flex items-center justify-center gap-3" id="home-countdown" data-endtime="{{ \Carbon\Carbon::parse($activeRental->end_time)->toISOString() }}">
                    <div class="flex flex-col items-center">
                        <span class="text-3xl font-black text-gray-900 tracking-tight" id="cd-hrs">00</span>
                        <span class="text-[9px] font-bold text-gray-400">HRS</span>
                    </div>
                    <span class="text-2xl font-black text-gray-900 mb-3">:</span>
                    <div class="flex flex-col items-center">
                        <span class="text-3xl font-black text-gray-900 tracking-tight" id="cd-min">00</span>
                        <span class="text-[9px] font-bold text-gray-400">MIN</span>
                    </div>
                    <span class="text-2xl font-black text-gray-900 mb-3">:</span>
                    <div class="flex flex-col items-center">
                        <span class="text-3xl font-black text-gray-900 tracking-tight" id="cd-sec">00</span>
                        <span class="text-[9px] font-bold text-gray-400">SEC</span>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3">
                <button class="flex-1 py-3 bg-white rounded-[14px] text-[13px] font-bold text-gray-800 flex justify-center items-center gap-2 hover:bg-gray-50 transition shadow-sm border border-gray-100">
                    <i class="fa-regular fa-clock text-gray-500"></i> Extend
                </button>
                <button class="flex-1 py-3 bg-[#2F65FF] rounded-[14px] text-[13px] font-bold text-white flex justify-center items-center gap-2 hover:bg-blue-700 transition shadow-sm opacity-50 cursor-not-allowed">
                    <i class="fa-solid fa-lock-open text-white"></i> Unlock
                </button>
            </div>
        </div>
        @endif
        <!-- TAMAT: ACTIVE RENTAL BANNER -->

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
        
        <!-- Mula Paparan Dinamik Loker -->
        @forelse($availableLockers as $locker)
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 mb-4 flex items-center justify-between hover:shadow-md transition">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-[14px] bg-[#F4F7FF] text-[#2F65FF] flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-box text-lg"></i>
                </div>
                <div>
                    <!-- Papar Saiz dan Kod Loker -->
                    <p class="font-bold text-gray-900 text-[14px]">{{ $locker->size }} Locker <span class="text-xs text-gray-500 font-medium">(#{{ $locker->locker_code }})</span></p>
                    
                    <!-- Papar Lokasi dan Harga -->
                    <p class="text-[11px] text-gray-500 font-medium mt-0.5">
                        <i class="fa-solid fa-location-dot mr-1 text-gray-400"></i>{{ $locker->location }} <span class="mx-1">•</span> RM{{ number_format($locker->hourly_rate, 2) }}/hr
                    </p>
                </div>
            </div>
            <!-- Butang Book dipautkan terus ke halaman Booking mengikut locker_code -->
            <a href="/booking?locker_id={{ $locker->locker_code }}" class="px-4 py-2 bg-gray-50 border border-gray-100 hover:bg-[#2F65FF] hover:text-white hover:border-[#2F65FF] rounded-xl text-xs font-bold text-gray-700 transition shadow-sm">Book</a>
        </div>
        @empty
        <!-- Paparan jika tiada loker kosong -->
        <div class="text-center py-6">
            <p class="text-sm font-semibold text-gray-500">No available lockers at the moment.</p>
        </div>
        @endforelse

    </div>
</div>

<!-- JavaScript untuk Jam Format: HH : MM : SS di Home -->
<script>
    function updateHomeTimer() {
        const timerContainer = document.getElementById('home-countdown');
        if (!timerContainer) return;

        const endTimeStr = timerContainer.getAttribute('data-endtime');
        if (!endTimeStr) return;

        const endTime = new Date(endTimeStr).getTime();
        const now = new Date().getTime();
        const distance = endTime - now;

        if (distance <= 0) {
            document.getElementById('cd-hrs').innerText = "00";
            document.getElementById('cd-min').innerText = "00";
            document.getElementById('cd-sec').innerText = "00";
        } else {
            const hours = Math.floor(distance / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('cd-hrs').innerText = hours.toString().padStart(2, '0');
            document.getElementById('cd-min').innerText = minutes.toString().padStart(2, '0');
            document.getElementById('cd-sec').innerText = seconds.toString().padStart(2, '0');
        }
    }

    if (document.getElementById('home-countdown')) {
        setInterval(updateHomeTimer, 1000);
        updateHomeTimer();
    }
</script>
@endsection