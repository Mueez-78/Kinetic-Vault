<!--<form action ='/register' method ='POST'>
    @csrf

    <h3>Register for New User</h3>
    <fieldset>
    <legend>Register</legend>
    <p>Fullname: <input type ='text' name ='name' ></p>
    <p>Username: <input type = 'text' name ='username'></p>
    <p>E-Mail: <input type = 'email' name = 'email'></p>
    <p>Password: <input type ='password' name = 'password'></p>
        <input type ='submit' name ='register' value = 'Register'>
    </fieldset>
    
</form>-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Kinetic Vault</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Font Setting */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F8F9FE] min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-[#F8F9FE] p-6 sm:p-8 relative">
        
        <div class="flex items-center mb-4">
            <a href="/login" class="text-black hover:text-gray-600 mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </a>
            <h1 class="text-xl font-bold text-gray-900">Create Account</h1>
        </div>
        
        <hr class="border-gray-200 mb-8">

        <form action="/register" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block text-sm font-bold text-gray-900 mb-2">Full Name</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </div>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="John Wick" required class="w-full pl-12 pr-4 py-3 bg-white border {{ $errors->has('name') ? 'border-red-300' : 'border-gray-100' }} text-sm rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none placeholder-gray-400">
                </div>
                @error('name')
                    <p class="mt-1 text-[10px] font-bold text-red-500 uppercase tracking-wider">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block text-sm font-bold text-gray-900 mb-2">Username</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <span class="text-gray-400 font-bold">@</span>
                    </div>
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="johnwick_99" required class="w-full pl-12 pr-4 py-3 bg-white border {{ $errors->has('username') ? 'border-red-300' : 'border-gray-100' }} text-sm rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none placeholder-gray-400">
                </div>
                @error('username')
                    <p class="mt-1 text-[10px] font-bold text-red-500 uppercase tracking-wider">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block text-sm font-bold text-gray-900 mb-2">Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" d="M16.5 12a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zm0 0c0 1.657 1.007 3 2.25 3S21 13.657 21 12a9 9 0 10-2.636 6.364M16.5 12V8.25" />
                        </svg>
                    </div>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="User@gmail.com" required class="w-full pl-12 pr-4 py-3 bg-white border {{ $errors->has('email') ? 'border-red-300' : 'border-gray-100' }} text-sm rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none placeholder-gray-400">
                </div>
                @error('email')
                    <p class="mt-1 text-[10px] font-bold text-red-500 uppercase tracking-wider">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block text-sm font-bold text-gray-900 mb-2">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <input type="password" name="password" placeholder="Create a password" required class="w-full pl-12 pr-12 py-3 bg-white border {{ $errors->has('password') ? 'border-red-300' : 'border-gray-100' }} text-sm rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none placeholder-gray-400">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                        <svg class="w-5 h-5 text-gray-500 cursor-pointer hover:text-gray-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
                @error('password')
                    <p class="mt-1 text-[10px] font-bold text-red-500 uppercase tracking-wider">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-8">
                <label class="block text-sm font-bold text-gray-900 mb-2">Confirm Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <input type="password" name="password_confirmation" placeholder="Create a password" required class="w-full pl-12 pr-12 py-3 bg-white border border-gray-100 text-sm rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none placeholder-gray-400">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                        <svg class="w-5 h-5 text-gray-500 cursor-pointer hover:text-gray-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-[#2F65FF] hover:bg-blue-700 text-white font-bold py-3.5 px-4 rounded-xl shadow-md transition duration-200">
                Create Account
            </button>
        </form>

        <div class="flex items-center my-6">
            <div class="flex-grow border-t border-gray-200"></div>
            <span class="flex-shrink-0 mx-4 text-gray-400 text-[10px] font-bold uppercase tracking-wider">Or email login</span>
            <div class="flex-grow border-t border-gray-200"></div>
        </div>

        <a href="/auth/google/redirect" class="w-full flex items-center justify-center bg-white border border-gray-200 text-gray-800 font-semibold py-3 px-4 rounded-xl shadow-sm hover:bg-gray-50 transition mb-6">
            <svg class="w-5 h-5 mr-3" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
            </svg>
            Continue with Google
        </a>

        <p class="text-center text-[10px] text-gray-500 mb-4 px-4">
            By creating an account, you agree to our 
            <a href="#" class="text-[#2F65FF] font-semibold hover:underline">Term of Service</a> 
            and 
            <a href="#" class="text-[#2F65FF] font-semibold hover:underline">Privacy Policy</a>
        </p>

        <p class="text-center text-sm text-gray-500 font-medium">
            Already have an account? <a href="/login" class="text-[#2F65FF] font-bold hover:underline">Sign in</a>
        </p>

    </div>

</body>
</html>