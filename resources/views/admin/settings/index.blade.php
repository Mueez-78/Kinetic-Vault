@extends('layouts.admin')

@section('content')
<div class="bg-[#F8FAFC] min-h-screen pb-24 font-['Inter',sans-serif]">
    
    <div class="p-6">
        <!-- TITLE -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Settings</h1>
            <p class="text-[13px] text-gray-500 font-medium mt-1">System configuration</p>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf

            <!-- SECTION 1: Notifications -->
            <h2 class="text-[13px] font-bold text-gray-900 mb-3 px-1">Notifications</h2>
            <div class="bg-white rounded-[20px] shadow-sm border border-gray-100 mb-6 overflow-hidden">
                <!-- Item 1 -->
                <div class="px-5 py-4 flex justify-between items-center border-b border-gray-50">
                    <div>
                        <h3 class="text-[14px] font-bold text-gray-800">New Reports</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Get notified when users submit reports</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="notify_new_reports" class="sr-only peer" onchange="this.form.submit()" {{ $settings->notify_new_reports ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 shadow-inner"></div>
                    </label>
                </div>
                <!-- Item 2 -->
                <div class="px-5 py-4 flex justify-between items-center border-b border-gray-50">
                    <div>
                        <h3 class="text-[14px] font-bold text-gray-800">Payment Alerts</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Notify on successful/failed payments</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="notify_payments" class="sr-only peer" onchange="this.form.submit()" {{ $settings->notify_payments ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 shadow-inner"></div>
                    </label>
                </div>
                <!-- Item 3 -->
                <div class="px-5 py-4 flex justify-between items-center">
                    <div>
                        <h3 class="text-[14px] font-bold text-gray-800">Hardware Alerts</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Alert when devices go offline</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="notify_hardware_offline" class="sr-only peer" onchange="this.form.submit()" {{ $settings->notify_hardware_offline ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 shadow-inner"></div>
                    </label>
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
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="auto_unlock" class="sr-only peer" onchange="this.form.submit()" {{ $settings->auto_unlock ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 shadow-inner"></div>
                    </label>
                </div>
                <!-- Item 2 -->
                <div class="px-5 py-4 flex justify-between items-center border-b border-gray-50">
                    <div>
                        <h3 class="text-[14px] font-bold text-gray-800">Auto Penalty</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Apply automatic late fees</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="auto_penalty" class="sr-only peer" onchange="this.form.submit()" {{ $settings->auto_penalty ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 shadow-inner"></div>
                    </label>
                </div>
                
            </div>
        </form>

        <div class="bg-white rounded-[20px] shadow-sm border border-red-100 mb-8 p-5">
            <h3 class="text-[14px] font-bold text-gray-900 mb-1">Emergency Maintenance</h3>
            <p class="text-[11px] text-gray-500 mb-4">Click below to toggle ALL lockers to Maintenance or Available status.</p>
    
            <form action="{{ route('admin.settings.toggle-maintenance') }}" method="POST" 
      onsubmit="return confirm('Are you sure?');">
    @csrf
    <button type="submit" 
        class="w-full py-3 rounded-[12px] font-bold text-[13px] transition shadow-lg flex items-center justify-center gap-2 
        {{ $hasAvailable ? 'bg-red-500 hover:bg-red-600 shadow-red-100' : 'bg-green-600 hover:bg-green-700 shadow-green-100' }} text-white">
        
        <i class="fa-solid fa-screwdriver-wrench"></i> 
        <span>{{ $hasAvailable ? 'Set All to Maintenance' : 'Set All to Available' }}</span>
    </button>
</form>

<script>
    // Semak status loker pertama melalui PHP (kita pass status dari controller)
    const currentStatus = "{{ \App\Models\Locker::first() ? \App\Models\Locker::first()->status : 'Available' }}";
    const btnText = document.getElementById('btnText');

    // Tukar teks butang berdasarkan status semasa
    if (currentStatus === 'Maintenance') {
        btnText.innerText = "Set All to Available";
    } else {
        btnText.innerText = "Set All to Maintenance";
    }
</script>
        </div>

        <!-- SECTION 3: Configuration (Kekal Statik sebagai pautan menu) -->
        <h2 class="text-[13px] font-bold text-gray-900 mb-3 px-1">Configuration</h2>

<div class="bg-white rounded-[20px] shadow-sm border border-gray-100 mb-8 overflow-hidden">
    <button type="button" onclick="togglePricing()" class="w-full flex items-center justify-between p-4 hover:bg-gray-50 transition">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center font-bold text-sm">
                <i class="fa-solid fa-dollar-sign"></i>
            </div>
            <div>
                <h3 class="text-[14px] font-bold text-gray-800">Pricing Settings</h3>
                <p class="text-[11px] text-gray-500 mt-0.5">Manage locker pricing</p>
            </div>
        </div>
        <i id="chevron-icon" class="fa-solid fa-chevron-down text-gray-400 text-[11px] transition-transform"></i>
    </button>

    <div id="pricing-content" class="hidden px-5 pb-5 border-t border-gray-50 pt-4">
        <form action="{{ route('admin.pricing.update') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 gap-4">
                @foreach(['Small', 'Medium', 'Large'] as $size)
                    <div>
                        <label class="block text-[12px] font-bold text-gray-700">{{ $size }} (RM/hr)</label>
                        <input type="number" step="0.01" name="rates[{{ $size }}]" 
                               value="{{ $rates[$size]->rate ?? 0 }}" 
                               class="w-full border-gray-200 border rounded-lg p-2 mt-1 text-sm">
                    </div>
                @endforeach
            </div>
            <button type="submit" class="w-full mt-4 bg-blue-600 text-white py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 transition">
                Save Price Changes
            </button>
        </form>
    </div>
</div>

<script>
    function togglePricing() {
        const content = document.getElementById('pricing-content');
        const icon = document.getElementById('chevron-icon');
        content.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }
</script>

        <!-- SECTION 4: Profile & Logout -->
        <div class="bg-white rounded-[20px] shadow-sm border border-gray-100 p-4 mb-4 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-blue-200 text-blue-700 flex items-center justify-center font-bold text-[14px]">
                {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
            </div>
            <div>
                <h3 class="text-[15px] font-bold text-gray-900">{{ auth()->user()->name ?? 'Admin User' }}</h3>
                <p class="text-[12px] text-gray-500">{{ auth()->user()->email ?? 'admin@kinetic-vault.com' }}</p>
            </div>
        </div>

        <!-- FORM LOGOUT -->
        <form action="{{ route('logout') }}" method="POST" class="w-full">
            @csrf
            <button type="submit" class="w-full py-3.5 bg-white border border-red-500 rounded-xl flex justify-center items-center gap-2 hover:bg-red-50 transition shadow-sm">
                <i class="fa-solid fa-arrow-right-from-bracket text-red-500 text-sm"></i>
                <span class="text-[14px] font-bold text-red-500">Log Out</span>
            </button>
        </form>

        <p class="text-center text-[10px] text-gray-400 mt-6 mb-8 font-medium">Kinetic-Vault Admin v1.0.0</p>

    </div>
</div>
@endsection