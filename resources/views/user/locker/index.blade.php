@extends('layouts.user')

@section('page_title', 'Find Lockers')

@section('content')
<style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<div class="p-6">

    @if(session('error'))
        <div class="bg-red-50 text-red-600 p-4 rounded-2xl text-[13px] font-semibold mb-6 border border-red-100 flex items-start gap-3 shadow-sm">
            <i class="fa-solid fa-circle-exclamation text-base mt-0.5"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <form action="/lockers" method="GET" class="flex gap-3 mb-6">
        <input type="hidden" name="size" value="{{ request('size', 'All') }}">
        
        <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by location..." class="w-full pl-11 pr-4 py-3.5 bg-white border border-gray-200 rounded-xl shadow-sm focus:outline-none focus:border-[#2F65FF] focus:ring-1 focus:ring-[#2F65FF] text-sm font-medium">
        </div>
        <button type="submit" class="w-[50px] h-[50px] bg-[#2F65FF] border-2 border-[#2F65FF] text-white rounded-xl flex items-center justify-center shadow-sm hover:bg-blue-700 transition">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
    </form>

    <div class="flex gap-2 overflow-x-auto pb-2 mb-4 scrollbar-hide">
        @php $currentSize = request('size', 'All'); @endphp

        <a href="/lockers?size=All&search={{ request('search') }}" class="whitespace-nowrap px-5 py-2.5 text-xs font-bold rounded-full shadow-sm transition
         {{ $currentSize == 'All' ? 'bg-[#2F65FF] text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">All Sizes</a>
        <a href="/lockers?size=Small&search={{ request('search') }}" class="whitespace-nowrap px-5 py-2.5 text-xs font-bold rounded-full shadow-sm transition 
        {{ $currentSize == 'Small' ? 'bg-[#2F65FF] text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">Small</a>
        <a href="/lockers?size=Medium&search={{ request('search') }}" class="whitespace-nowrap px-5 py-2.5 text-xs font-bold rounded-full shadow-sm transition 
        {{ $currentSize == 'Medium' ? 'bg-[#2F65FF] text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">Medium</a>
        <a href="/lockers?size=Large&search={{ request('search') }}" class="whitespace-nowrap px-5 py-2.5 text-xs font-bold rounded-full shadow-sm transition 
        {{ $currentSize == 'Large' ? 'bg-[#2F65FF] text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">Large</a>
    </div>

    <div class="grid grid-cols-3 gap-3 mb-6">
        <div class="bg-white p-3.5 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-center">
            <span class="text-2xl font-bold text-gray-900 mb-0.5">{{ $totalAvailable ?? 0 }}</span>
            <span class="text-[11px] text-[#2F65FF] font-medium">Available</span>
        </div>
        <div class="bg-red-50 p-3.5 rounded-xl shadow-sm border border-red-100 flex flex-col justify-center">
            <span class="text-2xl font-bold text-red-500 mb-0.5">{{ $totalOccupied ?? 0 }}</span>
            <span class="text-[11px] text-red-500 font-medium">Occupied</span>
        </div>
        <div class="bg-white p-3.5 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-center">
            <span class="text-2xl font-bold text-gray-900 mb-0.5">{{ $totalMaintenance ?? 0 }}</span>
            <span class="text-[11px] text-gray-500 font-medium">Maintenance</span>
        </div>
    </div>

    <p class="text-[13px] text-gray-500 mb-4 font-semibold px-1">{{ isset($lockers) ? $lockers->count() : 0 }} Lockers Found</p>

    <div class="grid grid-cols-2 gap-4">
        
        @forelse($lockers ?? [] as $locker)
            
            @if($locker->status == 'Available')
            <a href="/booking?locker_id={{ $locker->locker_code }}" class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex flex-col hover:border-[#2F65FF] hover:shadow-md transition cursor-pointer">
                <div class="flex justify-between items-start mb-3">
                    <div class="w-9 h-9 rounded-xl bg-[#2F65FF] text-white flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-lock text-sm"></i>
                    </div>
                    <span class="text-gray-400 text-[10px] font-medium mt-1">Available</span>
                </div>
                <h3 class="font-bold text-gray-900 text-[15px]">#{{ $locker->locker_code }}</h3>
                <div class="flex items-center gap-1.5 mt-1 mb-3">
                    <i class="fa-solid fa-location-dot text-gray-300 text-[10px]"></i>
                    <p class="text-[11px] text-gray-400 truncate">{{ $locker->location }}</p>
                </div>
                <hr class="border-gray-100 mb-3 border-dashed">
                <div class="flex justify-between items-center mt-auto">
                    <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-[10px] font-bold rounded-md border border-gray-100">{{ $locker->size }}</span>
                    <p class="text-gray-900"><span class="font-bold text-[15px]">RM{{ number_format($locker->hourly_rate, 2) }}</span><span class="text-[10px] text-gray-500 font-medium">/hr</span></p>
                </div>
            </a>

            @elseif($locker->status == 'Occupied')
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex flex-col opacity-80">
                <div class="flex justify-between items-start mb-3">
                    <div class="w-9 h-9 rounded-xl bg-teal-500 text-white flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-lock text-sm"></i>
                    </div>
                    <span class="px-2.5 py-1 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-full">Occupied</span>
                </div>
                <h3 class="font-bold text-gray-900 text-[15px]">#{{ $locker->locker_code }}</h3>
                <div class="flex items-center gap-1.5 mt-1 mb-3">
                    <i class="fa-solid fa-location-dot text-gray-300 text-[10px]"></i>
                    <p class="text-[11px] text-gray-400 truncate">{{ $locker->location }}</p>
                </div>
                <hr class="border-gray-100 mb-3 border-dashed">
                <div class="flex justify-between items-center mt-auto">
                    <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-[10px] font-bold rounded-md border border-gray-100">{{ $locker->size }}</span>
                    <p class="text-gray-900"><span class="font-bold text-[15px]">RM{{ number_format($locker->hourly_rate, 2) }}</span><span class="text-[10px] text-gray-500 font-medium">/hr</span></p>
                </div>
            </div>

            @else
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex flex-col opacity-75">
                <div class="flex justify-between items-start mb-3">
                    <div class="w-9 h-9 rounded-xl bg-red-400 text-white flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-wrench text-sm"></i>
                    </div>
                    <span class="px-2.5 py-1 bg-red-50 text-red-500 text-[10px] font-bold rounded-full">Maintenance</span>
                </div>
                <h3 class="font-bold text-gray-900 text-[15px]">#{{ $locker->locker_code }}</h3>
                <div class="flex items-center gap-1.5 mt-1 mb-3">
                    <i class="fa-solid fa-location-dot text-gray-300 text-[10px]"></i>
                    <p class="text-[11px] text-gray-400 truncate">{{ $locker->location }}</p>
                </div>
                <hr class="border-gray-100 mb-3 border-dashed">
                <div class="flex justify-between items-center mt-auto">
                    <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-[10px] font-bold rounded-md border border-gray-100">{{ $locker->size }}</span>
                    <p class="text-gray-900"><span class="font-bold text-[15px]">RM{{ number_format($locker->hourly_rate, 2) }}</span><span class="text-[10px] text-gray-500 font-medium">/hr</span></p>
                </div>
            </div>
            @endif

        @empty
            <div class="col-span-2 text-center py-10">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">
                    <i class="fa-solid fa-box-open text-xl"></i>
                </div>
                <p class="text-sm font-semibold text-gray-600">No lockers found in this location.</p>
            </div>
        @endforelse

    </div>
</div>
@endsection