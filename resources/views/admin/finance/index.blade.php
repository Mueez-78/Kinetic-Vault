@extends('layouts.admin')

@section('content')
<div class="bg-[#F8FAFC] min-h-screen pb-24 font-['Inter']">

    <div class="bg-white px-6 py-6 border-b border-gray-100 flex justify-between items-center">
        <div>
            <h1 class="text-[22px] font-bold text-gray-900 tracking-tight">Finance</h1>
            <p class="text-[13px] text-gray-500 mt-0.5">Revenue & transactions</p>
        </div>
        
        <a href="{{ route('admin.vouchers.index') }}" class="flex items-center gap-2 px-4 py-2 bg-[#2F65FF]/10 text-[#2F65FF] font-bold rounded-xl text-sm hover:bg-[#2F65FF]/20 transition">
            <i class="fa-solid fa-ticket"></i> Vouchers
        </a>
    </div>

    <div class="p-6">
        
        <div class="flex gap-2 overflow-x-auto pb-2 mb-4 scrollbar-hide">
            <button class="px-5 py-2 bg-[#2F65FF] text-white text-[13px] font-bold rounded-full whitespace-nowrap shadow-md shadow-blue-200">Today</button>
            <button class="px-5 py-2 bg-white border border-gray-200 text-gray-600 text-[13px] font-semibold rounded-full whitespace-nowrap shadow-sm hover:bg-gray-50">This Week</button>
            <button class="px-5 py-2 bg-white border border-gray-200 text-gray-600 text-[13px] font-semibold rounded-full whitespace-nowrap shadow-sm hover:bg-gray-50">This Month</button>
            <button class="px-5 py-2 bg-white border border-gray-200 text-gray-600 text-[13px] font-semibold rounded-full whitespace-nowrap shadow-sm hover:bg-gray-50">All Time</button>
        </div>

        <div class="bg-[#EEF2FF] rounded-[20px] p-6 mb-4 relative overflow-hidden">
            <p class="text-[13px] text-gray-600 font-medium mb-1 relative z-10">Total Revenue</p>
            <h2 class="text-4xl font-black text-gray-900 tracking-tight mb-2 relative z-10">RM {{ number_format($totalRevenue, 2) }}</h2>
            <div class="flex items-center text-emerald-600 text-[12px] font-bold relative z-10">
                <i class="fa-solid fa-arrow-trend-up mr-1.5"></i>
                <span>+18% from yesterday</span> </div>
            
            <div class="absolute right-5 top-1/2 -translate-y-1/2 w-14 h-14 bg-[#2F65FF] rounded-2xl flex items-center justify-center shadow-lg shadow-blue-200 rotate-3 z-0">
                <i class="fa-solid fa-dollar-sign text-white text-2xl font-black -rotate-3"></i>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-8">
            <div class="bg-white p-5 rounded-[20px] border border-gray-100 shadow-sm flex flex-col justify-between">
                <div class="w-8 h-8 bg-emerald-50 text-emerald-500 rounded-lg flex items-center justify-center mb-6">
                    <i class="fa-regular fa-credit-card text-sm"></i>
                </div>
                <div>
                    <p class="text-[12px] text-gray-500 font-medium mb-1">Rentals</p>
                    <p class="text-[20px] font-bold text-gray-900">RM {{ number_format($rentalRevenue, 2) }}</p>
                </div>
            </div>

            <div class="bg-white p-5 rounded-[20px] border border-gray-100 shadow-sm flex flex-col justify-between">
                <div class="w-8 h-8 bg-red-50 text-red-500 rounded-lg flex items-center justify-center mb-6">
                    <i class="fa-solid fa-arrow-trend-down text-sm"></i>
                </div>
                <div>
                    <p class="text-[12px] text-gray-500 font-medium mb-1">Penalties</p>
                    <p class="text-[20px] font-bold text-gray-900">RM {{ number_format($penaltyRevenue, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="flex justify-between items-end mb-4">
            <h3 class="font-bold text-[16px] text-gray-900">Recent Transactions</h3>
            <a href="#" class="text-[13px] font-semibold text-[#2F65FF] hover:underline">View All</a>
        </div>

        <div class="space-y-3">
            @forelse($recentTransactions as $transaction)
            <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
                
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl {{ $transaction->payment_status == 'Paid' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }} flex items-center justify-center font-bold text-lg">
                        <i class="fa-solid fa-dollar-sign"></i>
                    </div>
                    
                    <div>
                        <div class="flex items-center gap-2 mb-0.5">
                            <h4 class="font-bold text-[14px] text-gray-900">{{ $transaction->user->name ?? 'Unknown User' }}</h4>
                            
                            <span class="bg-gray-100 text-gray-600 text-[9px] font-bold px-2 py-0.5 rounded-full">
                                {{ $transaction->type ?? 'Rental' }}
                            </span>
                        </div>
                        
                        <p class="text-[11px] text-gray-500 font-medium">
                            Locker #{{ $transaction->locker_id ?? 'N/A' }} • {{ $transaction->created_at->format('h:i A') }}
                        </p>
                    </div>
                </div>

                <div class="text-right">
                    <p class="text-[15px] font-bold {{ $transaction->payment_status == 'Paid' ? 'text-gray-900' : 'text-red-500' }}">
                        {{ $transaction->payment_status == 'Paid' ? '+' : '-' }}RM {{ number_format($transaction->amount, 2) }}
                    </p>
                    <p class="text-[10px] font-bold {{ $transaction->payment_status == 'Paid' ? 'text-emerald-600' : 'text-red-500' }}">
                        {{ strtolower($transaction->payment_status) }}
                    </p>
                </div>

            </div>
            @empty
            <div class="text-center py-10 bg-white rounded-2xl border border-gray-100">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-receipt text-gray-400 text-xl"></i>
                </div>
                <p class="text-[13px] font-semibold text-gray-500">Tiada transaksi setakat ini.</p>
            </div>
            @endforelse
        </div>

    </div>
</div>

<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
@endsection