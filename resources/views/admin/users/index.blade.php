@extends('layouts.admin')

@section('content')
<div class="p-6">
    <!-- TABS WITH SLIDING ANIMATION -->
    <div class="relative flex bg-gray-100 p-1 rounded-xl mb-6 border border-gray-200">
        <!-- The moving white box (Sliding Indicator) -->
        <div id="tab-indicator" class="absolute top-1 bottom-1 w-[calc(33.33%-3px)] bg-white rounded-lg shadow-sm transition-transform duration-300 ease-out translate-x-0"></div>

        <button onclick="filterUsers('all', 0)" class="tab-btn relative z-10 flex-1 py-2 text-sm font-bold text-gray-900 transition-colors duration-300">All ({{ $totalUsers }})</button>
        <button onclick="filterUsers('active', 1)" class="tab-btn relative z-10 flex-1 py-2 text-sm font-semibold text-gray-500 transition-colors duration-300">Active ({{ $activeUsers }})</button>
        <button onclick="filterUsers('suspended', 2)" class="tab-btn relative z-10 flex-1 py-2 text-sm font-semibold text-gray-500 transition-colors duration-300">Suspended ({{ $suspendedUsers }})</button>
    </div>

    <!-- USER LIST -->
    <div class="space-y-4" id="users-container">
        @foreach($users as $user)
        <!-- 1. Added the 'relative' class here so it can use z-index -->
        <div class="user-card relative transition-all duration-300 ease-in-out opacity-100 scale-100 flex bg-white p-4 rounded-2xl border border-gray-100 justify-between items-center shadow-sm origin-top" data-status="{{ $user->status }}">
            
            <div class="flex items-center gap-4">
                @if($user->profile_image)
                <img src="{{ asset('storage/' . $user->profile_image) }}" 
                        alt="{{ $user->name }}" 
                        class="w-12 h-12 rounded-full object-cover border border-gray-200">
                        @else
                        <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-bold uppercase">
                        {{ substr($user->name, 0, 2) }}
                        </div>
                        @endif
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="font-bold text-gray-900">{{ $user->name }}</h3>
                        @if($user->status === 'suspended')
                            <span class="bg-red-600 text-white text-[10px] px-2 py-0.5 rounded-full">Suspended</span>
                        @endif
                    </div>
                    <!-- ACTIVE LOCKER LOGIC -->
                    @php
                        // Find if this user currently has an ongoing or overdue rental
                        $activeRental = $user->rentals->whereIn('status', ['Active', 'Overdue'])->first();
                    @endphp
                    
                    <p class="text-[11px] text-gray-500 mt-1 flex items-center gap-1.5">
                        @if($activeRental && $activeRental->locker)
                            <!-- If active rental exists, display the locker code in a blue badge -->
                            <span class="bg-[#2F65FF]/10 text-[#2F65FF] font-bold px-2 py-0.5 rounded-[5px]">
                                <i class="fa-solid fa-lock text-[9px] mr-1"></i>#{{ $activeRental->locker->locker_code }}
                            </span>
                        @else
                            <!-- If no active rental, display a gray default badge -->
                            <span class="bg-gray-100 text-gray-500 font-semibold px-2 py-0.5 rounded-[5px]">
                                No active locker
                            </span>
                        @endif
                        
                        <span class="text-gray-300">•</span> 
                        <span>{{ $user->rentals_count }} rentals</span>
                    </p>
                </div>
            </div>

            <div class="relative">
                <!-- 2. Added the z-50 toggle inside this button's onclick attribute -->
                <button onclick="
                    document.getElementById('drop-{{ $user->id }}').classList.toggle('hidden');
                    this.closest('.user-card').classList.toggle('z-50');
                " class="text-gray-400 p-2 hover:text-gray-600 transition">
                    <i class="fa-solid fa-ellipsis-vertical"></i>
                </button>
                
                <div id="drop-{{ $user->id }}" class="hidden absolute right-0 mt-2 w-40 bg-white rounded-xl shadow-lg border border-gray-100 z-50 overflow-hidden">
                    <a href="{{ route('admin.users.show', $user->id) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 border-b border-gray-50">View Details</a>
                    <form action="{{ route('admin.users.suspend', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50">
                            {{ $user->status === 'active' ? 'Suspend User' : 'Unsuspend User' }}
                        </button>
                    </form>
                </div>
            </div>

        </div>
        @endforeach
    </div>
</div>

<!-- JAVASCRIPT FOR TABS FILTER & ANIMATION -->
<script>
    function filterUsers(status, index) {
        // 1. Move the white box (sliding indicator) based on the clicked tab
        const indicator = document.getElementById('tab-indicator');
        indicator.style.transform = `translateX(${index * 100}%)`;

        // 2. Change button text color (Dark text for active tab, gray for inactive)
        const buttons = document.querySelectorAll('.tab-btn');
        buttons.forEach((btn, i) => {
            if (i === index) {
                btn.classList.replace('text-gray-500', 'text-gray-900');
                btn.classList.replace('font-semibold', 'font-bold');
            } else {
                btn.classList.replace('text-gray-900', 'text-gray-500');
                btn.classList.replace('font-bold', 'font-semibold');
            }
        });

        // 3. Filter the user list with Fade & Scale animations
        const cards = document.querySelectorAll('.user-card');
        cards.forEach(card => {
            const cardStatus = card.getAttribute('data-status');
            
            if (status === 'all' || cardStatus === status) {
                // Show card: Restore display flex first, then apply animations
                card.style.display = 'flex';
                setTimeout(() => {
                    card.classList.remove('opacity-0', 'scale-95', 'h-0', 'py-0', 'my-0', 'border-0');
                    card.classList.add('opacity-100', 'scale-100', 'p-4', 'mb-4', 'border');
                }, 10);
            } else {
                // Hide card: Apply fade out and scale down animations first
                card.classList.remove('opacity-100', 'scale-100', 'p-4', 'mb-4', 'border');
                card.classList.add('opacity-0', 'scale-95', 'h-0', 'py-0', 'my-0', 'border-0');
                
                // Wait for the animation to finish (300ms) before hiding the element completely
                setTimeout(() => {
                    if(card.classList.contains('opacity-0')) {
                        card.style.display = 'none';
                    }
                }, 300);
            }
        });
    }
</script>
@endsection