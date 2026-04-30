<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kinetic Vault</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F8F9FE] min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <div class="text-center mb-10">
            <img src="{{ asset('images/logos.png') }}" alt="Kinetic Vault Logo" class="mx-auto w-24 mb-4">
            
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Kinetic Vault</h1>
            <p class="text-gray-500 font-medium mt-1">Smart Locker Rental System</p>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-100 text-red-600 text-xs font-bold rounded-2xl flex items-center gap-3">
                    <i class="fa-solid fa-circle-exclamation text-lg"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form action="/login" method="POST">
                @csrf

                <div class="mb-6">
                    <label class="block text-[10px] font-bold text-gray-800 uppercase tracking-[0.15em] mb-2 ml-1">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-gray-400">
                            <i class="fa-regular fa-envelope text-lg"></i>
                        </div>
                        <input type="email" name="login_email" value="{{ old('login_email') }}" placeholder="User@gmail.com" required 
                            class="w-full pl-12 pr-4 py-3.5 bg-gray-50/50 border {{ $errors->has('login_email') ? 'border-red-300' : 'border-gray-200' }} text-sm rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all placeholder-gray-400">
                    </div>
                    @error('login_email')
                        <p class="mt-2 ml-1 text-[10px] font-bold text-red-500 uppercase tracking-wider">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="block text-[10px] font-bold text-gray-800 uppercase tracking-[0.15em] mb-2 ml-1">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-gray-400">
                            <i class="fa-solid fa-lock text-lg"></i>
                        </div>
                        <input type="password" id="password" name="login_password" placeholder="Enter your password" required 
                            class="w-full pl-12 pr-12 py-3.5 bg-gray-50/50 border border-gray-200 text-sm rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all placeholder-gray-400">
                        
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-gray-600">
                            <i id="eye-icon" class="fa-regular fa-eye text-lg"></i>
                        </button>
                    </div>
                </div>
                
                <div class="flex justify-end mb-8">
                    <a href="#" class="text-xs font-bold text-[#2F65FF] hover:opacity-80">Forgot password?</a>
                </div>

                <button type="submit" class="w-full bg-[#2F65FF] hover:bg-blue-600 text-white font-bold py-4 px-4 rounded-2xl shadow-lg shadow-blue-200 transition duration-300 active:scale-[0.98]">
                    Sign In
                </button>
            </form>

            <div class="flex items-center my-8">
                <div class="flex-grow border-t border-gray-100"></div>
                <span class="flex-shrink-0 mx-4 text-gray-400 text-[10px] font-bold uppercase tracking-widest">Or Email Login</span>
                <div class="flex-grow border-t border-gray-100"></div>
            </div>

            <a href="/auth/google/redirect" class="w-full flex items-center justify-center bg-white border border-gray-200 text-gray-700 font-bold py-4 px-4 rounded-2xl shadow-sm hover:bg-gray-50 transition active:scale-[0.98] mb-4 text-sm">
                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" class="w-5 h-5 mr-3" alt="Google">
                Continue with Google
            </a>
        </div>

        <p class="text-center mt-8 text-sm text-gray-500 font-medium">
            Don't have an account? <a href="/register" class="text-[#2F65FF] font-bold hover:underline">Sign up</a>
        </p>
    </div>

    <script>
        // Fungsi untuk sorok/lihat password
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>

</body>
</html>