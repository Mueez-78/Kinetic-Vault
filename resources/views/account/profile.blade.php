@extends('layouts.user')

@section('content')
<div class="p-6">
    
    <h1 class="text-2xl font-bold text-gray-900 mb-4">Profile</h1>
    <hr class="border-gray-200 mb-6">

    <div class="border border-gray-100 rounded-xl p-4 flex items-center gap-4 bg-white mb-6 shadow-md relative">
        <form action="/profile/update-image" method="POST" enctype="multipart/form-data" id="profileImageForm">
            @csrf
            <label class="cursor-pointer relative block">
                <div class="w-14 h-14 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xl relative overflow-hidden">
                    @if(auth()->user()->profile_image)
                        <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="Profile" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    @endif
                </div>
                
                <div class="absolute bottom-0 right-0 bg-[#2F65FF] text-white w-5 h-5 rounded-full flex items-center justify-center border-2 border-white z-10">
                    <i class="fa-solid fa-camera text-[8px]"></i>
                </div>
                <input type="file" name="profile_image" class="hidden" accept="image/*" onchange="document.getElementById('profileImageForm').submit()">
            </label>
        </form>

        <div>
            <h2 class="font-bold text-gray-900 text-lg">{{ auth()->user()->username ?? auth()->user()->name }}</h2>
            <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
        </div>
    </div>

    <div class="space-y-3 mb-6">
        <div class="bg-white p-4 rounded-2xl flex items-center justify-between shadow-sm border border-gray-100 transition-shadow duration-300">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center">
                    <i class="fa-regular fa-sun"></i>
                </div>
                <div>
                    <p class="font-bold text-sm text-gray-900">Dark Mode</p>
                    <p id="darkModeStatusText" class="text-[10px] text-gray-400">Currently Disabled</p>
                </div>
            </div>
            <div id="darkModeToggleBtn" onclick="toggleDarkMode()" class="w-11 h-6 bg-gray-200 rounded-full flex items-center justify-start px-1 cursor-pointer transition-colors duration-300">
                <div class="w-4 h-4 bg-white rounded-full shadow-sm transition-transform duration-300"></div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl flex items-center justify-between shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center">
                    <i class="fa-regular fa-bell"></i>
                </div>
                <div>
                    <p class="font-bold text-sm text-gray-900">Notification</p>
                    <p id="notificationStatusText" class="text-[10px] text-[#2F65FF] font-medium">Currently Enabled</p>
                </div>
            </div>
            <div id="notificationToggleBtn" onclick="toggleNotification()" class="w-11 h-6 bg-[#2F65FF] rounded-full flex items-center justify-end px-1 cursor-pointer transition-colors duration-300">
                <div class="w-4 h-4 bg-white rounded-full shadow-sm"></div>
            </div>
        </div>
    </div>

    <div id="profileAccordionHeader" onclick="toggleProfileForm()" class="bg-white p-4 rounded-2xl border border-gray-100 flex items-center justify-between mt-6 cursor-pointer shadow-sm hover:border-[#2F65FF] transition group">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center group-hover:bg-[#2F65FF] group-hover:text-white transition">
                <i class="fa-regular fa-user"></i>
            </div>
            <div>
                <p class="font-bold text-sm text-gray-900">Change Profile</p>
                <p class="text-[10px] text-gray-400">Change icon and profile information</p>
            </div>
        </div>
        <i id="profileAccordionIcon" class="fa-solid fa-chevron-right text-gray-400 transition-transform duration-300"></i>
    </div>

    <div id="profileFormWrapper" class="grid grid-rows-[0fr] opacity-0 transition-all duration-500 ease-in-out">
        <div class="overflow-hidden">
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

                <button type="submit" class="w-full bg-[#2F65FF] text-white font-bold py-3.5 px-4 rounded-xl shadow-sm hover:bg-blue-700 transition active:scale-[0.98]">
                    Save Changes
                </button>
            </form>
        </div>
    </div>

    <a href="javascript:void(0)" onclick="openHelpdeskModal()" class="bg-white p-4 rounded-2xl flex items-center justify-between shadow-sm border border-gray-100 mb-8 hover:border-[#2F65FF] transition cursor-pointer group mt-6">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center group-hover:bg-[#2F65FF] group-hover:text-white transition">
                <i class="fa-solid fa-headset"></i>
            </div>
            <div>
                <p class="font-bold text-sm text-gray-900">Help and Support</p>
                <p class="text-[10px] text-gray-400">Contact us if you have a problem</p>
            </div>
        </div>
        <i class="fa-solid fa-chevron-right text-gray-400 group-hover:text-[#2F65FF] transition"></i>
    </a>

    <form action="/logout" method="POST" class="mb-8">
        @csrf
        <button type="submit" class="w-full flex items-center justify-center gap-3 bg-white border border-red-500 text-red-500 font-bold py-3.5 px-4 rounded-xl shadow-sm hover:bg-red-50 transition active:scale-[0.98]">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            Log Out
        </button>
    </form>

</div>

<div id="helpdeskModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/40 backdrop-blur-sm transition-opacity">
    <div class="bg-white w-full max-w-sm rounded-[24px] shadow-2xl overflow-hidden transform scale-100 transition-transform">
        
        <div class="bg-[#2F65FF] p-6 text-center relative">
            <button onclick="closeHelpdeskModal()" class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-full bg-white/20 text-white hover:bg-white/30 transition" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
            
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-md">
                <i class="fa-solid fa-headset text-3xl text-[#2F65FF]"></i>
            </div>
            <h3 class="text-xl font-bold text-white tracking-tight">Need Help?</h3>
            <p class="text-blue-100 text-xs mt-1 font-medium">Choose a method to contact admin</p>
        </div>

        <div class="p-6 flex flex-col gap-3">
            <a href="https://wa.me/60137877998?text=Hi%20Admin,%20I%20need%20assistance%20regarding%20Kinetic-Vault." target="_blank" class="w-full flex items-center gap-4 p-4 rounded-2xl bg-emerald-50 border border-emerald-100 hover:bg-emerald-100 transition group">
                <div class="w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center shadow-sm group-hover:scale-110 transition">
                    <i class="fa-brands fa-whatsapp text-xl"></i>
                </div>
                <div>
                    <h4 class="font-bold text-emerald-900 text-[14px]">WhatsApp Admin</h4>
                    <p class="text-[11px] text-emerald-600 font-medium">Fastest response time</p>
                </div>
            </a>

            <a href="tel:+60137877998" class="w-full flex items-center gap-4 p-4 rounded-2xl bg-blue-50 border border-blue-100 hover:bg-blue-100 transition group">
                <div class="w-10 h-10 rounded-full bg-[#2F65FF] text-white flex items-center justify-center shadow-sm group-hover:scale-110 transition">
                    <i class="fa-solid fa-phone text-lg"></i>
                </div>
                <div>
                    <h4 class="font-bold text-blue-900 text-[14px]">Call Support</h4>
                    <p class="text-[11px] text-blue-600 font-medium">+60 13-787 7998</p>
                </div>
            </a>

            <a href="/report" class="w-full flex items-center gap-4 p-4 rounded-2xl bg-gray-50 border border-gray-100 hover:bg-gray-100 transition group">
                <div class="w-10 h-10 rounded-full bg-gray-600 text-white flex items-center justify-center shadow-sm group-hover:scale-110 transition">
                    <i class="fa-solid fa-triangle-exclamation text-lg"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-[14px]">Report an Issue</h4>
                    <p class="text-[11px] text-gray-500 font-medium">Submit a ticket via system</p>
                </div>
            </a>
        </div>
    </div>
</div>

<script>
    // ==========================================
    // NOTIFICATION TOGGLE LOGIC (UI ONLY)
    // ==========================================
    function toggleNotification() {
        const btn = document.getElementById('notificationToggleBtn');
        const statusText = document.getElementById('notificationStatusText');
        
        // If currently enabled (blue) -> switch to disabled (gray)
        if (btn.classList.contains('bg-[#2F65FF]')) {
            btn.classList.remove('bg-[#2F65FF]', 'justify-end');
            btn.classList.add('bg-gray-200', 'justify-start');
            
            statusText.innerText = "Currently Disabled";
            statusText.classList.remove('text-[#2F65FF]');
            statusText.classList.add('text-gray-400');
        } 
        // If currently disabled (gray) -> switch to enabled (blue)
        else {
            btn.classList.remove('bg-gray-200', 'justify-start');
            btn.classList.add('bg-[#2F65FF]', 'justify-end');
            
            statusText.innerText = "Currently Enabled";
            statusText.classList.remove('text-gray-400');
            statusText.classList.add('text-[#2F65FF]');
        }
    }

    // ==========================================
    // DARK MODE TOGGLE LOGIC (SMOOTH UI)
    // ==========================================
    // Newly added functional logic based on Notification Toggle
    function toggleDarkMode() {
        const btn = document.getElementById('darkModeToggleBtn');
        const statusText = document.getElementById('darkModeStatusText');
        
        // If currently active (blue) -> switch to inactive (gray)
        if (btn.classList.contains('bg-[#2F65FF]')) {
            btn.classList.remove('bg-[#2F65FF]', 'justify-end');
            btn.classList.add('bg-gray-200', 'justify-start');
            
            statusText.innerText = "Currently Disabled";
            statusText.classList.remove('text-[#2F65FF]');
            statusText.classList.add('text-gray-400');
        } 
        // If currently inactive (gray) -> switch to active (blue)
        else {
            btn.classList.remove('bg-gray-200', 'justify-start');
            btn.classList.add('bg-[#2F65FF]', 'justify-end');
            
            statusText.innerText = "Currently Enabled";
            statusText.classList.remove('text-gray-400');
            statusText.classList.add('text-[#2F65FF]');
        }
    }

    // CHANGE PROFILE ACCORDION LOGIC (Updated Smoothly)
    function toggleProfileForm() {
        const wrapper = document.getElementById('profileFormWrapper');
        const icon = document.getElementById('profileAccordionIcon');
        const header = document.getElementById('profileAccordionHeader');

        // (grid-rows-[0fr])
        if (wrapper.classList.contains('grid-rows-[0fr]')) {
            wrapper.classList.remove('grid-rows-[0fr]', 'opacity-0');
            wrapper.classList.add('grid-rows-[1fr]', 'opacity-100');
            icon.classList.remove('fa-chevron-right', 'text-gray-400');
            icon.classList.add('fa-chevron-down', 'text-[#2F65FF]');
            header.classList.remove('shadow-sm');
        } else {
            // Tutup form
            wrapper.classList.remove('grid-rows-[1fr]', 'opacity-100');
            wrapper.classList.add('grid-rows-[0fr]', 'opacity-0');
            icon.classList.remove('fa-chevron-down', 'text-[#2F65FF]');
            icon.classList.add('fa-chevron-right', 'text-gray-400');
            header.classList.add('shadow-sm');
        }
    }

    // ==========================================
    // HELPDESK MODAL CONTROLLER
    // ==========================================
    function openHelpdeskModal() {
        document.getElementById('helpdeskModal').classList.remove('hidden');
    }

    function closeHelpdeskModal() {
        document.getElementById('helpdeskModal').classList.add('hidden');
    }
</script>
@endsection