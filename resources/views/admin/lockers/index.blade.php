@extends('layouts.admin')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
</style>

<div class="bg-[#F8FAFC] min-h-screen pb-24" style="font-family: 'Inter', sans-serif;">
    

    <div class="p-6">
        <!-- Page Title & Add Button -->
        <div class="flex justify-between items-end mb-6">
            <div>
                <h2 class="text-[22px] font-bold text-gray-900 leading-tight">Lockers</h2>
                <p class="text-[13px] text-gray-500 font-medium">8 total lockers</p>
            </div>
            <!-- Butang yang akan membuka Modal -->
            <button onclick="openModal()" class="bg-[#2F65FF] text-white px-4 py-2.5 rounded-xl text-[13px] font-bold shadow-sm hover:bg-blue-700 transition flex items-center gap-2 active:scale-95">
                <i class="fa-solid fa-plus text-xs"></i> Add
            </button>
        </div>

        <!-- Search Bar -->
        <div class="relative mb-6">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
            </div>
            <input type="text" placeholder="Search locker..." class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl shadow-sm focus:outline-none focus:border-[#2F65FF] text-[13px] font-medium">
        </div>

        <!-- Summary Cards -->
        <div class="flex gap-3 mb-6">
            <div class="bg-white flex-1 py-4 rounded-[16px] shadow-sm border border-gray-100 flex flex-col items-center justify-center">
                <span class="text-[22px] font-bold text-gray-900 mb-1">4</span>
                <span class="text-[10px] text-gray-500 font-medium">Available</span>
            </div>
            <div class="bg-[#F4F7FF] flex-1 py-4 rounded-[16px] shadow-sm border border-[#2F65FF] flex flex-col items-center justify-center">
                <span class="text-[22px] font-bold text-[#2F65FF] mb-1">3</span>
                <span class="text-[10px] text-[#2F65FF] font-semibold">Occupied</span>
            </div>
            <div class="bg-white flex-1 py-4 rounded-[16px] shadow-sm border border-gray-100 flex flex-col items-center justify-center">
                <span class="text-[22px] font-bold text-gray-900 mb-1">1</span>
                <span class="text-[10px] text-gray-500 font-medium">Maintenance</span>
            </div>
        </div>

        <!-- Locker List -->
        <div class="space-y-3">
            <!-- Item 1 -->
            <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-[42px] h-[42px] bg-gray-50 border border-gray-100 rounded-[12px] flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-0.5">
                            <h3 class="font-bold text-gray-900 text-[15px]">#A01</h3>
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-500 text-[9px] font-bold rounded-md">Small</span>
                            <span class="text-gray-900 text-[10px] font-bold ml-1">Available</span>
                        </div>
                        <p class="text-[11px] text-gray-400">Level 1, Block A</p>
                    </div>
                </div>
                <button class="text-gray-400 hover:text-gray-900 px-2">
                    <i class="fa-solid fa-ellipsis-vertical"></i>
                </button>
            </div>
            
            <!-- Item 2 -->
            <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-[42px] h-[42px] bg-gray-50 border border-gray-100 rounded-[12px] flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-0.5">
                            <h3 class="font-bold text-gray-900 text-[15px]">#A02</h3>
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-500 text-[9px] font-bold rounded-md">Small</span>
                            <span class="text-[#2F65FF] text-[10px] font-bold ml-1">Occupied</span>
                        </div>
                        <p class="text-[11px] text-gray-400">John D.</p>
                    </div>
                </div>
                <button class="text-gray-400 hover:text-gray-900 px-2">
                    <i class="fa-solid fa-ellipsis-vertical"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- PANGGIL FAIL MODAL DI SINI -->
    @include('admin.lockers.create')

</div>

<!-- SCRIPT UNTUK BUKA/TUTUP MODAL -->
<script>
    function openModal() {
        document.getElementById('addLockerModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('addLockerModal').classList.add('hidden');
    }
</script>
@endsection