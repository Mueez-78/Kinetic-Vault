@extends('layouts.user')

@section('page_title', 'Notification')

@section('content')
<div class="bg-[#F8FAFC] min-h-screen pb-24">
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
            <div onclick="openNotificationModal('{{ $noti->noti_id }}', '{{ addslashes($noti->title) }}', '{{ addslashes($noti->message) }}', {{ $noti->is_read }})"
                 id="noti-{{ $noti->noti_id }}"
                 class="p-5 rounded-[16px] flex gap-4 transition-all cursor-pointer border 
                        {{ $noti->is_read == 1 ? 'bg-white shadow-sm border-gray-100' : 'bg-[#EEF2FF] border-blue-50' }}">
            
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
                             @if(str_contains(strtolower($noti->title), 'unlock') || str_contains(strtolower($noti->title), 'open'))
                                 <img src="{{ asset('images/unlock.png') }}" alt="Unlock Icon" class="w-[22px] h-[22px] object-contain">
                             @else
                                 <img src="{{ asset('images/lock.png') }}" alt="Lock Icon" class="w-[22px] h-[22px] object-contain">
                             @endif
                     @endswitch
                 </div>
                 
                 <div class="flex-1">
                     <h3 class="text-[14px] font-bold text-gray-900 mb-1">{{ $noti->title }}</h3>
                     <p class="text-[12px] text-gray-500 leading-relaxed font-medium">{{ $noti->message }}</p>
                     <span class="text-[10px] text-gray-400 font-semibold block mt-3">{{ $noti->created_at->diffForHumans() }}</span>
                 </div>
            </div>
            @empty
                <div class="text-center py-20 text-gray-400 font-bold">No notifications yet.</div>
            @endforelse
        </div>

    </div>
</div>

<div id="notificationModal" class="hidden fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm transition-opacity">
    <div class="bg-white p-6 rounded-3xl w-full max-w-sm shadow-xl">
        <h3 id="modalTitle" class="text-[16px] font-bold text-gray-900"></h3>
        <p id="modalMessage" class="mt-3 text-[13px] text-gray-500 leading-relaxed"></p>
        
        <div class="flex gap-3 mt-8">
            <button id="markReadBtn" class="flex-1 py-3 bg-[#2F65FF] text-white rounded-2xl text-[13px] font-bold hover:bg-blue-700 transition">
                Mark as Read
            </button>
            <button onclick="closeModal()" class="flex-1 py-3 bg-gray-100 text-gray-600 rounded-2xl text-[13px] font-bold hover:bg-gray-200 transition">
                Close
            </button>
        </div>
    </div>
</div>

<script>
    function openNotificationModal(id, title, message, isRead) {
        document.getElementById('modalTitle').innerText = title;
        document.getElementById('modalMessage').innerText = message;
        
        const markReadBtn = document.getElementById('markReadBtn');
        const modal = document.getElementById('notificationModal');
        
        if (isRead == 1) {
            markReadBtn.style.display = 'none';
        } else {
            markReadBtn.style.display = 'block';
            markReadBtn.onclick = function() {
                // Disable button to prevent double submission
                this.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';
                this.disabled = true;
                
                // 1. Use relative path starting with '/' to avoid HTTP/HTTPS mixed content issues on VPS
                fetch("/notifications/mark-read/" + id, {
                    method: 'POST',
                    headers: { 
                        'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                        'Content-Type': 'application/json',
                        'Accept': 'application/json' // Inform Laravel that this is an AJAX request
                    }
                })
                .then(response => {
                    // 2. Check if the server returns an error (e.g., 500 Server Error or 419 Page Expired)
                    if (!response.ok) {
                        throw new Error('Server error: ' + response.status);
                    }
                    return response.json(); // Or leave empty if no data is returned
                })
                .then(() => {
                    // 3. Reload the page only if the request is successful
                    window.location.reload();
                })
                .catch(error => {
                    // 4. Catch errors so the button doesn't get stuck indefinitely
                    console.error('Fetch Error:', error);
                    alert('Failed to update status. Please check the error console.');
                    
                    // Revert the button to its original state so the user can try again
                    this.innerHTML = 'Mark as Read';
                    this.disabled = false;
                });
            };
        }
        
        // Show modal using Tailwind class
        modal.classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('notificationModal').classList.add('hidden');
    }
</script>
@endsection