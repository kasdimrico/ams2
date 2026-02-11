

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | MIST</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Instrument Sans', sans-serif; background-color: #fff; }
        .login-card { box-shadow: 0 10px 40px rgba(0,0,0,0.06); border: 1px solid #f3f4f6; }
        .input-ess { background-color: #e8f0fe; border: 1px solid transparent; transition: all 0.2s ease-in-out; }
        .input-ess:focus { background-color: #fff; border-color: #1d71d4; outline: none; box-shadow: 0 0 0 4px rgba(29,113,212,0.1); }
        .no-tap-highlight { -webkit-tap-highlight-color: transparent; }
        .no-select { -webkit-user-select: none; user-select: none; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <div class="login-card w-full max-w-[460px] bg-white rounded-[2rem] p-8 lg:p-12">
        <div class="text-center mb-10">
            <h2 class="text-[18px] font-bold text-gray-900 mb-8 tracking-tight">Login Admin</h2>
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
        <form action="{{ route('local.login') }}" method="POST" autocomplete="off">
            @csrf
            <div class="mb-5">
                <label class="block text-[14px] font-semibold text-gray-700 mb-1.5 ml-1">Email</label>
                <input type="email" name="email" required
                    class="input-ess w-full px-5 py-3 rounded-full text-gray-800 placeholder-gray-400"
                    placeholder="Masukkan email" autofocus>
            </div>
            <div class="mb-4">
                <label class="block text-[14px] font-semibold text-gray-700 mb-1.5 ml-1">Password</label>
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
                <input type="checkbox" id="remember" name="remember" class="w-4 h-4 border-gray-300 rounded text-[#1d71d4] focus:ring-[#1d71d4] cursor-pointer">
                <label for="remember" class="ml-2 text-[14px] text-gray-600 cursor-pointer select-none">Remember Me</label>
            </div>
            <button type="submit" class="w-full bg-[#1d71d4] text-white py-3 rounded-full font-bold text-[16px] shadow-sm hover:bg-blue-700 transition mb-4">Log In</button>
        </form>
    </div>
    <script>
        const eyeBtn = document.getElementById('eyeBtn');
        const passwordField = document.getElementById('passwordField');
        const eyeIcon = document.getElementById('eyeIcon');
        if(eyeBtn && passwordField && eyeIcon) {
            eyeBtn.addEventListener('click', function() {
                if(passwordField.type === 'password') {
                    passwordField.type = 'text';
                    eyeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.998 12.32c-.07.207-.07.431 0 .639C3.423 16.49 7.36 19.5 12 19.5c2.042 0 3.97-.492 5.646-1.357M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M17.362 17.362A9.953 9.953 0 0112 19.5c-4.638 0-8.573-3.007-9.963-7.178a1.012 1.012 0 010-.639c.454-1.34 1.18-2.606 2.117-3.74M15.362 8.638A3.001 3.001 0 0112 15a3.001 3.001 0 01-3.362-6.362" />`;
                } else {
                    passwordField.type = 'password';
                    eyeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />`;
                }
            });
        }
    </script>
</body>
</html>
