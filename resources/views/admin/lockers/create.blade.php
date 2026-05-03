<!-- Latar Belakang Hitam Gelap (Overlay) -->
<div id="addLockerModal" class="hidden fixed inset-0 bg-black/40 z-[60] flex items-center justify-center px-4 backdrop-blur-sm transition-opacity">
    
    <!-- Kotak Modal -->
    <div class="bg-white w-full max-w-[340px] rounded-[20px] shadow-2xl relative border border-[#2F65FF]">
        
        <!-- Butang Close (X) -->
        <button onclick="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 transition">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>

        <div class="p-6">
            <h2 class="text-[17px] font-bold text-gray-900 mb-5">Add New Locker</h2>

            <!-- Form -->
            <form action="/admin/lockers" method="POST" class="space-y-4">
                @csrf
                
                <!-- Locker Code -->
                <div>
                    <label class="block text-[12px] font-bold text-gray-900 mb-1.5">Locker Code</label>
                    <input type="text" name="locker_code" required placeholder="e.g., A04" class="w-full px-4 py-3 bg-white border border-[#2F65FF] rounded-xl text-[13px] font-medium text-gray-900 focus:outline-none focus:ring-1 focus:ring-[#2F65FF] shadow-sm">
                </div>

                <!-- Size -->
                <div>
                    <label class="block text-[12px] font-bold text-gray-900 mb-1.5">Size</label>
                    <div class="relative">
                        <select name="size" required class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-[13px] font-medium text-gray-700 appearance-none focus:outline-none focus:border-[#2F65FF]">
                            <option value="">Select size</option>
                            <option value="Small">Small</option>
                            <option value="Medium">Medium</option>
                            <option value="Large">Large</option>
                        </select>
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-chevron-down text-gray-400 text-[10px]"></i>
                        </div>
                    </div>
                </div>

                <!-- Location -->
                <div>
                    <label class="block text-[12px] font-bold text-gray-900 mb-1.5">Location</label>
                    <input type="text" name="location" required placeholder="e.g., Level 1, Block A" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-[13px] font-medium text-gray-900 focus:outline-none focus:border-[#2F65FF]">
                </div>

                <!-- Hourly Rate -->
                <div>
                    <label class="block text-[12px] font-bold text-gray-900 mb-1.5">Hourly Rate (RM)</label>
                    <input type="number" step="0.01" name="hourly_rate" required placeholder="e.g., 2.50" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-[13px] font-medium text-gray-900 focus:outline-none focus:border-[#2F65FF]">
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" class="w-full bg-[#2F65FF] text-white font-bold text-[14px] py-3.5 rounded-xl hover:bg-blue-700 transition active:scale-[0.98] shadow-md">
                        Add Locker
                    </button>
                </div>
            </form>
        </div>
        
    </div>
</div>