@extends('layouts.user')
@section('page_title')
    <div class="flex items-center gap-3">
        <a href="/home" class="text-gray-900 hover:text-gray-600 transition inline-flex items-center">
            <i class="fa-solid fa-chevron-left text-[20px]"></i>
        </a>
        <span>Report Issue</span>
    </div>
@endsection
@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
</style>

<div class="bg-[#F8FAFC] min-h-screen pb-24" style="font-family: 'Inter', sans-serif;">
    <div class="p-6">
        
        @if($hasActiveRental)
            
            @if (session('success'))
                <div class="mb-5 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-start shadow-sm">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-500 flex items-center justify-center flex-shrink-0 mr-3 mt-0.5">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <h3 class="text-[13px] font-bold text-emerald-800">Success!</h3>
                        <p class="text-[12px] font-medium text-emerald-600 mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-50 rounded-2xl">
                        <ul class="list-disc list-inside text-xs text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <h2 class="text-[13px] font-bold text-gray-900 mb-4 px-1">Select Issue Category</h2>
                
                <div class="space-y-3 mb-8" id="category-container">
                    <label onclick="selectCategory(this)" class="category-card flex items-center p-4 bg-white border border-gray-100 rounded-2xl cursor-pointer transition-all shadow-sm hover:border-[#2F65FF] hover:bg-blue-50/30">
                        <input type="radio" name="category" value="hardware" class="hidden">
                        <div class="icon-box w-12 h-12 bg-red-50 text-red-500 rounded-xl flex items-center justify-center mr-4">
                            <i class="fa-solid fa-microchip"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-gray-900 text-[14px]">Hardware Jam</p>
                            <p class="text-[11px] text-gray-500 font-medium">Locker door stuck or not responding</p>
                        </div>
                    </label>

                    <label onclick="selectCategory(this)" class="category-card flex items-center p-4 bg-white border border-gray-100 rounded-2xl cursor-pointer transition-all shadow-sm hover:border-[#2F65FF] hover:bg-blue-50/30">
                        <input type="radio" name="category" value="payment" class="hidden">
                        <div class="icon-box w-12 h-12 bg-blue-50 text-[#2F65FF] rounded-xl flex items-center justify-center mr-4">
                            <i class="fa-solid fa-credit-card"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-gray-900 text-[14px]">Payment Issue</p>
                            <p class="text-[11px] text-gray-500 font-medium">Payment deducted but locker not unlocked</p>
                        </div>
                    </label>

                    <label onclick="selectCategory(this)" class="category-card flex items-center p-4 bg-white border border-gray-100 rounded-2xl cursor-pointer transition-all shadow-sm hover:border-[#2F65FF] hover:bg-blue-50/30">
                        <input type="radio" name="category" value="item_behind" class="hidden">
                        <div class="icon-box w-12 h-12 bg-emerald-50 text-emerald-500 rounded-xl flex items-center justify-center mr-4">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-gray-900 text-[14px]">Left Item Behind</p>
                            <p class="text-[11px] text-gray-500 font-medium">Forgot an item inside the locker</p>
                        </div>
                    </label>

                    <label onclick="selectCategory(this)" class="category-card flex items-center p-4 bg-white border border-gray-100 rounded-2xl cursor-pointer transition-all shadow-sm hover:border-[#2F65FF] hover:bg-blue-50/30">
                        <input type="radio" name="category" value="others" class="hidden">
                        <div class="icon-box w-12 h-12 bg-amber-50 text-amber-500 rounded-xl flex items-center justify-center mr-4">
                            <i class="fa-solid fa-ellipsis"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-gray-900 text-[14px]">Others Issue</p>
                            <p class="text-[11px] text-gray-500 font-medium">Any other problem not listed above</p>
                        </div>
                    </label>
                </div>

                <h2 class="text-[13px] font-bold text-gray-900 mb-2 px-1">Describe the Issue</h2>
                <div class="mb-8">
                    <textarea 
                        name="description" 
                        rows="4" 
                        class="w-full bg-white border border-gray-100 rounded-2xl p-4 text-[13px] focus:ring-2 focus:ring-[#2F65FF] focus:border-transparent shadow-sm outline-none placeholder-gray-400" 
                        placeholder="Please provide details about the issue you're experiencing"></textarea>
                </div>

                <h2 class="text-[13px] font-bold text-gray-900 mb-2 px-1">Attach File</h2>
                <div class="mb-10">
                    <label id="file-upload-label" class="w-full flex items-center justify-center border-2 border-dashed border-gray-200 bg-white rounded-2xl py-6 cursor-pointer hover:border-[#2F65FF] transition group">
                        
                        <input type="file" name="attachment" class="hidden" onchange="showFileName(this)">
                        
                        <div class="text-center" id="file-upload-content">
                            <i class="fa-solid fa-paperclip text-gray-400 group-hover:text-[#2F65FF] mb-2 text-lg"></i>
                            <p class="text-[11px] text-gray-500 font-bold group-hover:text-[#2F65FF]">Attach File or Photo</p>
                        </div>
                    </label>
                </div>

                <button type="submit" class="w-full bg-[#2F65FF] hover:bg-blue-700 text-white font-bold py-4 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-200 transition active:scale-[0.98]">
                    <i class="fa-solid fa-paper-plane mr-2"></i> Submit Report
                </button>
            </form>

        @else
            <div class="flex flex-col items-center justify-center py-20 bg-white rounded-[24px] border border-gray-100 shadow-sm px-10 text-center">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6 overflow-hidden">
                    <img src="{{ asset('images/lock2.png') }}" alt="Empty" class="w-10 h-10 object-contain mt-0.4 ml-2">
                </div>
                <h2 class="text-lg font-bold text-gray-900 mb-2">No Rentals Found</h2>
                <p class="text-[13px] text-gray-500 font-medium mb-8 leading-relaxed">
                    "You do not have any active locker rentals. You can only report an issue while you have an ongoing rental."
                </p>
                <a href="/lockers" class="w-full bg-[#2F65FF] text-white font-bold py-3.5 rounded-xl flex items-center justify-center shadow-lg shadow-blue-100 hover:bg-blue-700 transition">
                    Find a Locker
                </a>
            </div>
        @endif

    </div>
</div>
@endsection

<script>
function selectCategory(element) {
    // 1. Find all category cards
    const allCards = document.querySelectorAll('.category-card');
    
    allCards.forEach(card => {
        // 2. Reset the card appearance back to original (gray/white color)
        card.classList.remove('border-[#2F65FF]', 'bg-blue-50', 'shadow-md', 'ring-1', 'ring-[#2F65FF]');
        card.classList.add('border-gray-100', 'bg-white');
    });

    // 3. Add "Active" appearance to the card we clicked
    element.classList.remove('border-gray-100', 'bg-white');
    element.classList.add('border-[#2F65FF]', 'bg-blue-50', 'shadow-md', 'ring-1', 'ring-[#2F65FF]');
    
    // 4. Ensure the radio button inside the label is "checked"
    const radio = element.querySelector('input[type="radio"]');
    if(radio) {
        radio.checked = true;
    }
}

function showFileName(input) {
    const contentDiv = document.getElementById('file-upload-content');
    const label = document.getElementById('file-upload-label');
    
    // Check if the user has selected a file
    if (input.files && input.files[0]) {
        const fileName = input.files[0].name;
        
        // Change the icon text and display the selected file name
        contentDiv.innerHTML = `
            <i class="fa-solid fa-file-circle-check text-emerald-500 mb-2 text-2xl"></i>
            <p class="text-[12px] text-emerald-600 font-bold break-all px-4">${fileName}</p>
        `;
        
        // Change the box border color to indicate success
        label.classList.remove('border-gray-200');
        label.classList.add('border-emerald-400', 'bg-emerald-50/30');
    }
}
</script>