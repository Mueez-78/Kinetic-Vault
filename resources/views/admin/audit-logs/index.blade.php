@extends('layouts.admin')

@section('content')
<div class="bg-[#F8FAFC] min-h-screen pb-24 font-['Inter']">

    <div class="bg-white px-6 py-6 border-b border-gray-100 flex items-center gap-4">
        <a href="/admin/dashboard" class="text-gray-900 hover:text-[#2F65FF] transition text-lg">
            <i class="fa-solid fa-chevron-left"></i>
        </a>
        <div>
            <h1 class="text-[22px] font-bold text-gray-900 tracking-tight">Audit Logs</h1>
            <p class="text-[13px] text-gray-500 mt-0.5">System access and activity history</p>
        </div>
    </div>

    <div class="p-6">
        
        <div class="relative mb-6">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
            </div>
            <input type="text" placeholder="Search logs, actions, or users..." class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#2F65FF] focus:border-transparent shadow-sm">
        </div>

        <div class="bg-white rounded-[20px] border border-gray-100 shadow-sm overflow-hidden">
    <div class="divide-y divide-gray-100">
        @forelse($logs as $log)
            <div onclick="openModal('{{ addslashes($log->description) }}', '{{ $log->user->name ?? 'System' }}', '{{ $log->created_at->format('d M, H:i') }}')" 
                 class="p-4 hover:bg-gray-50 transition flex items-start gap-4 cursor-pointer">
                
                <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 
                    {{ $log->action_type == 'System' ? 'bg-purple-100 text-purple-600' : 
                       ($log->action_type == 'Admin Action' ? 'bg-amber-100 text-amber-600' : 'bg-blue-100 text-blue-600') }}">
                    <i class="fa-solid {{ $log->action_type == 'System' ? 'fa-robot' : ($log->action_type == 'Admin Action' ? 'fa-user-shield' : 'fa-list-check') }}"></i>
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex justify-between items-start mb-1">
                        <p class="text-[14px] font-bold text-gray-900 truncate">
                            {{ $log->description }}
                        </p>
                        <span class="text-[11px] text-gray-500 whitespace-nowrap ml-2">
                            {{ $log->created_at->diffForHumans() }}
                        </span>
                    </div>
                    </div>
            </div> @empty
            @endforelse
    </div>
</div>
@endsection

<div id="auditModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black bg-opacity-50 p-4">
    <div class="bg-white rounded-3xl w-full max-w-sm p-6 shadow-2xl animate-in fade-in zoom-in duration-200">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Activity Details</h2>
        <div class="space-y-4">
            <div>
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Description</p>
                <p id="modalDesc" class="text-[14px] text-gray-800 font-medium mt-1"></p>
            </div>
            <div class="flex gap-8">
                <div>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">User</p>
                    <p id="modalUser" class="text-[14px] text-gray-800 font-medium mt-1"></p>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Time</p>
                    <p id="modalTime" class="text-[14px] text-gray-800 font-medium mt-1"></p>
                </div>
            </div>
        </div>
        <button onclick="closeModal()" class="w-full mt-8 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-2xl transition shadow-lg shadow-blue-200">
            Close
        </button>
    </div>
</div>

<script>
    function openModal(desc, user, time) {
        document.getElementById('modalDesc').innerText = desc;
        document.getElementById('modalUser').innerText = user;
        document.getElementById('modalTime').innerText = time;
        document.getElementById('auditModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('auditModal').classList.add('hidden');
    }
</script>