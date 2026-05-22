<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kinetic Vault - User</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-900 min-h-screen flex justify-center">

    <div class="w-full max-w-md bg-[#F8FAFC] min-h-screen relative shadow-2xl overflow-x-hidden pb-24">

        <header class="bg-white px-6 h-[72px] flex justify-between items-center border-b border-gray-100 shadow-sm sticky top-0 z-40">
            <div class="flex flex-col justify-center">
                @hasSection('page_subtitle')
                    <p class="text-gray-500 text-[10px] font-bold uppercase tracking-wider mb-0.5">@yield('page_subtitle')</p>
                @endif
                <h1 class="text-[22px] font-bold text-gray-900 tracking-tight leading-none">@yield('page_title')</h1>
            </div>
            
            <div class="flex items-center gap-3">
                @yield('header_actions')
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <nav class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-100 flex justify-between px-3 py-2 z-50 shadow-[0_-10px_40px_rgba(0,0,0,0.03)]">
            
            <a href="/home" class="flex flex-col items-center justify-center w-16 h-14 transition-all {{ request()->is('home', 'report') ? 'bg-[#2D64FF]/10 border border-[#7B95BD] rounded-[5px] text-[#2D64FF]' : 'text-gray-400 hover:text-gray-800 border border-transparent' }}">
                <i class="fa-solid fa-house text-[18px] mb-1"></i>
                <span class="text-[10px] {{ request()->is('home', 'report') ? 'font-bold' : 'font-medium tracking-wide' }}">Home</span>
            </a>
            
            <a href="/lockers" class="flex flex-col items-center justify-center w-16 h-14 transition-all {{ request()->is('lockers') ? 'bg-[#2D64FF]/10 border border-[#7B95BD] rounded-[5px] text-[#2D64FF]' : 'text-gray-400 hover:text-gray-800 border border-transparent' }}">
                <i class="fa-solid fa-lock text-[18px] mb-1"></i>
                <span class="text-[10px] {{ request()->is('lockers') ? 'font-bold' : 'font-medium tracking-wide' }}">Lockers</span>
            </a>
            
            <a href="/my-rentals" class="flex flex-col items-center justify-center w-16 h-14 transition-all {{ request()->is('my-rentals') ? 'bg-[#2D64FF]/10 border border-[#7B95BD] rounded-[5px] text-[#2D64FF]' : 'text-gray-400 hover:text-gray-800 border border-transparent' }}">
                <i class="fa-regular fa-clock text-[18px] mb-1"></i>
                <span class="text-[10px] {{ request()->is('my-rentals') ? 'font-bold' : 'font-medium tracking-wide' }}">My Rental</span>
            </a>

            <a href="/alerts" class="flex flex-col items-center justify-center w-16 h-14 transition-all {{ request()->is('alerts', 'alert') ? 'bg-[#2D64FF]/10 border border-[#7B95BD] rounded-[5px] text-[#2D64FF]' : 'text-gray-400 hover:text-gray-800 border border-transparent' }}">
                <div class="relative mb-1">
                    <i class="fa-regular fa-bell text-[18px]"></i>
                    @php 
                        $unreadCount = auth()->check() ? auth()->user()->unreadNotifications()->count() : 0;
                    @endphp
                    @if($unreadCount > 0)
                    <span class="absolute -top-1.5 -right-2 bg-[#FF4747] text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full border border-white shadow-sm flex items-center justify-center min-w-[16px] h-[16px] leading-none z-10">
                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                    </span>
                    @endif
                </div>
                <span class="text-[10px] {{ request()->is('alerts', 'alert') ? 'font-bold' : 'font-medium tracking-wide' }}">Alert</span>
            </a>

            <a href="/profile" class="flex flex-col items-center justify-center w-16 h-14 transition-all {{ request()->is('profile') ? 'bg-[#2D64FF]/10 border border-[#7B95BD] rounded-[5px] text-[#2D64FF]' : 'text-gray-400 hover:text-gray-800 border border-transparent' }}">
                <i class="{{ request()->is('profile') ? 'fa-solid' : 'fa-regular' }} fa-user text-[18px] mb-1"></i>
                <span class="text-[10px] {{ request()->is('profile') ? 'font-bold' : 'font-medium tracking-wide' }}">Profile</span>
            </a>

        </nav>
    </div>

</body>
</html>