@extends('layouts.admin')

@section('content')
<div class="p-6">
    
    <!-- HEADER & BACK BUTTON -->
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.users.index') }}" class="w-8 h-8 flex items-center justify-center bg-white border border-gray-200 rounded-full text-gray-600 hover:bg-gray-50 transition shadow-sm shrink-0">
            <i class="fa-solid fa-arrow-left text-sm"></i>
        </a>
        <div class="min-w-0 flex-1">
            <h1 class="text-xl font-bold text-gray-900 tracking-tight truncate">User Details</h1>
            <p class="text-xs text-gray-500 mt-0.5 truncate">Manage user account and rental history</p>
        </div>
    </div>

    <!-- MAIN PROFILE CARD -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-6 overflow-hidden">
        
        <div class="p-5 flex flex-col gap-5 border-b border-gray-50">
            
            <!-- User Avatar & Core Info -->
            <div class="flex items-start gap-4">
                <!-- Avatar (Ditambah mt-1 supaya sejajar dengan teks atas) -->
                <div class="shrink-0 mt-0.5">
                    @if($user->profile_image)
                    <img src="{{ asset('storage/' . $user->profile_image) }}" 
                    alt="{{ $user->name }}" 
                    class="w-14 h-14 rounded-full object-cover shadow-sm border border-gray-100">
                    @else
                <div class="w-14 h-14 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-xl font-bold uppercase shadow-inner">
                        {{ substr($user->name, 0, 2) }}
                </div>
                    @endif
                </div>
                
                <div class="min-w-0 flex-1">
                    <!-- Status Badge (Kini diletakkan DI ATAS nama) -->
                    <div class="mb-1.5">
                        @if($user->status === 'active')
                            <span class="bg-green-100 text-green-700 text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider inline-block">Active</span>
                        @else
                            <span class="bg-red-100 text-red-700 text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider inline-block">Suspended</span>
                        @endif
                    </div>
                    
                    <!-- Nama Pengguna (Kini mempunyai ruang penuh) -->
                    <h2 class="text-lg font-bold text-gray-900 truncate leading-tight">{{ $user->name }}</h2>
                    
                    <!-- E-mel -->
                    <div class="flex items-center text-sm text-gray-500 mt-1">
                        <i class="fa-regular fa-envelope mr-2 shrink-0"></i>
                        <p class="truncate">{{ $user->email }}</p>
                    </div>
                </div>
            </div>

            <!-- Suspend/Unsuspend Action Button -->
            <form action="{{ route('admin.users.suspend', $user->id) }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="w-full flex justify-center items-center px-4 py-2.5 text-sm font-semibold rounded-xl border transition-all duration-200 {{ $user->status === 'active' ? 'border-red-200 text-red-600 bg-red-50 hover:bg-red-100' : 'border-green-200 text-green-600 bg-green-50 hover:bg-green-100' }}">
                    <i class="fa-solid {{ $user->status === 'active' ? 'fa-ban' : 'fa-check' }} mr-2"></i>
                    {{ $user->status === 'active' ? 'Suspend Account' : 'Reactivate Account' }}
                </button>
            </form>
        </div>

        <!-- ADDITIONAL DETAILS GRID -->
        <div class="p-5 sm:p-6 bg-gray-50/50">
            <div class="grid grid-cols-2 gap-y-5 gap-x-4">
                <div>
                    <p class="text-[10px] sm:text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Role</p>
                    <p class="text-sm font-medium text-gray-900 capitalize truncate">{{ $user->role ?? 'User' }}</p>
                </div>
                <div>
                    <p class="text-[10px] sm:text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Total Rentals</p>
                    <p class="text-sm font-medium text-gray-900 truncate">{{ $user->rentals->count() }} Times</p>
                </div>
                <div>
                    <p class="text-[10px] sm:text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Joined Date</p>
                    <p class="text-sm font-medium text-gray-900 truncate">{{ $user->created_at->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-[10px] sm:text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Phone Number</p>
                    <p class="text-sm font-medium text-gray-900 truncate">{{ $user->phone_number ?? 'Not provided' }}</p>
                </div>
            </div>
        </div>
    </div>
    <!-- RENTAL HISTORY SECTION -->
    <h3 class="text-sm font-bold text-gray-900 mb-3 px-1">Rental History</h3>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        
        @if($user->rentals->count() > 0)
            <div class="divide-y divide-gray-50">
                @foreach($user->rentals->sortByDesc('created_at') as $rental)
                <div class="p-4 hover:bg-gray-50 transition-colors flex justify-between items-center">
                    
                    <div class="flex items-center gap-4 min-w-0">
                        <!-- Locker Icon Box -->
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm shrink-0 {{ in_array($rental->status, ['Active', 'Overdue']) ? 'bg-[#2F65FF]/10 text-[#2F65FF]' : 'bg-gray-100 text-gray-500' }}">
                            <i class="fa-solid fa-box"></i>
                        </div>
                        
                        <div class="min-w-0">
                            <h4 class="text-sm font-bold text-gray-900 truncate">Locker #{{ $rental->locker->locker_code ?? 'N/A' }}</h4>
                            <p class="text-xs text-gray-500 mt-0.5 truncate">
                                {{ \Carbon\Carbon::parse($rental->start_time)->format('d M Y, h:i A') }} 
                                <i class="fa-solid fa-arrow-right mx-1 text-[10px]"></i> 
                                {{ \Carbon\Carbon::parse($rental->end_time)->format('h:i A') }}
                            </p>
                        </div>
                    </div>

                    <!-- Rental Status Badge -->
                    <div class="shrink-0 ml-2">
                        @if($rental->status === 'Active')
                            <span class="bg-blue-100 text-blue-700 text-[11px] font-bold px-2.5 py-1 rounded-md">Active</span>
                        @elseif($rental->status === 'Overdue')
                            <span class="bg-orange-100 text-orange-700 text-[11px] font-bold px-2.5 py-1 rounded-md">Overdue</span>
                        @else
                            <span class="bg-gray-100 text-gray-600 text-[11px] font-bold px-2.5 py-1 rounded-md">Completed</span>
                        @endif
                    </div>

                </div>
                @endforeach
            </div>
        @else
            <!-- Empty State if user has never rented -->
            <div class="p-8 text-center flex flex-col items-center justify-center">
                <div class="w-12 h-12 rounded-full bg-gray-50 flex items-center justify-center mb-3">
                    <i class="fa-solid fa-folder-open text-gray-300 text-xl"></i>
                </div>
                <h4 class="text-sm font-bold text-gray-900 mb-1">No Rental History</h4>
                <p class="text-xs text-gray-500">This user hasn't rented any lockers yet.</p>
            </div>
        @endif

    </div>

</div>
@endsection