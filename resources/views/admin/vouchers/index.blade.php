@extends('layouts.admin')

@section('content')
<div class="bg-[#F8FAFC] min-h-screen pb-24 font-['Inter']">

    <div class="bg-white px-6 py-6 border-b border-gray-100 flex justify-between items-center">
        <div>
            <h1 class="text-[22px] font-bold text-gray-900 tracking-tight">Vouchers</h1>
            <p class="text-[13px] text-gray-500 mt-0.5">Manage promo codes and discounts</p>
        </div>
    </div>

    <div class="p-6">
        
        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-600 p-3 rounded-xl text-sm font-semibold mb-4 border border-emerald-100">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 text-red-600 p-3 rounded-xl text-sm font-semibold mb-4 border border-red-100">
                Please double-check the information you filled in. Make sure the code is unique and the date is valid.
            </div>
        @endif

        <div class="bg-white p-5 rounded-[20px] shadow-sm border border-gray-100 mb-8">
            <h3 class="font-bold text-gray-900 mb-4 text-[15px]">Create New Voucher</h3>
            
            <form action="{{ route('admin.vouchers.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[12px] font-semibold text-gray-600 mb-1">Voucher Code</label>
                    <input type="text" name="code" placeholder="e.g. MERDEKA50" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm uppercase focus:ring-2 focus:ring-[#2F65FF]">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[12px] font-semibold text-gray-600 mb-1">Discount (RM)</label>
                        <input type="number" step="0.10" name="discount_amount" placeholder="5.00" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-[#2F65FF]">
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-gray-600 mb-1">Usage Limit</label>
                        <input type="number" name="usage_limit" placeholder="100" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-[#2F65FF]">
                    </div>
                </div>

                <div>
                    <label class="block text-[12px] font-semibold text-gray-600 mb-1">Expiry Date</label>
                    <input type="datetime-local" name="expires_at" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-[#2F65FF]">
                </div>

                <button type="submit" class="w-full py-3 bg-[#2F65FF] text-white font-bold rounded-xl text-[14px] hover:bg-blue-700 transition">
                    Generate Voucher
                </button>
            </form>
        </div>

        <h3 class="font-bold text-gray-900 mb-4 text-[15px]">Active Vouchers</h3>
        <div class="space-y-3">
            @forelse($vouchers as $voucher)
                @php
                    // Logik status ringkas
                    $isExpired = \Carbon\Carbon::now()->greaterThan($voucher->expires_at);
                    $isFullyRedeemed = $voucher->used_count >= $voucher->usage_limit;
                    $statusColor = ($isExpired || $isFullyRedeemed) ? 'bg-red-50 text-red-600' : 'bg-emerald-50 text-emerald-600';
                    $statusText = $isExpired ? 'Expired' : ($isFullyRedeemed ? 'Fully Redeemed' : 'Active');
                @endphp

                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex justify-between items-center relative overflow-hidden">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-[#2F65FF]/10 text-[#2F65FF] rounded-xl flex items-center justify-center border border-blue-100 border-dashed">
                            <i class="fa-solid fa-ticket text-xl"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <h4 class="font-bold text-[15px] text-gray-900 tracking-tight">{{ $voucher->code }}</h4>
                                <span class="{{ $statusColor }} text-[9px] font-bold px-2 py-0.5 rounded-md">
                                    {{ $statusText }}
                                </span>
                            </div>
                            <p class="text-[12px] font-medium text-gray-500">
                                RM {{ number_format($voucher->discount_amount, 2) }} off • {{ $voucher->used_count }}/{{ $voucher->usage_limit }} used
                            </p>
                            <p class="text-[10px] text-gray-400 mt-0.5">Exp: {{ \Carbon\Carbon::parse($voucher->expires_at)->format('d M Y, h:i A') }}</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.vouchers.destroy', $voucher->id) }}" method="POST" onsubmit="return confirm('Pasti mahu padam baucar ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-300 hover:text-red-500 hover:bg-red-50 transition">
                            <i class="fa-solid fa-trash-can text-sm"></i>
                        </button>
                    </form>
                </div>
            @empty
                <div class="text-center py-8 bg-white rounded-2xl border border-gray-100">
                    <p class="text-[13px] font-semibold text-gray-500">No vouchers found.</p>
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection