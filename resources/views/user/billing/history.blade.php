@extends('layouts.user')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
</style>

<div class="bg-[#F8FAFC] min-h-screen pb-24" style="font-family: 'Inter', sans-serif;">

    <div class="bg-[#F8FAFC] px-6 py-6 border-b border-gray-200 mb-6">
        <h1 class="text-[22px] font-bold text-black tracking-tight">Payment History</h1>
    </div>

    <div class="px-6">
        
        <div class="flex bg-gray-200/60 p-1.5 rounded-[14px] mb-8 shadow-sm">
            <a href="/my-rentals" class="flex-1 py-2.5 text-[14px] font-semibold text-gray-600 hover:text-black transition flex items-center justify-center">Active</a>
            
            <button class="flex-1 py-2.5 bg-white rounded-[10px] text-[14px] font-bold text-black shadow-sm">History</button>
        </div>

        <div class="bg-[#EEF2FF] p-6 rounded-[16px] mb-8 border border-indigo-50/50 flex justify-between items-center shadow-sm">
            <div>
                <p class="text-[14px] font-medium text-gray-500 mb-1">Total Spent</p>
                <h2 class="text-[28px] font-bold text-black">RM{{ number_format($totalSpent, 2) }}</h2>
            </div>
            <div class="w-14 h-12 rounded-[10px] bg-[#2F65FF] text-white flex items-center justify-center shadow-md">
                <i class="fa-solid fa-wallet text-xl"></i>
            </div>
        </div>

        <h3 class="text-[16px] font-bold text-black mb-4">Recent Receipt</h3>

        <div class="space-y-3.5">
            @forelse($payments as $payment)
            
            <a href="/receipt/{{ $payment->id }}" class="bg-white p-4 rounded-[14px] shadow-[0_2px_12px_rgb(0,0,0,0.04)] border border-gray-100 flex items-center justify-between hover:shadow-md transition block">
                
                <div class="flex items-center gap-4">
                    <div class="w-7 h-7 flex-shrink-0 flex items-center justify-center">
                        <img src="{{ asset('images/bill.png') }}" alt="Receipt" class="w-full h-full object-contain">
                    </div>
                    
                    <div>
                        <h4 class="font-medium text-black text-[15px] leading-tight">Locker #{{ $payment->rental->locker->locker_code ?? 'N/A' }}</h4>
                        <p class="text-[13px] text-gray-400 mt-1">
                            {{ \Carbon\Carbon::parse($payment->paid_at)->format('M d, Y') }} - 
                            @if($payment->rental)
                                {{ \Carbon\Carbon::parse($payment->rental->end_time)->diffInHours(\Carbon\Carbon::parse($payment->rental->start_time)) }} hours
                            @else
                                N/A
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="font-bold text-black text-[15px]">RM{{ number_format($payment->amount, 2) }}</span>
                    <i class="fa-solid fa-chevron-right text-gray-400 text-sm"></i>
                </div>
            </a>
            
            @empty
            <div class="text-center bg-white p-8 rounded-[14px] border border-gray-100 shadow-sm">
                <i class="fa-solid fa-box-open text-3xl text-gray-300 mb-3"></i>
                <p class="text-[14px] font-medium text-gray-500">No payment history found.</p>
            </div>
            @endforelse
            
        </div>
    </div>
</div>
@endsection