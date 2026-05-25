@extends('layouts.user')

{{-- 1. Kita masukkan ikon anak panah dan teks Receipt sekali harung menggunakan flexbox --}}
@section('page_title')
    <div class="flex items-center gap-3">
        <a href="/home" class="text-gray-900 hover:text-gray-600 transition inline-flex items-center">
            <i class="fa-solid fa-chevron-left text-[20px]"></i>
        </a>
        <span>Extend Time</span>
    </div>
@endsection

{{-- 2. Bahagian header_actions telah dipadam sepenuhnya supaya butang pangkah (X) hilang --}}

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
</style>

<div class="bg-[#F8FAFC] min-h-screen pb-24" style="font-family: 'Inter', sans-serif;">

    <div class="p-6">
        <div class="bg-[#EEF2FF] p-5 rounded-[20px] mb-6 shadow-sm border border-indigo-100">
            <div class="flex items-center gap-4 mb-2">
                <div class="w-12 h-12 rounded-[14px] bg-[#2F65FF] text-white flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-lock text-lg"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-[16px]">Locker #{{ $activeRental->locker->locker_code }}</h3>
                    <p class="text-[12px] text-gray-500 font-medium">Rate: RM{{ number_format($activeRental->locker->hourly_rate, 2) }} / hour</p>
                </div>
            </div>
            <div class="mt-4 bg-white/60 rounded-xl p-3 text-center">
                <p class="text-[11px] text-gray-500 font-semibold mb-1">Current Expiry Time</p>
                <p class="text-[14px] font-bold text-gray-800">{{ \Carbon\Carbon::parse($activeRental->end_time)->format('d M Y, h:i A') }}</p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-[20px] shadow-sm border border-gray-100">
            <h2 class="text-[14px] font-bold text-gray-900 mb-4">Add More Time</h2>
            
            <form action="/extend/process" method="POST">
                @csrf
                <input type="hidden" name="rental_id" value="{{ $activeRental->id }}">
                <input type="hidden" id="hourly_rate" value="{{ $activeRental->locker->hourly_rate }}">

                <div class="mb-6">
                    <label class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2 block">Select Duration (Hours)</label>
                    <select name="extend_hours" id="extend_hours" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-[#2F65FF] focus:border-[#2F65FF] block p-3 font-medium" required onchange="calculateTotal()">
                        <option value="1">1 Hour</option>
                        <option value="2">2 Hours</option>
                        <option value="3">3 Hours</option>
                        <option value="4">4 Hours</option>
                        <option value="5">5 Hours</option>
                    </select>
                </div>

                <div class="flex justify-between items-center mb-6 pt-4 border-t border-gray-100">
                    <span class="text-[13px] font-bold text-gray-500">Total Payment:</span>
                    <span class="text-xl font-black text-[#2F65FF]" id="display_total">RM{{ number_format($activeRental->locker->hourly_rate, 2) }}</span>
                </div>

                <button type="submit" class="w-full py-3.5 bg-[#2F65FF] rounded-[14px] text-[14px] font-bold text-white flex justify-center items-center gap-2 hover:bg-blue-700 transition shadow-sm">
                    <i class="fa-solid fa-credit-card"></i> Pay & Extend
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function calculateTotal() {
        let rate = parseFloat(document.getElementById('hourly_rate').value);
        let hours = parseInt(document.getElementById('extend_hours').value);
        let total = rate * hours;
        document.getElementById('display_total').innerText = 'RM' + total.toFixed(2);
    }
</script>
@endsection