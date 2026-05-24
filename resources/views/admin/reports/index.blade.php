
@extends('layouts.admin')

@section('content')
<div class="p-6">
    
    <div class="mb-6">
        <h2 class="text-[22px] font-bold text-gray-900 leading-tight">Reports</h2>
        <p class="text-[13px] text-[#777587] font-medium mt-0.5">Manage and resolve user issues</p>
    </div>

    <div class="flex bg-[#F4F7FF] p-1 rounded-[16px] mb-8 border border-[#E0E0E0]">
        <a href="?status=pending" class="flex-1 text-center py-2.5 rounded-[12px] text-[13px] font-bold transition-all {{ $status == 'pending' ? 'bg-white text-[#2F65FF] shadow-sm' : 'text-[#777587] hover:text-gray-900' }}">
            Pending ({{ $counts['pending'] }})
        </a>
        <a href="?status=in_progress" class="flex-1 text-center py-2.5 rounded-[12px] text-[13px] font-bold transition-all {{ $status == 'in_progress' ? 'bg-white text-[#2F65FF] shadow-sm' : 'text-[#777587] hover:text-gray-900' }}">
            In Progress ({{ $counts['in_progress'] }})
        </a>
        <a href="?status=resolved" class="flex-1 text-center py-2.5 rounded-[12px] text-[13px] font-bold transition-all {{ $status == 'resolved' ? 'bg-white text-[#2F65FF] shadow-sm' : 'text-[#777587] hover:text-gray-900' }}">
            Resolved ({{ $counts['resolved'] }})
        </a>
    </div>

    <div class="space-y-4">
    @forelse($reports as $report)
        {{-- Kad kini dibungkus dengan anchor tag supaya boleh ditekan --}}
        <a href="{{ route('admin.reports.show', $report->id) }}" class="block bg-white p-5 rounded-[20px] border border-[#E0E0E0] shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)] transition-all hover:border-[#2F65FF] group">
            <div class="flex items-start gap-4">
                
                <div class="w-12 h-12 rounded-[14px] flex items-center justify-center shrink-0 
                    {{ $report->category == 'hardware' ? 'bg-[#FEF2F2] text-red-500' : 'bg-[#F4F7FF] text-[#2F65FF]' }}">
                    @if($report->category == 'hardware')
                        <i class="fa-solid fa-screwdriver-wrench text-[18px]"></i>
                    @else
                        <i class="fa-solid fa-credit-card text-[18px]"></i>
                    @endif
                </div>

                <div class="flex-1">
                    <div class="flex justify-between items-start mb-0.5">
                        <h3 class="font-bold text-gray-900 text-[15px] leading-tight">
                            Locker {{ $report->locker ? '#' . $report->locker->locker_code : 'N/A' }}
                        </h3>
                        <span class="text-[10px] font-bold uppercase tracking-tight text-[#777587] bg-gray-50 px-2 py-0.5 rounded-full border border-gray-100">
                            {{ $report->status }}
                        </span>
                    </div>
                    
                    <p class="text-[12px] font-semibold text-[#2F65FF] mb-2">{{ $report->user->name }}</p>
                    
                    <div class="bg-gray-50 p-3 rounded-[12px] border border-gray-100 mb-3">
                        <p class="text-gray-900 text-[13px] leading-relaxed font-medium line-clamp-2">
                            "{{ $report->description }}"
                        </p>
                    </div>

                    <div class="flex items-center gap-1.5 text-[#777587]">
                        <i class="fa-regular fa-clock text-[11px]"></i>
                        <span class="text-[11px] font-medium">{{ $report->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                
                <div class="self-center text-gray-300 group-hover:text-[#2F65FF] transition-colors">
                    <i class="fa-solid fa-chevron-right text-sm"></i>
                </div>
            </div>
        </a>
    @empty
        <div class="bg-white p-12 rounded-[20px] border border-[#E0E0E0] border-dashed text-center">
            <p class="text-[13px] text-[#777587] font-bold">No {{ $status }} reports found.</p>
        </div>
    @endforelse
</div>
</div>
@endsection