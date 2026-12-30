
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Smart Campus</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 font-sans">

    <div class="min-h-screen flex items-center justify-center px-4 py-8">

        <div class="w-full max-w-md">

            <!-- Navy Header -->
            <div class="bg-primary px-7 pt-7 pb-16 rounded-t-2xl">

                <div class="flex items-center gap-3 mb-7">

                    <a href="{{ route('login') }}"
                       class="w-9 h-9 rounded-full bg-blue-900 flex items-center justify-center text-white hover:bg-secondary transition">

                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15 19l-7-7 7-7"/>
                        </svg>

                    </a>

                    <span class="text-white font-semibold text-sm">
                        Create Campus Account
                    </span>

                </div>

                <h1 class="text-2xl font-bold text-white">
                    Join Smart Campus
                </h1>

                <p class="text-blue-100 text-sm mt-2">
                    Register to discover events and join campus clubs.
                </p>

            </div>

            <!-- Registration Form -->
            <div class="relative -mt-7 bg-white rounded-2xl shadow-xl mx-2 px-5 py-7">

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="mb-5 p-3 bg-red-50 border border-red-200 text-red-600 rounded-lg text-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.submit') }}" method="POST">
                    @csrf

                    <!-- Full Name -->
                    <div class="mb-4">

                        <label class="block text-sm font-semibold text-slate-800 mb-2">
                            Full Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            required
                            autocomplete="name"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-secondary focus:border-secondary text-sm transition"
                        >

                    </div>

                    <!-- University Email -->
                    <div class="mb-4">

                        <label class="block text-sm font-semibold text-slate-800 mb-2">
                            University Email
                        </label>

                        <div class="flex items-center bg-slate-50 border border-slate-200 rounded-xl px-3 focus-within:ring-2 focus-within:ring-secondary transition">

                            <!-- Email SVG Icon -->
                            <svg class="w-5 h-5 text-slate-400 mr-2 shrink-0"
                                 fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.7">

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
                    <div class="mb-4">

                        <label class="block text-sm font-semibold text-slate-800 mb-2">
                            Password
                        </label>

                        <div class="flex items-center bg-slate-50 border border-slate-200 rounded-xl px-3 focus-within:ring-2 focus-within:ring-secondary transition">

                            <!-- Lock SVG Icon -->
                            <svg class="w-5 h-5 text-slate-400 mr-2 shrink-0"
                                 fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.7">

                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path stroke-linecap="round"
                                      d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                <circle cx="12" cy="15.5" r="1"/>

                            </svg>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Create a password"
                                required
                                autocomplete="new-password"
                                class="w-full py-3 bg-transparent outline-none text-sm text-slate-800"
                            >

                            <button
                                type="button"
                                onclick="togglePassword('password', this)"
                                class="text-xs text-secondary font-semibold ml-2 hover:text-primary"
                            >
                                Show
                            </button>

                        </div>

                        <p class="text-xs text-slate-400 mt-1">
                            Password must contain at least 8 characters.
                        </p>

                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-5">

                        <label class="block text-sm font-semibold text-slate-800 mb-2">
                            Confirm Password
                        </label>

                        <div class="flex items-center bg-slate-50 border border-slate-200 rounded-xl px-3 focus-within:ring-2 focus-within:ring-secondary transition">

                            <!-- Lock SVG Icon -->
                            <svg class="w-5 h-5 text-slate-400 mr-2 shrink-0"
                                 fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.7">

                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path stroke-linecap="round"
                                      d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                <circle cx="12" cy="15.5" r="1"/>

                            </svg>

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                placeholder="Confirm your password"
                                required
                                autocomplete="new-password"
                                class="w-full py-3 bg-transparent outline-none text-sm text-slate-800"
                            >

                            <button
                                type="button"
                                onclick="togglePassword('password_confirmation', this)"
                                class="text-xs text-secondary font-semibold ml-2 hover:text-primary"
                            >
                                Show
                            </button>

                        </div>

                    </div>

                    <!-- Terms and Conditions -->
                    <div class="flex items-start gap-2 mb-6">

                        <input
                            type="checkbox"
                            id="terms"
                            required
                            class="mt-1 accent-blue-600 w-4 h-4 shrink-0"
                        >

                        <label for="terms" class="text-xs text-slate-500 leading-relaxed">

                            I agree to the

                            <span class="text-primary font-semibold">
                                Campus Code of Conduct
                            </span>

                            and Event Policies.

                        </label>

                    </div>

                    <!-- Register Button -->
                    <button
                        type="submit"
                        class="w-full bg-secondary hover:bg-primary text-white font-semibold py-3 rounded-xl transition duration-300 shadow-md"
                    >
                        Create Student Account
                    </button>

                </form>

            </div>

            <!-- Login Link -->
            <p class="text-center text-sm text-slate-500 mt-7">

                Already registered?

                <a href="{{ route('login') }}"
                   class="text-primary font-bold underline hover:text-secondary">

                    Sign In

                </a>

            </p>

        </div>

    </div>

    <!-- Password Show / Hide -->
    <script>
        function togglePassword(id, button) {

            const field = document.getElementById(id);

            if (field.type === 'password') {
                field.type = 'text';
                button.textContent = 'Hide';
            } else {
                field.type = 'password';
                button.textContent = 'Show';
            }

        }
    </script>

</body>
</html>
