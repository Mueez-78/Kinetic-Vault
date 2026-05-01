@extends('layouts.user')

@section('content')
<div class="p-6">
    
    <h1 class="text-2xl font-bold text-gray-900 mb-4">Profile</h1>
    <hr class="border-gray-200 mb-6">

    <!-- KOTAK PROFIL YANG TELAH DIUBAHSUAI -->
    <div class="border-2 border-[#2F65FF] rounded-xl p-4 flex items-center gap-4 bg-white mb-6 shadow-sm relative">
        
        <!-- Form muat naik gambar automatik -->
        <form action="/profile/update-image" method="POST" enctype="multipart/form-data" id="profileImageForm">
            @csrf
            <label class="cursor-pointer relative block">
                
                <div class="w-14 h-14 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xl relative overflow-hidden">
                    <!-- Logik paparan: Jika ada gambar, tunjuk gambar. Jika tiada, tunjuk parap nama -->
                    @if(auth()->user()->profile_image)
                        <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="Profile" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    @endif
                </div>
                
                <!-- Ikon Kamera -->
                <div class="absolute bottom-0 right-0 bg-[#2F65FF] text-white w-5 h-5 rounded-full flex items-center justify-center border-2 border-white z-10">
                    <i class="fa-solid fa-camera text-[8px]"></i>
                </div>

                <!-- Input File Tersembunyi (Akan submit form secara automatik bila gambar dipilih) -->
                <input type="file" name="profile_image" class="hidden" accept="image/*" onchange="document.getElementById('profileImageForm').submit()">
            </label>
        </form>

        <div>
            <h2 class="font-bold text-gray-900 text-lg">{{ auth()->user()->username ?? auth()->user()->name }}</h2>
            <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
        </div>
    </div>

    <div class="space-y-3 mb-6">
        <div class="bg-white p-4 rounded-2xl flex items-center justify-between shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center">
                    <i class="fa-regular fa-sun"></i>
                </div>
                <div>
                    <p class="font-bold text-sm text-gray-900">Dark Mode</p>
                    <p class="text-[10px] text-gray-400">Currently Disabled</p>
                </div>
            </div>
            <div class="w-11 h-6 bg-gray-200 rounded-full flex items-center px-1 cursor-pointer">
                <div class="w-4 h-4 bg-white rounded-full shadow-sm"></div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl flex items-center justify-between shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center">
                    <i class="fa-regular fa-bell"></i>
                </div>
                <div>
                    <p class="font-bold text-sm text-gray-900">Notification</p>
                    <p class="text-[10px] text-gray-400">Currently Enabled</p>
                </div>
            </div>
            <div class="w-11 h-6 bg-[#2F65FF] rounded-full flex items-center justify-end px-1 cursor-pointer">
                <div class="w-4 h-4 bg-white rounded-full shadow-sm"></div>
            </div>
        </div>
    </div>

    <div class="bg-white p-4 rounded-t-2xl border border-gray-100 flex items-center justify-between mt-6">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center">
                <i class="fa-regular fa-user"></i>
            </div>
            <div>
                <p class="font-bold text-sm text-gray-900">Change Profile</p>
                <p class="text-[10px] text-gray-400">change icon and profile information</p>
            </div>
        </div>
        <i class="fa-solid fa-chevron-down text-gray-400"></i>
    </div>

    <!-- Form Kemaskini Maklumat Profil -->
    <form action="/profile/update-info" method="POST" class="bg-transparent pt-4 space-y-4 mb-6">
        @csrf
        <div>
            <label class="block text-xs font-bold text-gray-900 mb-1">Username</label>
            <input type="text" name="username" value="{{ auth()->user()->username ?? auth()->user()->name }}" class="w-full px-4 py-3 bg-white border border-gray-100 text-sm rounded-xl shadow-sm outline-none text-gray-600 focus:border-[#2F65FF]">
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-900 mb-1">Phone Number</label>
            <input type="text" name="phone_number" value="{{ auth()->user()->phone_number }}" placeholder="+601..." class="w-full px-4 py-3 bg-white border border-gray-100 text-sm rounded-xl shadow-sm outline-none text-gray-600 focus:border-[#2F65FF]">
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-900 mb-1">Email</label>
            <input type="email" value="{{ auth()->user()->email }}" disabled class="w-full px-4 py-3 bg-gray-50 border border-gray-100 text-sm rounded-xl shadow-sm outline-none text-gray-500">
        </div>

        <!-- Butang Save Changes -->
        <button type="submit" class="w-full bg-[#2F65FF] text-white font-bold py-3.5 px-4 rounded-xl shadow-sm hover:bg-blue-700 transition active:scale-[0.98]">
            Save Changes
        </button>
    </form>

    <a href="#" class="bg-white p-4 rounded-2xl flex items-center justify-between shadow-sm border border-gray-100 mb-8">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center">
                <i class="fa-solid fa-headset"></i>
            </div>
            <div>
                <p class="font-bold text-sm text-gray-900">Help and Support</p>
                <p class="text-[10px] text-gray-400">contact us if you have a problem</p>
            </div>
        </div>
        <i class="fa-solid fa-chevron-right text-gray-400"></i>
    </a>

    <form action="/logout" method="POST" class="mb-8">
        @csrf
        <button type="submit" class="w-full flex items-center justify-center gap-3 bg-white border border-red-500 text-red-500 font-bold py-3.5 px-4 rounded-xl shadow-sm hover:bg-red-50 transition active:scale-[0.98]">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            Log Out
        </button>
    </form>

</div>
@endsection