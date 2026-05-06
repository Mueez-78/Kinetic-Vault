@extends('layouts.admin') {{-- Tukar mengikut nama layout admin awak --}}

@section('content')
<div class="bg-[#F8FAFC] min-h-screen pb-24 font-['Inter',sans-serif]">
    
    
    <div class="p-6">
        <!-- TITLE -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Settings</h1>
            <p class="text-[13px] text-gray-500 font-medium mt-1">System configuration</p>
        </div>

        <!-- SECTION 1: Notifications -->
        <h2 class="text-[13px] font-bold text-gray-900 mb-3 px-1">Notifications</h2>
        <div class="bg-white rounded-[20px] shadow-sm border border-gray-100 mb-6 overflow-hidden">
            <!-- Item 1 -->
            <div class="px-5 py-4 flex justify-between items-center border-b border-gray-50">
                <div>
                    <h3 class="text-[14px] font-bold text-gray-800">New Reports</h3>
                    <p class="text-[11px] text-gray-500 mt-0.5">Get notified when users submit reports</p>
                </div>
                <!-- Toggle ON -->
                <div class="w-11 h-6 bg-blue-600 rounded-full relative cursor-pointer shadow-inner">
                    <div class="w-5 h-5 bg-white rounded-full absolute top-0.5 right-0.5 shadow-sm"></div>
                </div>
            </div>
            <!-- Item 2 -->
            <div class="px-5 py-4 flex justify-between items-center border-b border-gray-50">
                <div>
                    <h3 class="text-[14px] font-bold text-gray-800">Payment Alerts</h3>
                    <p class="text-[11px] text-gray-500 mt-0.5">Notify on successful/failed payments</p>
                </div>
                <div class="w-11 h-6 bg-blue-600 rounded-full relative cursor-pointer shadow-inner">
                    <div class="w-5 h-5 bg-white rounded-full absolute top-0.5 right-0.5 shadow-sm"></div>
                </div>
            </div>
            <!-- Item 3 -->
            <div class="px-5 py-4 flex justify-between items-center">
                <div>
                    <h3 class="text-[14px] font-bold text-gray-800">Hardware Alerts</h3>
                    <p class="text-[11px] text-gray-500 mt-0.5">Alert when devices go offline</p>
                </div>
                <div class="w-11 h-6 bg-blue-600 rounded-full relative cursor-pointer shadow-inner">
                    <div class="w-5 h-5 bg-white rounded-full absolute top-0.5 right-0.5 shadow-sm"></div>
                </div>
            </div>
        </div>

        <!-- SECTION 2: System -->
        <h2 class="text-[13px] font-bold text-gray-900 mb-3 px-1">System</h2>
        <div class="bg-white rounded-[20px] shadow-sm border border-gray-100 mb-6 overflow-hidden">
            <!-- Item 1 -->
            <div class="px-5 py-4 flex justify-between items-center border-b border-gray-50">
                <div>
                    <h3 class="text-[14px] font-bold text-gray-800">Auto Unlock</h3>
                    <p class="text-[11px] text-gray-500 mt-0.5">Automatically unlock on payment success</p>
                </div>
                <div class="w-11 h-6 bg-blue-600 rounded-full relative cursor-pointer shadow-inner">
                    <div class="w-5 h-5 bg-white rounded-full absolute top-0.5 right-0.5 shadow-sm"></div>
                </div>
            </div>
            <!-- Item 2 -->
            <div class="px-5 py-4 flex justify-between items-center border-b border-gray-50">
                <div>
                    <h3 class="text-[14px] font-bold text-gray-800">Auto Penalty</h3>
                    <p class="text-[11px] text-gray-500 mt-0.5">Apply offline lockers to maintenance</p>
                </div>
                <!-- Toggle OFF -->
                <div class="w-11 h-6 bg-gray-200 rounded-full relative cursor-pointer shadow-inner">
                    <div class="w-5 h-5 bg-white rounded-full absolute top-0.5 left-0.5 shadow-sm"></div>
                </div>
            </div>
            <!-- Item 3 -->
            <div class="px-5 py-4 flex justify-between items-center">
                <div>
                    <h3 class="text-[14px] font-bold text-gray-800">Auto Maintenance</h3>
                    <p class="text-[11px] text-gray-500 mt-0.5">Set offline lockers to maintenance</p>
                </div>
                <div class="w-11 h-6 bg-gray-200 rounded-full relative cursor-pointer shadow-inner">
                    <div class="w-5 h-5 bg-white rounded-full absolute top-0.5 left-0.5 shadow-sm"></div>
                </div>
            </div>
        </div>

        <!-- SECTION 3: Configuration -->
        <h2 class="text-[13px] font-bold text-gray-900 mb-3 px-1">Configuration</h2>
        <div class="bg-white rounded-[20px] shadow-sm border border-gray-100 mb-8 p-2">
            
            <a href="#" class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 transition mb-1">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center font-bold text-sm"><i class="fa-solid fa-dollar-sign"></i></div>
                    <div>
                        <h3 class="text-[14px] font-bold text-gray-800">Pricing Settings</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Manage locker pricing</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-gray-400 text-[11px]"></i>
            </a>

            <a href="#" class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 transition mb-1">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center text-sm"><i class="fa-regular fa-clock"></i></div>
                    <div>
                        <h3 class="text-[14px] font-bold text-gray-800">Operating Hours</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Set system operating hours</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-gray-400 text-[11px]"></i>
            </a>

            <a href="#" class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 transition mb-1">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center text-sm"><i class="fa-solid fa-shield-halved"></i></div>
                    <div>
                        <h3 class="text-[14px] font-bold text-gray-800">Security Settings</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Manage admin access</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-gray-400 text-[11px]"></i>
            </a>

            <a href="#" class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 transition">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center text-sm"><i class="fa-solid fa-wifi"></i></div>
                    <div>
                        <h3 class="text-[14px] font-bold text-gray-800">IoT Configuration</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Manage hardware settings</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-gray-400 text-[11px]"></i>
            </a>
        </div>

        <!-- SECTION 4: Profile & Logout -->
        <div class="bg-white rounded-[20px] shadow-sm border border-gray-100 p-4 mb-4 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-blue-200 text-blue-700 flex items-center justify-center font-bold text-[14px]">
                {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
            </div>
            <div>
                <h3 class="text-[15px] font-bold text-gray-900">{{ auth()->user()->name ?? 'Admin User' }}</h3>
                <p class="text-[12px] text-gray-500">{{ auth()->user()->email ?? 'admin@smartlock.com' }}</p>
            </div>
        </div>

        <!-- FORM LOGOUT (Ini bahagian paling penting) -->
        <form action="/logout" method="POST" class="w-full">
            @csrf
            <button type="submit" class="w-full py-3.5 bg-white border border-red-500 rounded-xl flex justify-center items-center gap-2 hover:bg-red-50 transition shadow-sm">
                <i class="fa-solid fa-arrow-right-from-bracket text-red-500 text-sm"></i>
                <span class="text-[14px] font-bold text-red-500">Log Out</span>
            </button>
        </form>

        <p class="text-center text-[10px] text-gray-400 mt-6 mb-8 font-medium">SmartLock Admin v1.0.0</p>

    </div>
</div>
@endsection