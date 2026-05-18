@extends('layouts.user')

@section('content')
<style>
    /* Import Inter font only as Space Grotesk is not used here */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
</style>

<div class="bg-[#F8FAFC] min-h-screen pb-24 font-['Inter']">
    <div class="max-w-md mx-auto px-6 pt-10">
        
        <div class="mb-4">
            <h1 class="text-[20px] font-semibold text-black">Notification</h1>
        </div>
        
        <div class="border-t border-gray-200 mb-6"></div>

        <div class="flex justify-between items-center mb-6">
            
            @if($unreadCount > 0)
                <div class="bg-[#2F65FF] text-white px-4 py-1 rounded-[20px] text-[13px] font-semibold">
                    {{ $unreadCount }} New
                </div>
            @else
                <div class="bg-gray-200 text-gray-500 px-4 py-1 rounded-[20px] text-[13px] font-semibold">
                    0 New
                </div>
            @endif

            <div class="flex items-center gap-4">
                
                @if($unreadCount > 0)
                    <form action="{{ route('notifications.markAllRead') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-[#2F65FF] text-[14px] font-semibold hover:underline">
                            Mark all read
                        </button>
                    </form>
                @endif
                
                @if($notifications->count() > 0)
                    <form action="{{ route('notifications.clearAll') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete all notifications?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 text-[14px] font-semibold hover:underline flex items-center gap-1.5">
                            <i class="fa-regular fa-trash-can"></i> Clear
                        </button>
                    </form>
                @endif

            </div>
        </div>

        <div class="space-y-4">
            @forelse($notifications as $noti)
                
                <div class="p-5 rounded-[16px] flex gap-4 {{ $noti->is_read == 0 ? 'bg-[#EEF2FF]' : 'bg-white shadow-[0_2px_15px_rgb(0,0,0,0.04)]' }}">
                    
                    <div class="flex-shrink-0 mt-0.5">
                        @switch($noti->type)
                            @case('Payment')
                            @case('Rental')
                                <i class="fa-regular fa-circle-check text-[22px] text-black"></i>
                                @break

                            @case('Reminder')
                                <i class="fa-regular fa-clock text-[22px] text-black"></i>
                                @break

                            @case('Reply')
                                <i class="fa-regular fa-comment text-[22px] text-[#2F65FF]"></i>
                                @break

                            @case('Penalty')
                                <i class="fa-solid fa-triangle-exclamation text-[22px] text-red-600"></i>
                                @break

                            @default
                                <i class="fa-regular fa-bell text-[22px] text-black"></i>
                        @endswitch
                    </div>

                    <div class="flex-1">
                        <h3 class="text-[15px] font-semibold text-black mb-1">{{ $noti->title }}</h3>
                        <p class="text-[13px] text-gray-700 leading-snug">{{ $noti->message }}</p>
                        
                        <span class="text-[11px] text-gray-500 font-medium block mt-3">
                            {{ $noti->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>

            @empty
                <div class="text-center py-24">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                        <i class="fa-regular fa-bell-slash text-2xl"></i>
                    </div>
                    <p class="text-[14px] text-gray-500 font-semibold">No notifications available yet.</p>
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection