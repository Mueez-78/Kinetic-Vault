@extends('layouts.user')

@section('page_title', 'My Rentals')



@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
</style>

<div class="bg-[#F8FAFC] min-h-screen pb-24" style="font-family: 'Inter', sans-serif;">

    <div class="p-6">
        
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-[14px] flex items-center gap-3 shadow-sm">
                <i class="fa-solid fa-circle-xmark text-red-500"></i>
                <p class="text-[13px] font-medium text-red-600">{{ session('error') }}</p>
            </div>
        @endif

        <div class="flex bg-gray-100 p-1 rounded-2xl mb-6 shadow-sm border border-gray-200">
            <button class="flex-1 py-2.5 bg-white rounded-xl text-sm font-bold text-gray-900 shadow-sm">Active</button>
            <a href="/history" class="flex-1 py-2.5 text-sm font-semibold text-gray-500 hover:text-gray-900 transition flex items-center justify-center">History</a>
        </div>

        @forelse($activeRentals as $rental)
        
        <div class="bg-white p-5 rounded-[20px] shadow-sm border border-gray-100 mb-4">
            
            <div class="flex justify-between items-start mb-5">
                <div class="flex gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-[#2F65FF] text-white flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-lock text-[18px]"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-bold text-gray-900 text-[16px]">Locker #{{ $rental->locker->locker_code }}</h3>
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-500 text-[10px] font-bold rounded-md">{{ $rental->locker->size }}</span>
                        </div>
                        <p class="text-[12px] text-gray-400 font-medium mt-0.5">{{ $rental->locker->location }}</p>
                    </div>
                </div>
                <span class="text-[11px] font-medium text-gray-600">{{ $rental->status }}</span>
            </div>

            <div class="bg-[#F3F4F6] rounded-2xl p-4 flex justify-between items-center mb-5 border border-gray-200 shadow-inner">
                
                <div class="flex flex-col">
                    <span class="text-[10px] text-gray-500 font-semibold mb-1 text-center">Start</span>
                    <span class="text-[13px] font-bold text-gray-900">{{ \Carbon\Carbon::parse($rental->start_time)->format('h:i A') }}</span>
                </div>
                
                <i class="fa-regular fa-clock text-gray-400"></i>
                
                <div class="flex flex-col">
                    <span class="text-[10px] text-gray-500 font-semibold mb-1 text-center">End</span>
                    <span class="text-[13px] font-bold text-gray-900">{{ \Carbon\Carbon::parse($rental->end_time)->format('h:i A') }}</span>
                </div>

                <div class="flex flex-col pl-4 border-l border-gray-300">
                    <span class="text-[10px] text-gray-500 font-semibold mb-1 text-center">Remaining</span>
                    <span class="countdown-timer text-[13px] font-bold text-[#2F65FF] text-center" data-endtime="{{ \Carbon\Carbon::parse($rental->end_time)->toISOString() }}">
                        Calculating...
                    </span>
                </div>
            </div>

            <div class="flex flex-col gap-3">
                <div class="flex gap-3">
                    <a href="/extend" class="flex-1 py-3 bg-white border-2 border-gray-100 rounded-[14px] text-[13px] font-bold text-gray-800 flex justify-center items-center gap-2 hover:bg-gray-50 transition shadow-sm">
                        <i class="fa-regular fa-clock text-gray-500"></i> Extend
                    </a>
                    <form action="/rental/{{ $rental->id }}/unlock" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-3 bg-[#2F65FF] rounded-[14px] text-[13px] font-bold text-white flex justify-center items-center gap-2 hover:bg-blue-700 transition shadow-sm">
                            <i class="fa-solid fa-lock-open text-white"></i> Unlock
                        </button>
                    </form>
                </div>

                @php
                    $latestPayment = $rental->payments()->where('payment_status', 'Paid')->latest()->first();
                @endphp

                @if($latestPayment)
                    <a href="/receipt/{{ $latestPayment->id }}" class="text-center text-[11px] font-bold text-amber-600 hover:underline">
                        <i class="fa-solid fa-file-invoice-dollar mr-1"></i> View Latest Receipt
                    </a>
                @endif
            </div>

        </div>

        @empty
        <div class="bg-white p-8 rounded-[20px] shadow-sm border border-gray-100 text-center mt-10">
           <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400 overflow-hidden">
    <img src="{{ asset('images/lock2.png') }}" alt="Empty" class="w-8 h-8 object-contain mt-0.4 ml-2">
</div>
            <h3 class="font-bold text-gray-900 mb-2">No Rentals Yet</h3>
            <p class="text-xs text-gray-500 mb-5">You have no rental yet. Let's rent one now!</p>
            
            <a href="/lockers" class="inline-block px-6 py-3 bg-[#2F65FF] text-white text-sm font-bold rounded-xl shadow-sm hover:bg-blue-700 transition">Find a Locker</a>
        </div>
        @endforelse
        
    </div>
</div>

<script>
    function updateCountdowns() {
        // Find all lockers with .countdown-timer class
        const timers = document.querySelectorAll('.countdown-timer');
        const now = new Date().getTime(); // Current user device time

        timers.forEach(timer => {
            // Get end time from database (ISO format)
            const endTimeStr = timer.getAttribute('data-endtime');
            if (!endTimeStr) return;

            const endTime = new Date(endTimeStr).getTime();
            const distance = endTime - now;

            if (distance <= 0) {
                // If time is up
                timer.innerHTML = "Overdue";
                timer.classList.remove('text-[#2F65FF]');
                timer.classList.add('text-red-500');
            } else {
                // Calculate remaining hours and minutes
                const hours = Math.floor(distance / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                
                timer.innerHTML = hours + "h " + minutes + "m";
            }
        });
    }

    // Set interval to update every 1 second (1000 ms)
    setInterval(updateCountdowns, 1000);
    // Run immediately on page load
    updateCountdowns();
</script>
@endsection