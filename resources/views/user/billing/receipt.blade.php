@extends('layouts.user')

{{-- 1. Kita masukkan ikon anak panah dan teks Receipt sekali harung menggunakan flexbox --}}
@section('page_title')
    <div class="flex items-center gap-3">
        <a href="/my-rentals" class="text-gray-900 hover:text-gray-600 transition inline-flex items-center">
            <i class="fa-solid fa-chevron-left text-[20px]"></i>
        </a>
        <span>Receipt</span>
    </div>
@endsection

{{-- 2. Bahagian header_actions telah dipadam sepenuhnya supaya butang pangkah (X) hilang --}}

@section('content')
<div class="px-6 py-6">
    <div class="max-w-md mx-auto">

        <div class="bg-white rounded-[16px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden border border-gray-100">
            <div class="p-8 text-center">
                
                <div class="mx-auto mb-4 flex justify-center">
                    <img src="{{ asset('images/lock.png') }}" alt="Kinetic Vault Lock" class="w-6 h-auto object-contain">
                </div>
                
                <h2 class="font-bold text-[18px] text-black tracking-[1.8px] uppercase">Kinetic Vault</h2>
                <p class="text-[13px] font-medium text-gray-400 mt-2">Payment Successful</p>
                
                <div class="my-6 border-t border-gray-200"></div>

                <div class="space-y-3.5 text-left">
                    <div class="flex justify-between items-center">
                        <span class="text-[13px] text-gray-400">Booking ID</span>
                        <span class="text-[13px] font-medium text-[#2F65FF] underline">{{ $receipt->receipt_number }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[13px] text-gray-400">Locker Type</span>
                        <span class="text-[13px] font-medium text-gray-900">{{ $payment->rental->locker->locker_code }} ({{ $payment->rental->locker->size }})</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[13px] text-gray-400">Payment Method</span>
                        <span class="text-[13px] font-medium text-gray-900">ToyyibPay (FPX)</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[13px] text-gray-400">Date</span>
                        <span class="text-[13px] font-medium text-gray-900">{{ \Carbon\Carbon::parse($payment->paid_at)->format('d F Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[13px] text-gray-400">Time</span>
                        <span class="text-[13px] font-medium text-gray-900">{{ \Carbon\Carbon::parse($payment->paid_at)->format('h:i A') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[13px] text-gray-400">Duration</span>
                        <span class="text-[13px] font-medium text-gray-900">
                            {{ \Carbon\Carbon::parse($payment->rental->start_time)->diffInHours(\Carbon\Carbon::parse($payment->rental->end_time)) }} Hours
                        </span>
                    </div>
                </div>

                <div class="my-6 border-t border-gray-200"></div>

                <div class="space-y-3 text-left mb-2">
                    <div class="flex justify-between items-center">
                        <span class="text-[13px] text-gray-400">Subtotal</span>
                        <span class="text-[13px] font-medium text-gray-900">RM{{ number_format($payment->amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[13px] text-gray-400">Discount Code (none)</span>
                        <span class="text-[13px] font-medium text-gray-900">-RM0.00</span>
                    </div>
                    
                    <div class="pt-4 mt-4 border-t border-gray-200 flex justify-between items-center">
                        <span class="text-[14px] font-bold text-black">Total Paid</span>
                        <span class="text-[14px] font-bold text-black">RM{{ number_format($payment->amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mt-6">
            <button onclick="window.print()" class="py-3 bg-white border border-gray-200 rounded-[12px] text-[14px] font-semibold text-black flex justify-center items-center gap-2 shadow-sm hover:bg-gray-50 transition">
                <i class="fa-solid fa-share-nodes text-[15px]"></i> Share
            </button>
            <button onclick="window.print()" class="py-3 bg-[#2F65FF] rounded-[12px] text-[14px] font-semibold text-white flex justify-center items-center gap-2 shadow-[0_4px_14px_0_rgba(47,101,255,0.39)] hover:bg-blue-700 transition">
                <i class="fa-solid fa-download text-[15px]"></i> Download
            </button>
        </div>
    </div>
</div>
@endsection