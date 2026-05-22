@extends('layouts.user')

@section('page_title', 'Notification')

@section('content')
<div class="p-6">

    <div class="flex justify-between items-center mb-6">
        
        @if($unreadCount > 0)
            <div class="bg-[#2F65FF] text-white px-4 py-1.5 rounded-full text-[12px] font-bold shadow-sm">
                {{ $unreadCount }} New
            </div>
        @else
            <div class="bg-gray-100 text-gray-500 px-4 py-1.5 rounded-full text-[12px] font-bold">
                0 New
            </div>
        @endif

        <div class="flex items-center gap-4">
            
            @if($unreadCount > 0)
                <form action="{{ route('notifications.markAllRead') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-[#2F65FF] text-[13px] font-bold hover:text-blue-700 transition">
                        Mark all read
                    </button>
                </form>
            @endif
            
            @if($notifications->count() > 0)
                <form action="{{ route('notifications.clearAll') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete all notifications?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 text-[13px] font-bold hover:text-red-600 transition flex items-center gap-1.5">
                        <i class="fa-regular fa-trash-can"></i> Clear
                    </button>
                </form>
            @endif

        </div>
    </div>

    <div class="space-y-3">
        @forelse($notifications as $noti)
            
            <div class="p-5 rounded-[16px] flex gap-4 transition-all {{ $noti->is_read == 0 ? 'bg-[#EEF2FF] border border-blue-50' : 'bg-white shadow-sm border border-gray-100' }}">
                
                <div class="flex-shrink-0 mt-0.5">
                    @switch($noti->type)
                        @case('Payment')
                        @case('Rental')
                            <i class="fa-regular fa-circle-check text-[22px] text-gray-800"></i>
                            @break

                        @case('Reminder')
                            <i class="fa-regular fa-clock text-[22px] text-gray-800"></i>
                            @break

                        @case('Reply')
                            <i class="fa-regular fa-comment text-[22px] text-[#2F65FF]"></i>
                            @break

                        @case('Penalty')
                            <i class="fa-solid fa-triangle-exclamation text-[22px] text-red-500"></i>
                            @break

                        @default
                            <i class="fa-regular fa-bell text-[22px] text-gray-800"></i>
                    @endswitch
                </div>

                <div class="flex-1">
                    <h3 class="text-[14px] font-bold text-gray-900 mb-1">{{ $noti->title }}</h3>
                    <p class="text-[12px] text-gray-500 leading-relaxed font-medium">{{ $noti->message }}</p>
                    
                    <span class="text-[10px] text-gray-400 font-semibold block mt-3">
                        {{ $noti->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>

        @empty
            <div class="text-center py-20">
                <div class="w-16 h-16 bg-white border border-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300 shadow-sm">
                    <i class="fa-regular fa-bell-slash text-2xl"></i>
                </div>
                <p class="text-[13px] font-bold text-gray-500">No notifications available yet.</p>
            </div>
        @endforelse
    </div>

</div>
@endsection