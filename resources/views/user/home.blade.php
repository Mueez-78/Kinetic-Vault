@extends('layouts.user')

@section('page_subtitle', 'Welcome Back')
@section('page_title', auth()->user()->username ?? auth()->user()->name)

@section('header_actions')
    <button class="text-gray-400 hover:text-gray-600 transition mr-1" title="Toggle Theme">
        <i class="fa-regular fa-sun text-lg"></i>
    </button>
    
    <a href="/profile" class="block">
        <div class="w-9 h-9 rounded-full bg-blue-100 text-[#2F65FF] flex items-center justify-center font-bold text-xs shadow-sm overflow-hidden border border-blue-200 transition-transform hover:scale-105">
            @if(auth()->check() && auth()->user()->profile_image)
                <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="Profile" class="w-full h-full object-cover">
            @else
                {{ strtoupper(substr(auth()->user()->username ?? auth()->user()->name ?? 'US', 0, 2)) }}
            @endif
        </div>
    </a>
@endsection

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
</style>

<div class="p-6" style="font-family: 'Inter', sans-serif;">
        
    @if($activeRental)
        
        @if($activeRental->status == 'Overdue')
        <div class="bg-red-50 p-5 rounded-[20px] mb-8 shadow-sm border border-red-100">
            <div class="flex justify-between items-start mb-4">
                <div class="flex gap-3">
                    <div class="w-11 h-11 rounded-xl bg-red-500 text-white flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-triangle-exclamation text-[18px]"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-red-900 text-[16px]">Time Expired!</h3>
                        <p class="text-[12px] text-red-500 font-medium">Locker #{{ $activeRental->locker->locker_code }} is locked.</p>
                    </div>
                </div>
                <span class="text-[10px] font-bold text-red-600 bg-red-100 px-2 py-0.5 rounded">Penalty Required</span>
            </div>

            @php
                $endTime = \Carbon\Carbon::parse($activeRental->end_time);
                $overdueMinutes = $endTime->diffInMinutes(now());
                if($overdueMinutes < 1) $overdueMinutes = 1; // Minimum 1 minute
                
                $blocks = ceil($overdueMinutes / 15);
                
                $ratePerBlock = 2.50; // Default Medium
                switch(strtoupper($activeRental->locker->size)) {
                    case 'SMALL': $ratePerBlock = 1.50; break;
                    case 'MEDIUM': $ratePerBlock = 2.50; break;
                    case 'LARGE': $ratePerBlock = 3.50; break;
                }
                
                $currentPenalty = $blocks * $ratePerBlock;

                // Format time into hours and minutes for the initial page load
                $lateHours = floor($overdueMinutes / 60);
                $lateMins = $overdueMinutes % 60;
                $lateString = $lateHours > 0 ? "{$lateHours}h {$lateMins}m" : "{$lateMins} minutes";
            @endphp

            <div class="bg-white rounded-2xl p-4 flex flex-col items-center justify-center mb-4 border border-red-50">
                <p class="text-[13px] font-bold text-gray-800">Penalty Charge: 
                    <span class="text-red-600 text-lg" id="live-penalty-price">RM{{ number_format($currentPenalty, 2) }}</span>
                </p>
                <p class="text-[10px] text-gray-500 mt-1 font-medium" id="live-overdue-time" data-endtime="{{ $endTime->toISOString() }}" data-rate="{{ $ratePerBlock }}">
                    Late by: {{ $lateString }}
                </p>
            </div>

            <div class="flex gap-3">
                <a href="/penalty/process?rental_id={{ $activeRental->id }}" class="flex-1 py-3 bg-red-600 rounded-[14px] text-[13px] font-bold text-white flex justify-center items-center gap-2 hover:bg-red-700 transition shadow-sm">
                    <i class="fa-solid fa-credit-card"></i> Pay Penalty & Unlock
                </a>
            </div>
        </div>

        @elseif($activeRental->status == 'Active')
        <div class="bg-[#EEF2FF] p-5 rounded-[20px] mb-8 shadow-sm border border-indigo-100">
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
                <span class="text-[11px] font-bold text-[#2F65FF] bg-blue-100 px-2 py-0.5 rounded">Active</span>
            </div>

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

            <div class="flex gap-3">
                <form action="/rental/{{ $activeRental->id }}/unlock" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full py-3 bg-[#2F65FF] rounded-[14px] text-[13px] font-bold text-white flex justify-center items-center gap-2 hover:bg-blue-700 transition shadow-sm">
                        <i class="fa-solid fa-lock-open"></i> Unlock
                    </button>
                </form>
                
                <form action="/rental/{{ $activeRental->id }}/finish" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full py-3 bg-emerald-500 rounded-[14px] text-[13px] font-bold text-white flex justify-center items-center gap-2 hover:bg-emerald-600 transition shadow-sm">
                        <i class="fa-solid fa-check-circle"></i> Completed
                    </button>
                </form>
            </div>
        </div>
        @endif

    @endif
    
    <h2 class="text-[13px] font-bold text-gray-900 mb-4 px-1">Quick Actions</h2>
    
    <div class="grid grid-cols-4 gap-3 mb-8">
        <a href="/lockers" class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center hover:border-[#2F65FF] hover:shadow-md transition">
            <div class="w-10 h-10 rounded-xl bg-[#2F65FF] text-white flex items-center justify-center mb-2 shadow-sm">
                <i class="fa-solid fa-lock"></i>
            </div>
            <span class="text-[10px] font-bold text-center text-gray-700 leading-tight">Book<br>Locker</span>
        </a>

        <a href="/extend" class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center hover:border-emerald-500 hover:shadow-md transition">
            <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center mb-2 shadow-sm">
                <i class="fa-regular fa-clock"></i>
            </div>
            <span class="text-[10px] font-bold text-center text-gray-700 leading-tight">Extend<br>Time</span>
        </a>

        <a href="/report" class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center hover:border-red-500 hover:shadow-md transition">
            <div class="w-10 h-10 rounded-xl bg-red-500 text-white flex items-center justify-center mb-2 shadow-sm">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <span class="text-[10px] font-bold text-center text-gray-700 leading-tight">Report<br>Issue</span>
        </a>

        <a href="/my-rentals" class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center hover:border-amber-500 hover:shadow-md transition">
            <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center mb-2 shadow-sm">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <span class="text-[10px] font-bold text-center text-gray-700 leading-tight">Finance</span>
        </a>
    </div>

    <div class="flex justify-between items-center mb-4 px-1">
        <h2 class="text-[13px] font-bold text-gray-900">Available Lockers</h2>
        <a href="/lockers" class="text-[11px] font-bold text-[#2F65FF] hover:text-blue-700 transition">View All <i class="fa-solid fa-chevron-right text-[9px] ml-1"></i></a>
    </div>
    
    @forelse($availableLockers as $locker)
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 mb-4 flex items-center justify-between hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-[14px] bg-[#F4F7FF] text-[#2F65FF] flex items-center justify-center shadow-sm">
    <i class="fa-solid fa-lock text-lg"></i>
</div>
            <div>
                <p class="font-bold text-gray-900 text-[14px]">{{ $locker->size }} Locker <span class="text-xs text-gray-500 font-medium">(#{{ $locker->locker_code }})</span></p>
                
                <p class="text-[11px] text-gray-500 font-medium mt-0.5">
                    <i class="fa-solid fa-location-dot mr-1 text-gray-400"></i>{{ $locker->location }} <span class="mx-1">•</span> RM{{ number_format($locker->rate, 2) }}/hr
                </p>
            </div>
        </div>
        <a href="/booking?locker_id={{ $locker->locker_code }}" class="px-4 py-2 bg-gray-50 border border-gray-100 hover:bg-[#2F65FF] hover:text-white hover:border-[#2F65FF] rounded-xl text-xs font-bold text-gray-700 transition shadow-sm">Book</a>
    </div>
    @empty
    <div class="text-center py-6 border border-dashed border-gray-200 rounded-2xl bg-gray-50">
        <p class="text-xs font-medium text-gray-400">No available lockers at the moment.</p>
    </div>
    @endforelse

    <h2 class="text-[13px] font-bold text-gray-900 mb-4 px-1 mt-8">Recent Activity</h2>
    
    <div class="space-y-3 mb-8">
        @forelse($recentActivities ?? [] as $activity)
            {{-- Check if $activity is a valid object before accessing properties --}}
            @if(isset($activity) && is_object($activity))
                <div class="bg-white p-3.5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition">
                    
                    <div class="flex-shrink-0 flex items-center justify-center w-[22px]">
                        @php
                            $title = $activity->title ?? 'Recent Update';
                            $createdAt = $activity->created_at;
                            $titleLower = strtolower($title);
                        @endphp

                        @if(str_contains($titleLower, 'unlock') || str_contains($titleLower, 'open'))
                            <img src="{{ asset('images/unlock.png') }}" alt="Unlock Icon" class="w-[22px] h-[22px] object-contain">
                        @elseif(str_contains($titleLower, 'locked'))
                            <img src="{{ asset('images/lock.png') }}" alt="Lock Icon" class="w-[22px] h-[22px] object-contain">
                        @elseif(str_contains($titleLower, 'payment') || str_contains($titleLower, 'penalty') || str_contains($titleLower, 'cleared') || str_contains($titleLower, 'completed'))
                            <i class="fa-regular fa-circle-check text-[22px] text-gray-800"></i>
                        @elseif(str_contains($titleLower, 'extend') || str_contains($titleLower, 'time'))
                            <i class="fa-regular fa-clock text-[22px] text-gray-800"></i>
                        @else
                            <i class="fa-regular fa-bell text-[22px] text-gray-800"></i>
                        @endif
                    </div>

                    <div class="flex-1">
                        <h4 class="font-bold text-gray-900 text-[13px]">{{ $title }}</h4>
                        {{-- Safely handle date formatting --}}
                        <p class="text-[11px] text-gray-500 font-medium">
                            {{ $createdAt ? \Carbon\Carbon::parse($createdAt)->diffForHumans() : 'Just now' }}
                        </p>
                    </div>
                </div>
            @endif
        @empty
            <div class="text-center py-6 border border-dashed border-gray-200 rounded-2xl bg-gray-50">
                <p class="text-xs font-medium text-gray-400">No recent activity found.</p>
            </div>
        @endforelse
    </div>

</div>

<div class="fixed bottom-24 left-1/2 -translate-x-1/2 w-full max-w-md px-5 flex justify-end z-40 pointer-events-none">
    <button onclick="openHelpdeskModal()" class="w-14 h-14 bg-[#2F65FF] text-white rounded-full flex items-center justify-center shadow-[0_8px_20px_rgba(47,101,255,0.4)] hover:bg-blue-700 hover:scale-105 transition-all border-2 border-white pointer-events-auto" title="Need Help?">
        <i class="fa-solid fa-headset text-2xl"></i>
    </button>
</div>

<div id="helpdeskModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/40 backdrop-blur-sm transition-opacity">
    <div class="bg-white w-full max-w-sm rounded-[24px] shadow-2xl overflow-hidden transform scale-100 transition-transform">
        
        <div class="bg-[#2F65FF] p-6 text-center relative">
            <button onclick="closeHelpdeskModal()" class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-full bg-white/20 text-white hover:bg-white/30 transition" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
            
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-md">
                <i class="fa-solid fa-headset text-3xl text-[#2F65FF]"></i>
            </div>
            <h3 class="text-xl font-bold text-white tracking-tight">Need Help?</h3>
            <p class="text-blue-100 text-xs mt-1 font-medium">Choose a method to contact admin</p>
        </div>

        <div class="p-6 flex flex-col gap-3">
            
            <a href="https://wa.me/60137877998?text=Hi%20Admin,%20I%20need%20assistance%20regarding%20Kinetic-Vault." target="_blank" class="w-full flex items-center gap-4 p-4 rounded-2xl bg-emerald-50 border border-emerald-100 hover:bg-emerald-100 transition group">
                <div class="w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center shadow-sm group-hover:scale-110 transition">
                    <i class="fa-brands fa-whatsapp text-xl"></i>
                </div>
                <div>
                    <h4 class="font-bold text-emerald-900 text-[14px]">WhatsApp Admin</h4>
                    <p class="text-[11px] text-emerald-600 font-medium">Fastest response time</p>
                </div>
            </a>

            <a href="tel:+60137877998" class="w-full flex items-center gap-4 p-4 rounded-2xl bg-blue-50 border border-blue-100 hover:bg-blue-100 transition group">
                <div class="w-10 h-10 rounded-full bg-[#2F65FF] text-white flex items-center justify-center shadow-sm group-hover:scale-110 transition">
                    <i class="fa-solid fa-phone text-lg"></i>
                </div>
                <div>
                    <h4 class="font-bold text-blue-900 text-[14px]">Call Support</h4>
                    <p class="text-[11px] text-blue-600 font-medium">+60 13-787 7998</p>
                </div>
            </a>

            <a href="/report" class="w-full flex items-center gap-4 p-4 rounded-2xl bg-gray-50 border border-gray-100 hover:bg-gray-100 transition group">
                <div class="w-10 h-10 rounded-full bg-gray-600 text-white flex items-center justify-center shadow-sm group-hover:scale-110 transition">
                    <i class="fa-solid fa-triangle-exclamation text-lg"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-[14px]">Report an Issue</h4>
                    <p class="text-[11px] text-gray-500 font-medium">Submit a ticket via system</p>
                </div>
            </a>

        </div>
    </div>
</div>

<script>

    // 1. ACTIVE RENTAL COUNTDOWN TIMER LOGIC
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

    // 2. OVERDUE TIMER & LIVE PENALTY CALCULATION LOGIC
    function updateOverdueTimer() {
        const overdueEl = document.getElementById('live-overdue-time');
        const priceEl = document.getElementById('live-penalty-price');
        
        if (!overdueEl || !priceEl) return;

        const endTimeStr = overdueEl.getAttribute('data-endtime');
        const ratePerBlock = parseFloat(overdueEl.getAttribute('data-rate'));
        
        const endTime = new Date(endTimeStr).getTime();
        const now = new Date().getTime();
        
        let diffMs = now - endTime;
        if (diffMs < 0) diffMs = 0;
        
        // Calculate total minutes passed
        let overdueMins = Math.floor(diffMs / (1000 * 60));
        if (overdueMins < 1) overdueMins = 1;
        
        // Format Time into Hours and Minutes (e.g., 1h 28m)
        let lateHours = Math.floor(overdueMins / 60);
        let lateMins = overdueMins % 60;
        let lateString = lateHours > 0 ? `${lateHours}h ${lateMins}m` : `${lateMins} minutes`;
        
        overdueEl.innerText = `Late by: ${lateString}`;
        
        // Calculate Live Price based on 15-minute blocks
        let blocks = Math.ceil(overdueMins / 15);
        let currentPenalty = blocks * ratePerBlock;
        
        priceEl.innerText = `RM${currentPenalty.toFixed(2)}`;
    }

    // RUN BOTH TIMERS EVERY 1 SECOND
    if (document.getElementById('home-countdown') || document.getElementById('live-overdue-time')) {
        setInterval(() => {
            if (document.getElementById('home-countdown')) updateHomeTimer();
            if (document.getElementById('live-overdue-time')) updateOverdueTimer();
        }, 1000);
        
        // Run immediately on page load so it doesn't wait 1 second to appear
        if (document.getElementById('home-countdown')) updateHomeTimer();
        if (document.getElementById('live-overdue-time')) updateOverdueTimer();
    }

    // HELPDESK MODAL CONTROLLER
    function openHelpdeskModal() {
        document.getElementById('helpdeskModal').classList.remove('hidden');
    }

    function closeHelpdeskModal() {
        document.getElementById('helpdeskModal').classList.add('hidden');
    }
</script>
@endsection