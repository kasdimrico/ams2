<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | ESS Hasnur Group</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
            background-color: #ffffff;
        }
        .login-card {
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
            border: 1px solid #f3f4f6;
        }
        .input-ess {
            background-color: #e8f0fe;
            border: 1px solid transparent;
            transition: all 0.2s ease-in-out;
        }
        .input-ess:focus {
            background-color: #ffffff;
            border-color: #1d71d4;
            outline: none;
            box-shadow: 0 0 0 4px rgba(29, 113, 212, 0.1);
        }
        .no-tap-highlight {
            -webkit-tap-highlight-color: transparent;
        }
        .no-select {
            -webkit-user-select: none;
            user-select: none;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">

    <div class="login-card w-full max-w-[460px] bg-white rounded-[2rem] p-8 lg:p-12">
        
        <div class="text-center mb-10">
            <h2 class="text-[18px] font-bold text-gray-900 mb-8 tracking-tight">Login dengan akun ESS</h2>
            
            <div class="flex flex-col items-center">
                <img src="https://mist.hasnurgroup.com/wp-content/uploads/2025/08/Logo-ESS-scaled-1-1024x576.png" 
                     alt="ESS Hasnur Group" 
                     class="h-24 w-auto object-contain transition-transform duration-500 hover:scale-105">
            </div>
        </div>

        @if(session('error'))
            <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4 text-center">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4 text-center">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        <form action="{{ route('ess.login') }}" method="POST" autocomplete="off">
            @csrf
            <div class="mb-5">
                <label class="block text-[14px] font-semibold text-gray-700 mb-1.5 ml-1">NRP</label>
                <input type="text" name="nrp" required
                    class="input-ess w-full px-5 py-3 rounded-full text-gray-800 placeholder-gray-400"
                    placeholder="Masukkan NRP">
            </div>

            <div class="mb-4">
                <label class="block text-[14px] font-semibold text-gray-700 mb-1.5 ml-1">Password ESS</label>
                <div class="relative">
                    <input type="password" id="passwordField" name="password" required
                        class="input-ess w-full px-5 py-3 rounded-full text-gray-800 placeholder-gray-400"
                        placeholder="Masukkan password">
                    
                    <button type="button" 
                        id="eyeBtn"
                        class="absolute right-5 top-1/2 -translate-y-1/2 text-gray-800 focus:outline-none no-select no-tap-highlight cursor-pointer p-1">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center mb-10 ml-2">
                <input type="checkbox" id="remember" class="w-4 h-4 border-gray-300 rounded text-[#1d71d4] focus:ring-[#1d71d4] cursor-pointer">
                <label for="remember" class="ml-2 text-[14px] text-gray-600 cursor-pointer select-none">Remember Me</label>
            </div>

            <button type="submit" 
                class="w-full py-3.5 bg-[#1d71d4] hover:bg-[#165eb3] text-white font-bold rounded-full shadow-lg shadow-blue-200 transition-all active:scale-[0.97] text-[15px]">
                Log In
            </button>

            <div class="text-right mt-8">
                <a href="https://ess.hasnurgroup.com/forgetPassword" 
                   class="text-[12px] italic text-gray-800 hover:text-[#1d71d4] transition-colors underline underline-offset-4 decoration-gray-400">
                    Lupa Password?
                </a>
            </div>
        </form>
    </div>

    <script>
        const passwordField = document.getElementById('passwordField');
        const eyeBtn = document.getElementById('eyeBtn');
        const eyeIcon = document.getElementById('eyeIcon');

        const eyeOpen = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />';
        const eyeClosed = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.892 7.892L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';

        const showPass = () => { passwordField.type = 'text'; eyeIcon.innerHTML = eyeClosed; };
        const hidePass = () => { passwordField.type = 'password'; eyeIcon.innerHTML = eyeOpen; };

        eyeBtn.addEventListener('mousedown', showPass);
        eyeBtn.addEventListener('mouseup', hidePass);
        eyeBtn.addEventListener('mouseleave', hidePass);
        eyeBtn.addEventListener('touchstart', (e) => { e.preventDefault(); showPass(); });
        eyeBtn.addEventListener('touchend', (e) => { e.preventDefault(); hidePass(); });
    </script>

</body>
</html>