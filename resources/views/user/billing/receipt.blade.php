@extends('layouts.user')

@section('content')
<style>
    /* Tambah font Space Grotesk khas untuk tajuk seperti di Figma */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap');
</style>

<div class="bg-[#F8FAFC] min-h-screen py-10 px-6 font-['Inter']">
    <div class="max-w-md mx-auto">
        
        <a href="/my-rentals" class="flex items-center text-gray-900 text-[15px] font-semibold mb-6 hover:text-gray-600 transition">
            <i class="fa-solid fa-chevron-left mr-3 text-sm"></i> Receipt
        </a>

        <div class="bg-white rounded-[16px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden border border-gray-100">
            <div class="p-8 text-center">
                
                <div class="mx-auto mb-4 flex justify-center">
                    <img src="{{ asset('images/lock.png') }}" alt="Kinetic Vault Lock" class="w-6 h-auto object-contain">
                </div>
                
                <h2 class="font-['Space_Grotesk'] text-[18px] font-bold text-black tracking-[1.8px] uppercase">Kinetic Vault</h2>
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
                            {{ \Carbon\Carbon::parse($payment->rental->end_time)->diffInHours(\Carbon\Carbon::parse($payment->rental->start_time)) }} Hours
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