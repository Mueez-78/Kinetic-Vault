@extends('layouts.admin')

@section('content')
<div class="p-6">
    
    <!-- Header Section -->
    <div class="mb-6">
        <h2 class="text-[22px] font-bold text-gray-900 leading-tight">Dashboard</h2>
        <p class="text-[13px] text-[#777587] font-medium mt-0.5">Overview of your smart locker system</p>
    </div>

    <!-- 4 Grid Metric Cards -->
    <div class="grid grid-cols-2 gap-4 mb-8">
        <!-- Total Lockers -->
        <div class="bg-white p-4 rounded-[20px] border border-[#E0E0E0] shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)] flex flex-col justify-between h-[135px]">
            <div class="w-10 h-10 rounded-[12px] bg-[#F4F7FF] text-[#2F65FF] flex items-center justify-center">
                <i class="fa-solid fa-lock text-[15px]"></i>
            </div>
            <div>
                <p class="text-[12px] font-semibold text-[#777587] mb-1">Total Lockers</p>
                <div class="flex items-center gap-2">
                    <span class="text-[24px] font-bold text-gray-900">{{ $totalLockers }}</span>
                    <span class="px-2 py-0.5 bg-[#F4F7FF] text-[#2F65FF] text-[10px] font-bold rounded-full">+2</span>
                </div>
            </div>
        </div>

        <!-- Active Rentals -->
        <div class="bg-white p-4 rounded-[20px] border border-[#E0E0E0] shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)] flex flex-col justify-between h-[135px]">
            <div class="w-10 h-10 rounded-[12px] bg-[#F0FDF4] text-emerald-500 flex items-center justify-center">
                <i class="fa-solid fa-user-group text-[15px]"></i>
            </div>
            <div>
                <p class="text-[12px] font-semibold text-[#777587] mb-1">Active Rentals</p>
                <div class="flex items-center gap-2">
                    <span class="text-[24px] font-bold text-gray-900">{{ $activeRentals }}</span>
                    <span class="px-2 py-0.5 bg-[#F4F7FF] text-[#2F65FF] text-[10px] font-bold rounded-full">+5</span>
                </div>
            </div>
        </div>

        <!-- Today Revenue -->
        <div class="bg-white p-4 rounded-[20px] border border-[#E0E0E0] shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)] flex flex-col justify-between h-[135px]">
            <div class="w-10 h-10 rounded-[12px] bg-[#F9FAFB] text-gray-500 flex items-center justify-center">
                <i class="fa-solid fa-dollar-sign text-[15px]"></i>
            </div>
            <div>
                <p class="text-[12px] font-semibold text-[#777587] mb-1">Today Revenue</p>
                <div class="flex items-center gap-2">
                    <span class="text-[24px] font-bold text-gray-900">RM{{ number_format($todayRevenue, 2) }}</span>
                    <span class="px-2 py-0.5 bg-[#F4F7FF] text-[#2F65FF] text-[10px] font-bold rounded-full">+18%</span>
                </div>
            </div>
        </div>
<!-- Open Reports -->
        <div class="bg-white p-4 rounded-[20px] border border-[#E0E0E0] shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)] flex flex-col justify-between h-[135px]">
            <div class="w-10 h-10 rounded-[12px] bg-[#FEF2F2] text-red-500 flex items-center justify-center">
                <i class="fa-solid fa-circle-exclamation text-[15px]"></i>
            </div>
            <div>
                <p class="text-[12px] font-semibold text-[#777587] mb-1">Open Reports</p>
                
                <div class="flex items-center gap-2">
                    <span class="text-[24px] font-bold text-gray-900">{{ $openReports }}</span>
                    
                    <span class="px-2 py-0.5 bg-[#FEF2F2] text-red-500 text-[10px] font-bold rounded-full">-2</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Locker Utilization Bar -->
    <div class="mb-10">
        <div class="flex justify-between items-center mb-3">
            <h3 class="font-bold text-gray-900 text-[15px]">Locker Utilization</h3>
            <!-- Tukar 54% -->
            <span class="px-2.5 py-1 bg-[#F4F7FF] text-[#2F65FF] text-[11px] font-bold rounded-md">{{ $utilizationPercentage }}%</span>
        </div>
        
        <!-- Progress Bar Segmented -->
        <div class="flex h-[10px] w-full rounded-full overflow-hidden mb-3">
            <!-- Tukar style width -->
            <div class="bg-[#2F65FF]" style="width: {{ $utilizationPercentage }}%"></div> 
            <div class="bg-[#EBF1FF]" style="width: {{ $availablePercentage }}%"></div> 
            <div class="bg-[#E0E0E0]" style="width: {{ $maintenancePercentage }}%"></div>  
        </div>
        
        <div class="flex justify-between items-center text-[11px] font-semibold text-[#777587]">
            <!-- Tukar teks nombor statik -->
            <span class="flex items-center gap-1.5"><div class="w-1.5 h-1.5 rounded-full bg-[#2F65FF]"></div> {{ $totalOccupied }} occupied</span>
            <span class="flex items-center gap-1.5"><div class="w-1.5 h-1.5 rounded-full bg-[#EBF1FF]"></div> {{ $totalAvailable }} available</span>
            <span class="flex items-center gap-1.5"><div class="w-1.5 h-1.5 rounded-full bg-[#E0E0E0]"></div> {{ $totalMaintenance }} maintenance</span>
        </div>
    </div>

    <!-- IoT Hardware Status -->
    <div class="mb-8">
        <div class="flex items-center gap-2 mb-4">
            <i class="fa-solid fa-microchip text-gray-900 text-sm"></i>
            <h3 class="font-bold text-gray-900 text-[15px]">IoT Hardware Status</h3>
        </div>
        
        <div class="space-y-3">
            <!-- Hardware 1 (LIVE DATA DARI ESP32 LOCKER 1) -->
            <div class="bg-white p-4 rounded-[16px] border border-[#E0E0E0] shadow-[0_2px_10px_-4px_rgba(0,0,0,0.03)] flex justify-between items-center">
                <div>
                    <div class="flex items-center gap-2">
                        @if($hardwareStatus == 'Online')
                            <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></div>
                        @else
                            <div class="w-1.5 h-1.5 bg-red-500 rounded-full"></div>
                        @endif
                        <h4 class="font-bold text-gray-900 text-[14px]">ESP32-A</h4>
                    </div>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <i class="fa-solid fa-wifi text-[10px] {{ $hardwareStatus == 'Online' ? 'text-emerald-500' : 'text-red-400' }}"></i>
                        <span class="text-[11px] text-[#777587] font-medium">{{ $hardwareStatus }} · 1 locker</span>
                    </div>
                </div>
                
                <div class="flex items-center gap-1.5 {{ $batteryPercentage > 20 ? 'text-gray-500' : 'text-red-500' }}">
                    @if($batteryPercentage > 75)
                        <i class="fa-solid fa-battery-full text-[13px]"></i>
                    @elseif($batteryPercentage > 40)
                        <i class="fa-solid fa-battery-three-quarters text-[13px]"></i>
                    @elseif($batteryPercentage > 15)
                        <i class="fa-solid fa-battery-quarter text-[13px]"></i>
                    @else
                        <i class="fa-solid fa-battery-empty text-[13px] animate-pulse"></i>
                    @endif
                    <span class="text-[12px] font-semibold">{{ $batteryPercentage }}%</span>
                </div>
            </div>

            <!-- Hardware 2 (STATIK) -->
            <div class="bg-white p-4 rounded-[16px] border border-[#E0E0E0] shadow-[0_2px_10px_-4px_rgba(0,0,0,0.03)] flex justify-between items-center">
                <div>
                    <h4 class="font-bold text-gray-900 text-[14px]">ESP32-B</h4>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <i class="fa-solid fa-wifi text-[10px] text-[#777587]"></i>
                        <span class="text-[11px] text-[#777587] font-medium">Online · 10 lockers</span>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 text-gray-500">
                    <i class="fa-solid fa-battery-three-quarters text-[13px]"></i>
                    <span class="text-[12px] font-semibold">78%</span>
                </div>
            </div>

            <!-- Hardware 3 (Offline / STATIK) -->
            <div class="bg-white p-4 rounded-[16px] border border-[#E0E0E0] shadow-[0_2px_10px_-4px_rgba(0,0,0,0.03)] flex justify-between items-center">
                <div>
                    <div class="flex items-center gap-2">
                        <div class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></div>
                        <h4 class="font-bold text-gray-900 text-[14px]">ESP32-C</h4>
                    </div>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <i class="fa-solid fa-wifi text-[10px] text-red-400"></i>
                        <span class="text-[11px] text-[#777587] font-medium">Offline · 6 lockers</span>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 text-red-500">
                    <i class="fa-solid fa-battery-quarter text-[13px]"></i>
                    <span class="text-[12px] font-semibold">15%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="flex justify-between items-center mb-4">
    <h3 class="font-bold text-gray-900 text-[16px]">Recent Activity</h3>
    <a href="{{ route('admin.audit-logs.index') }}" class="text-[13px] font-semibold text-[#2F65FF] hover:underline">View All</a>
</div>

<div class="bg-white rounded-[16px] border border-gray-100 shadow-sm overflow-hidden mb-6">
    <div class="divide-y divide-gray-100">
    @forelse($recentActivities as $activity)
        <div onclick="openActivityModal('{{ addslashes($activity->description) }}', '{{ $activity->user ? $activity->user->name : 'System' }}', '{{ $activity->created_at->diffForHumans() }}')" 
             class="p-4 hover:bg-gray-50 transition cursor-pointer">
            <div class="flex justify-between items-start mb-1">
                <p class="text-[13px] font-bold text-gray-900 truncate pr-4">
                    {{ $activity->description }}
                </p>
                <span class="text-[10px] text-gray-400 whitespace-nowrap">
                    {{ $activity->created_at->diffForHumans() }}
                </span>
            </div>
            <div class="flex items-center gap-2 text-[11px] font-medium text-gray-500 mt-1">
                <i class="fa-regular fa-user"></i>
                <span>{{ $activity->user ? $activity->user->name : 'System / Guest' }}</span>
            </div>
        </div>
    @empty
        @endforelse
</div>
</div>

</div>
@endsection

<div id="activityModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/20 backdrop-blur-[2px]">
    <div class="bg-white w-full max-w-sm rounded-3xl shadow-xl border border-gray-100 overflow-hidden transform transition-all p-6">
        
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-[16px] font-bold text-gray-900">Activity Details</h3>
            <button onclick="closeActivityModal()" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="space-y-4">
            <div>
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Description</p>
                <p id="modalDesc" class="text-[14px] font-medium text-gray-900 leading-snug"></p>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">User</p>
                    <p id="modalUser" class="text-[13px] font-semibold text-gray-700"></p>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Time</p>
                    <p id="modalTime" class="text-[13px] font-semibold text-gray-700"></p>
                </div>
            </div>
        </div>

        <button onclick="closeActivityModal()" class="mt-8 w-full py-3.5 bg-[#2F65FF] rounded-2xl text-[13px] font-bold text-white hover:bg-[#2552e0] transition shadow-lg shadow-blue-200">
            Close
        </button>
    </div>
</div>

<script>
    function openActivityModal(desc, user, time) {
        document.getElementById('modalDesc').innerText = desc;
        document.getElementById('modalUser').innerText = user;
        document.getElementById('modalTime').innerText = time;
        document.getElementById('activityModal').classList.remove('hidden');
    }

    function closeActivityModal() {
        document.getElementById('activityModal').classList.add('hidden');
    }
</script>