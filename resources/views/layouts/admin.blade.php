<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartLock Admin</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Tailwind CSS (Abaikan jika anda sudah setup melalui Vite) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] min-h-screen text-gray-900 pb-20 max-w-md mx-auto shadow-2xl relative border-x border-[#E0E0E0]">

    <!-- Top App Bar (SmartLock Admin) -->
    <div class="bg-white px-6 py-4 flex justify-between items-center border-b border-[#E0E0E0] shadow-sm sticky top-0 z-40">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-[#2F65FF] text-white rounded-[10px] flex items-center justify-center shadow-sm">
                <i class="fa-solid fa-lock text-[14px]"></i>
            </div>
            <h1 class="font-bold text-[17px] tracking-tight">SmartLock Admin</h1>
        </div>
        <div class="flex items-center gap-4">
            <button class="text-gray-400 hover:text-gray-700 transition">
                <i class="fa-regular fa-sun text-lg"></i>
            </button>
            <div class="w-8 h-8 rounded-full bg-[#EBF1FF] text-[#2F65FF] flex items-center justify-center font-bold text-xs border border-blue-100 cursor-pointer">
                JW
            </div>
        </div>
    </div>

    <!-- Dynamic Content -->
    <main>
        @yield('content')
    </main>

   
 <!-- Bottom Navigation Bar -->
    <div class="fixed bottom-0 left-0 right-0 mx-auto w-full max-w-md bg-white border-t border-[#E0E0E0] px-3 pt-2 pb-6 z-50 flex justify-between items-center shadow-[0_-4px_20px_-5px_rgba(0,0,0,0.05)]">
        
        <!-- Dashboard -->
        <a href="/admin/dashboard" class="flex flex-col items-center justify-center gap-1 w-[64px] py-2 transition-all rounded-[16px] {{ request()->is('admin/dashboard') ? 'bg-[#2D64FF]/10 border border-[#2D64FF] text-[#2D64FF]' : 'bg-transparent border border-transparent text-[#777587] hover:text-[#2D64FF]' }}">
            <i class="fa-solid fa-border-all text-[18px]"></i>
            <span class="text-[10px] font-bold">Dashboard</span>
        </a>

        <!-- Lockers -->
        <a href="/admin/lockers" class="flex flex-col items-center justify-center gap-1 w-[64px] py-2 transition-all rounded-[16px] {{ request()->is('admin/lockers*') ? 'bg-[#2D64FF]/10 border border-[#2D64FF] text-[#2D64FF]' : 'bg-transparent border border-transparent text-[#777587] hover:text-[#2D64FF]' }}">
            <i class="fa-solid fa-lock text-[18px]"></i>
            <span class="text-[10px] font-bold">Lockers</span>
        </a>

        <!-- Users -->
        <a href="/admin/users" class="flex flex-col items-center justify-center gap-1 w-[64px] py-2 transition-all rounded-[16px] {{ request()->is('admin/users*') ? 'bg-[#2D64FF]/10 border border-[#2D64FF] text-[#2D64FF]' : 'bg-transparent border border-transparent text-[#777587] hover:text-[#2D64FF]' }}">
            <i class="fa-solid fa-user-group text-[18px]"></i>
            <span class="text-[10px] font-bold">Users</span>
        </a>

        <!-- Reports -->
        <a href="/admin/reports" class="flex flex-col items-center justify-center gap-1 w-[64px] py-2 transition-all rounded-[16px] {{ request()->is('admin/reports*') ? 'bg-[#2D64FF]/10 border border-[#2D64FF] text-[#2D64FF]' : 'bg-transparent border border-transparent text-[#777587] hover:text-[#2D64FF]' }}">
            
            <div class="relative flex items-center justify-center">
                <i class="fa-solid fa-circle-exclamation text-[18px]"></i>
                
                @php 
                    // Count how many issue reports have a 'pending' status
                    $pendingCount = \App\Models\IssueReport::where('status', 'pending')->count();
                @endphp

                @if($pendingCount > 0)
                <span class="absolute -top-2 -right-3.5 bg-[#FF4747] text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full border border-white shadow-sm flex items-center justify-center min-w-[16px] h-[16px] leading-none z-10">
                    {{ $pendingCount > 99 ? '99+' : $pendingCount }}
                </span>
                @endif
            </div>
            
            <span class="text-[10px] font-bold">Reports</span>
        </a>

        <!-- Finance -->
        <a href="/admin/finance" class="flex flex-col items-center justify-center gap-1 w-[64px] py-2 transition-all rounded-[16px] {{ request()->is('admin/finance*') ? 'bg-[#2D64FF]/10 border border-[#2D64FF] text-[#2D64FF]' : 'bg-transparent border border-transparent text-[#777587] hover:text-[#2D64FF]' }}">
            <i class="fa-solid fa-dollar-sign text-[18px]"></i>
            <span class="text-[10px] font-bold">Finance</span>
        </a>

        <!-- Settings -->
        <a href="/admin/settings" class="flex flex-col items-center justify-center gap-1 w-[64px] py-2 transition-all rounded-[16px] {{ request()->is('admin/settings*') ? 'bg-[#2D64FF]/10 border border-[#2D64FF] text-[#2D64FF]' : 'bg-transparent border border-transparent text-[#777587] hover:text-[#2D64FF]' }}">
            <i class="fa-solid fa-gear text-[18px]"></i>
            <span class="text-[10px] font-bold">Settings</span>
        </a>

    </div>

</body>
</html>