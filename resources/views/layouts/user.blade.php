<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kinetic Vault - User</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-900 min-h-screen flex justify-center">

    <div class="w-full max-w-md bg-[#F8F9FE] min-h-screen relative shadow-2xl overflow-x-hidden pb-24">

        <main>
            @yield('content')
        </main>

        <nav class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-100 flex justify-between px-3 py-2 z-50 shadow-[0_-10px_40px_rgba(0,0,0,0.03)]">
            
    <!-- Home -->
    <a href="/home" class="flex flex-col items-center justify-center w-14 h-14 transition-all {{ request()->is('home', 'report') ? 'rounded-2xl bg-blue-50 text-[#2F65FF]' : 'text-gray-400 hover:text-gray-800' }}">
        <i class="fa-solid fa-house text-xl mb-1"></i>
        <span class="text-[10px] {{ request()->is('home', 'report') ? 'font-bold' : 'font-medium tracking-wide' }}">Home</span>
    </a>
    
    <!-- Lockers -->
    <a href="/lockers" class="flex flex-col items-center justify-center w-14 h-14 transition-all {{ request()->is('lockers') ? 'rounded-2xl bg-blue-50 text-[#2F65FF]' : 'text-gray-400 hover:text-gray-800' }}">
        <i class="fa-solid fa-lock text-xl mb-1"></i>
        <span class="text-[10px] {{ request()->is('lockers') ? 'font-bold' : 'font-medium tracking-wide' }}">Lockers</span>
    </a>
    
    <!-- My Rental -->
    <a href="/rentals" class="flex flex-col items-center justify-center w-14 h-14 transition-all {{ request()->is('rentals') ? 'rounded-2xl bg-blue-50 text-[#2F65FF]' : 'text-gray-400 hover:text-gray-800' }}">
        <i class="fa-regular fa-clock text-xl mb-1"></i>
        <span class="text-[10px] {{ request()->is('rentals') ? 'font-bold' : 'font-medium tracking-wide' }}">My Rental</span>
    </a>

    <!-- Alert -->
    <a href="/alert" class="flex flex-col items-center justify-center w-14 h-14 transition-all {{ request()->is('alert') ? 'rounded-2xl bg-blue-50 text-[#2F65FF]' : 'text-gray-400 hover:text-gray-800' }}">
        <i class="fa-regular fa-bell text-xl mb-1"></i>
        <span class="text-[10px] {{ request()->is('alert') ? 'font-bold' : 'font-medium tracking-wide' }}">Alert</span>
    </a>

    <!-- Profile -->
    <a href="/profile" class="flex flex-col items-center justify-center w-14 h-14 transition-all {{ request()->is('profile') ? 'rounded-2xl bg-blue-50 text-[#2F65FF]' : 'text-gray-400 hover:text-gray-800' }}">
        <!-- Guna ikon solid bila aktif, regular bila tak aktif -->
        <i class="{{ request()->is('profile') ? 'fa-solid' : 'fa-regular' }} fa-user text-xl mb-1"></i>
        <span class="text-[10px] {{ request()->is('profile') ? 'font-bold' : 'font-medium tracking-wide' }}">Profile</span>
    </a>

</nav>
    </div>

</body>
</html>