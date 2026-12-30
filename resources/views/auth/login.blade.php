
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Smart Campus</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 font-sans">

    <div class="min-h-screen flex items-center justify-center px-4 py-8">

        <div class="w-full max-w-md">

            <!-- Navy Header -->
            <div class="relative bg-primary px-7 pt-8 pb-20 rounded-t-2xl">

                <div class="flex items-center gap-3 mb-8">

                    <div class="w-10 h-10 rounded-xl bg-secondary flex items-center justify-center text-white font-bold text-lg">
                        SC
                    </div>

                    <span class="text-white font-bold text-lg">
                        Smart Campus
                    </span>

                </div>

                <h1 class="text-2xl font-bold text-white">
                    Welcome Back
                </h1>

                <p class="text-blue-100 text-sm mt-2 max-w-xs">
                    Sign in with your university credentials to continue.
                </p>

            </div>

            <!-- Login Form Card -->
            <div class="relative -mt-8 bg-white rounded-2xl shadow-xl mx-2 px-5 py-7">

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="mb-5 p-3 bg-red-50 border border-red-200 text-red-600 rounded-lg text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-5 p-3 bg-blue-50 text-blue-700 rounded-lg text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST">
                    @csrf

                    <!-- Email -->
                    <div class="mb-5">

                        <label class="block text-sm font-semibold text-slate-800 mb-2">
                            University Email
                        </label>

                        <div class="flex items-center border border-slate-200 bg-slate-50 rounded-xl px-3 focus-within:ring-2 focus-within:ring-secondary transition">

                            <!-- Email SVG Icon -->
                            <svg class="w-5 h-5 text-slate-400 mr-2 shrink-0"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.7">

                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="m3 7 9 7 9-7"/>

                            </svg>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Enter your university email"
                                required
                                autocomplete="email"
                                class="w-full py-3 bg-transparent outline-none text-sm text-slate-800"
                            >

                        </div>

                    </div>

                    <!-- Password -->
                    <div class="mb-5">

                        <label class="block text-sm font-semibold text-slate-800 mb-2">
                            Password
                        </label>

                        <div class="flex items-center border border-slate-200 bg-slate-50 rounded-xl px-3 focus-within:ring-2 focus-within:ring-secondary transition">

                            <!-- Lock SVG Icon -->
                            <svg class="w-5 h-5 text-slate-400 mr-2 shrink-0"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.7">

                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path stroke-linecap="round"
                                      d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                <circle cx="12" cy="15.5" r="1"/>

                            </svg>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                                class="w-full py-3 bg-transparent outline-none text-sm text-slate-800"
                            >

                            <button
                                type="button"
                                onclick="togglePassword(this)"
                                class="text-xs text-secondary font-semibold ml-2 hover:text-primary"
                            >
                                Show
                            </button>

                        </div>

                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between mb-6">

                        <label class="flex items-center gap-2 text-xs text-slate-600">

                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="accent-blue-600 w-4 h-4"
                            >

                            Keep me signed in

                        </label>

                        <span class="text-xs font-semibold text-primary bg-violet-100 px-3 py-1 rounded-full">
                            Campus Portal
                        </span>

                    </div>

                    <!-- Login Button -->
                    <button
                        type="submit"
                        class="w-full bg-secondary hover:bg-primary text-white font-semibold py-3 rounded-xl transition duration-300 shadow-md"
                    >
                        Sign In to Smart Campus
                    </button>

                </form>

            </div>

            <!-- Register Link -->
            <p class="text-center text-sm text-slate-500 mt-7">

                New student or club lead?

                <a href="{{ route('register') }}"
                   class="text-primary font-bold underline hover:text-secondary">

                    Create Account

                </a>

            </p>

        </div>

    </div>

    <!-- Password Show / Hide -->
    <script>
        function togglePassword(button) {

            const password = document.getElementById('password');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Hide';
            } else {
                password.type = 'password';
                button.textContent = 'Show';
            }

        }
    </script>

</body>
</html>
