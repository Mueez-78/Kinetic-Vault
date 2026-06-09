@extends('layouts.admin')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
    </style>

    <div class="bg-[#F8FAFC] min-h-screen pb-24" style="font-family: 'Inter', sans-serif;">
        <div class="p-6">

            <!-- Paparkan Mesej Berjaya Jika Ada -->
            @if(session('success'))
                <div
                    class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-[13px] font-medium mb-4 flex justify-between items-center">
                    <span><i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}</span>
                    <button onclick="this.parentElement.style.display='none'"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            <!-- Page Title & Add Button -->
            <div class="flex justify-between items-end mb-6">
                <div>
                    <h2 class="text-[22px] font-bold text-gray-900 leading-tight">Lockers</h2>
                    <!-- DATA DINAMIK: Jumlah Loker -->
                    <p class="text-[13px] text-gray-500 font-medium">{{ $totalLockers }} total lockers</p>
                </div>
                <button onclick="openModal()"
                    class="bg-[#2F65FF] text-white px-4 py-2.5 rounded-xl text-[13px] font-bold shadow-sm hover:bg-blue-700 transition flex items-center gap-2 active:scale-95">
                    <i class="fa-solid fa-plus text-xs"></i> Add
                </button>
            </div>

            <!-- Search Bar -->
            <div class="relative mb-6">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                </div>
                <input type="text" placeholder="Search locker..."
                    class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl shadow-sm focus:outline-none focus:border-[#2F65FF] text-[13px] font-medium">
            </div>

            <!-- Summary Cards (DATA DINAMIK) -->
            <div class="flex gap-3 mb-6">
                <div
                    class="bg-white flex-1 py-4 rounded-[16px] shadow-sm border border-gray-100 flex flex-col items-center justify-center">
                    <span class="text-[22px] font-bold text-gray-900 mb-1">{{ $totalAvailable }}</span>
                    <span class="text-[10px] text-gray-500 font-medium">Available</span>
                </div>
                <div
                    class="bg-[#F4F7FF] flex-1 py-4 rounded-[16px] shadow-sm border border-[#2F65FF] flex flex-col items-center justify-center">
                    <span class="text-[22px] font-bold text-[#2F65FF] mb-1">{{ $totalOccupied }}</span>
                    <span class="text-[10px] text-[#2F65FF] font-semibold">Occupied</span>
                </div>
                <div
                    class="bg-white flex-1 py-4 rounded-[16px] shadow-sm border border-gray-100 flex flex-col items-center justify-center">
                    <span class="text-[22px] font-bold text-gray-900 mb-1">{{ $totalMaintenance }}</span>
                    <span class="text-[10px] text-gray-500 font-medium">Maintenance</span>
                </div>
            </div>

            <!-- Locker List (LOOPING DATA SEBENAR) -->
            <div class="space-y-3 pb-6">

                @forelse($lockers as $locker)
                    <!-- Item -->
                    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-[42px] h-[42px] bg-gray-50 border border-gray-100 rounded-[12px] flex items-center justify-center text-gray-400">
                                <i class="fa-solid fa-lock"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-0.5">
                                    <h3 class="font-bold text-gray-900 text-[15px]">#{{ $locker->locker_code }}</h3>
                                    <span
                                        class="px-2 py-0.5 bg-gray-100 text-gray-500 text-[9px] font-bold rounded-md">{{ $locker->size }}</span>

                                    <!-- Warna Status Dinamik -->
                                    @if($locker->status == 'Available')
                                        <span class="text-gray-900 text-[10px] font-bold ml-1">Available</span>
                                    @elseif($locker->status == 'Occupied')
                                        <span class="text-[#2F65FF] text-[10px] font-bold ml-1">Occupied</span>
                                    @else
                                        <span class="text-orange-500 text-[10px] font-bold ml-1">{{ $locker->status }}</span>
                                    @endif
                                </div>
                                <p class="text-[11px] text-gray-400">{{ $locker->location }} •
                                    RM{{ number_format($locker->rate, 2) }}/hr</p>
                            </div>
                        </div>

                        <!-- 3-Dots Button & Dropdown Container -->
                        <div class="relative dropdown-container">
                            <button onclick="toggleMenu('menu-{{ $locker->id }}')"
                                class="text-gray-400 hover:text-gray-900 px-2 py-1 transition rounded-lg hover:bg-gray-50">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="menu-{{ $locker->id }}"
                                class="dropdown-menu hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-[0_4px_20px_-4px_rgba(0,0,0,0.1)] border border-gray-100 z-40 py-2">

                                <!-- Remote Unlock (Kekal sebagai butang biasa buat masa ni) -->
                                <form action="/admin/lockers/{{ $locker->id }}/unlock" method="POST"
                                    onsubmit="return confirm('Are you sure you want to force unlock this locker?');">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2.5 text-[13px] font-medium text-gray-700 hover:bg-gray-50 flex items-center gap-3 transition">
                                        <i class="fa-solid fa-unlock text-gray-500 text-[14px] w-4 text-center"></i>
                                        Remote Unlock
                                    </button>
                                </form>

                                @if($locker->status !== 'Available')
                                    <!-- Force Reset to Available -->
                                    <form action="/admin/lockers/{{ $locker->id }}/force-available" method="POST"
                                        onsubmit="return confirm('Are you sure you want to force reset this locker? This will immediately end any active user rentals.');">
                                        @csrf
                                        <button type="submit"
                                            class="w-full text-left px-4 py-2.5 text-[13px] font-medium text-gray-700 hover:bg-gray-50 flex items-center gap-3 transition">
                                            <i class="fa-solid fa-rotate-left text-gray-500 text-[14px] w-4 text-center"></i>
                                            Reset to Available
                                        </button>
                                    </form>
                                @endif

                                <!-- Form Set Maintenance -->
                                <form action="/admin/lockers/{{ $locker->id }}/maintenance" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2.5 text-[13px] font-medium text-gray-700 hover:bg-gray-50 flex items-center gap-3 transition">
                                        <i class="fa-solid fa-wrench text-gray-500 text-[14px] w-4 text-center"></i>
                                        {{ $locker->status === 'Maintenance' ? 'Remove Maintenance' : 'Set Maintenance' }}
                                    </button>
                                </form>

                                <!-- Edit Locker -->
                                <button type="button" onclick="openEditModal({{ $locker->id }})"
                                    class="w-full text-left px-4 py-2.5 text-[13px] font-medium text-gray-700 hover:bg-gray-50 flex items-center gap-3 transition">
                                    <i class="fa-regular fa-pen-to-square text-gray-500 text-[14px] w-4 text-center"></i>
                                    Edit Locker
                                </button>

                                <!-- Form Remove Locker -->
                                <form action="/admin/lockers/{{ $locker->id }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this locker?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2.5 text-[13px] font-medium text-red-500 hover:bg-red-50 flex items-center gap-3 transition mt-1 border-t border-gray-50 pt-3">
                                        <i class="fa-regular fa-trash-can text-red-500 text-[14px] w-4 text-center"></i>
                                        Remove Locker
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                    <!-- Edit Locker Modal (Unik untuk setiap loker) -->
                    <div id="editLockerModal-{{ $locker->id }}"
                        class="hidden fixed inset-0 bg-black/40 z-[60] flex items-center justify-center px-4 backdrop-blur-sm transition-opacity">
                        <div class="bg-white w-full max-w-[340px] rounded-[20px] shadow-2xl relative border border-gray-200">
                            <button type="button" onclick="closeEditModal({{ $locker->id }})"
                                class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 transition">
                                <i class="fa-solid fa-xmark text-lg"></i>
                            </button>

                            <div class="p-6">
                                <h2 class="text-[17px] font-bold text-gray-900 mb-5">Edit Locker #{{ $locker->locker_code }}
                                </h2>

                                <form action="/admin/lockers/{{ $locker->id }}" method="POST" class="space-y-4">
                                    @csrf
                                    @method('PUT')

                                    <div>
                                        <label class="block text-[12px] font-bold text-gray-900 mb-1.5">Locker Code</label>
                                        <input type="text" name="locker_code" value="{{ $locker->locker_code }}" required
                                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-[13px] font-medium text-gray-900 focus:outline-none focus:border-[#2F65FF]">
                                    </div>

                                    <div>
                                        <label class="block text-[12px] font-bold text-gray-900 mb-1.5">Size</label>
                                        <div class="relative">
                                            <select name="size" required
                                                class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-[13px] font-medium text-gray-700 appearance-none focus:outline-none focus:border-[#2F65FF]">
                                                <option value="Small" {{ $locker->size == 'Small' ? 'selected' : '' }}>Small
                                                </option>
                                                <option value="Medium" {{ $locker->size == 'Medium' ? 'selected' : '' }}>Medium
                                                </option>
                                                <option value="Large" {{ $locker->size == 'Large' ? 'selected' : '' }}>Large
                                                </option>
                                                
                                            </select>
                                            <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                                                <i class="fa-solid fa-chevron-down text-gray-400 text-[10px]"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[12px] font-bold text-gray-900 mb-1.5">Location</label>
                                        <input type="text" name="location" value="{{ $locker->location }}" required
                                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-[13px] font-medium text-gray-900 focus:outline-none focus:border-[#2F65FF]">
                                    </div>

                                    

                                    <div class="pt-2">
                                        <button type="submit"
                                            class="w-full bg-gray-900 text-white font-bold text-[14px] py-3.5 rounded-xl hover:bg-gray-800 transition active:scale-[0.98]">
                                            Save Changes
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Keluar jika database kosong -->
                    <div class="bg-white border border-dashed border-gray-300 rounded-2xl p-8 text-center">
                        <div
                            class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">
                            <i class="fa-solid fa-box-open text-xl"></i>
                        </div>
                        <h3 class="text-[14px] font-bold text-gray-900 mb-1">No lockers found</h3>
                        <p class="text-[12px] text-gray-500">Click the 'Add' button to create your first locker.</p>
                    </div>
                @endforelse

            </div>

            <!-- Call Create File here -->
            @include('admin.lockers.create')

        </div>

        <!-- SCRIPT UNTUK MODAL & DROPDOWN MENU -->
        <script>
            function openModal() {
                document.getElementById('addLockerModal').classList.remove('hidden');
            }

            function closeModal() {
                document.getElementById('addLockerModal').classList.add('hidden');
            }

            function toggleMenu(menuId) {
                const menu = document.getElementById(menuId);
                const isHidden = menu.classList.contains('hidden');

                document.querySelectorAll('.dropdown-menu').forEach(el => {
                    el.classList.add('hidden');
                });

                if (isHidden) {
                    menu.classList.remove('hidden');
                }
            }

            window.addEventListener('click', function (e) {
                if (!e.target.closest('.dropdown-container')) {
                    document.querySelectorAll('.dropdown-menu').forEach(el => {
                        el.classList.add('hidden');
                    });
                }
            });

            function openEditModal(id) {
                // Tutup menu dropdown dahulu
                document.querySelectorAll('.dropdown-menu').forEach(el => el.classList.add('hidden'));
                // Buka modal edit
                document.getElementById('editLockerModal-' + id).classList.remove('hidden');
            }

            function closeEditModal(id) {
                document.getElementById('editLockerModal-' + id).classList.add('hidden');
            }
        </script>
@endsection