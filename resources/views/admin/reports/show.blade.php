@extends('layouts.admin')

@section('content')
<div class="p-6 max-w-xl mx-auto">
    <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-2 text-[#777587] mb-6 hover:text-gray-900 transition">
        <i class="fa-solid fa-arrow-left text-sm"></i>
        <span class="text-[14px] font-bold">Back to Reports</span>
    </a>

    <div class="bg-white rounded-[24px] border border-[#E0E0E0] shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-[18px] font-bold text-gray-900">Report Details</h2>
                <div class="flex gap-2">
                    <span class="px-3 py-1 bg-gray-50 text-[10px] font-bold rounded-full border border-gray-100 uppercase text-[#777587]">
                        {{ $report->status }}
                    </span>
                    <span class="px-3 py-1 bg-[#F4F7FF] text-[10px] font-bold rounded-full border border-blue-50 uppercase text-[#2F65FF]">
                        {{ $report->category }}
                    </span>
                </div>
            </div>

            <div class="space-y-4 mb-6">
                <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                     <span class="text-[14px] text-[#777587] font-medium">Locker</span>
                        <span class="text-[14px] text-gray-900 font-bold">
                             {{ $report->locker ? '#' . $report->locker->locker_code : 'N/A' }}
                        </span>
                </div>
                <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                    <span class="text-[14px] text-[#777587] font-medium">User</span>
                    <span class="text-[14px] text-gray-900 font-bold">{{ $report->user->name }}</span>
                </div>
                <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                    <span class="text-[14px] text-[#777587] font-medium">Reported</span>
                    <span class="text-[14px] text-gray-900 font-bold">{{ $report->created_at->diffForHumans() }}</span>
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-[16px] border border-gray-100 mb-6">
                <p class="text-[14px] text-gray-900 leading-relaxed font-medium">
                    "{{ $report->description }}"
                </p>
            </div>

            @if($report->attachment_path)
                <div class="mb-6">
                    <p class="text-[13px] font-bold text-gray-900 mb-2">Attached Image</p>
                    <div class="w-full h-[220px] bg-gray-100 rounded-[16px] border border-gray-200 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('storage/' . $report->attachment_path) }}" class="w-full h-full object-cover">
                    </div>
                </div>
            @endif

            <form action="{{ route('admin.reports.update', $report->id) }}" method="POST">
                @csrf
                <div class="mb-8">
                    <label class="text-[13px] font-bold text-gray-900 mb-2 block">Reply to User</label>
                    <textarea 
                        name="admin_reply"
                        class="w-full bg-white border border-[#2F65FF] rounded-[16px] p-4 text-[13px] focus:ring-4 focus:ring-blue-50 outline-none placeholder-gray-400 transition-all" 
                        rows="3" 
                        placeholder="Type your reply...">{{ $report->admin_reply }}</textarea>
                </div>

                <div class="flex gap-3">
                    {{-- Butang Remote Unlock (Contoh Button Putih) --}}
                    <button type="button" class="flex-1 bg-white border border-[#E0E0E0] py-3.5 rounded-[16px] font-bold text-gray-900 text-[14px] flex items-center justify-center gap-2 hover:bg-gray-50 transition active:scale-95">
                        <i class="fa-solid fa-lock-open text-sm text-gray-400"></i> Remote Unlock
                    </button>

                    {{-- Butang Update Status (Biru) --}}
                    <input type="hidden" name="status" value="{{ $report->status == 'pending' ? 'in_progress' : 'resolved' }}">
                    <button type="submit" class="flex-1 bg-[#2F65FF] py-3.5 rounded-[16px] font-bold text-white text-[14px] flex items-center justify-center gap-2 hover:bg-blue-700 shadow-lg shadow-blue-100 transition active:scale-95">
                        <i class="fa-solid fa-circle-check text-sm"></i> 
                        Mark as {{ $report->status == 'pending' ? 'Processing' : 'Resolved' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection