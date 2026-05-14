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
                    <div class="p-4 hover:bg-gray-50 transition flex items-start gap-4">
                        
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
                            
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[12px] text-gray-500 font-medium mt-1">
                                <div class="flex items-center gap-1">
                                    <i class="fa-regular fa-user"></i>
                                    {{ $log->user ? $log->user->name : 'System / Guest' }}
                                </div>
                                <div class="flex items-center gap-1">
                                    <i class="fa-solid fa-tag"></i>
                                    {{ $log->action_type }}
                                </div>
                        
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="p-8 text-center">
                        <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fa-solid fa-file-signature text-gray-400 text-xl"></i>
                        </div>
                        <p class="text-[13px] font-semibold text-gray-500">No activity record yet.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection