<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | Wellbeing Assistant</title>

    <link rel="stylesheet" href="{{ mix('css/app.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @keyframes login-spin {
            to {
                transform: rotate(360deg);
            }
        }

        .login-spinner {
            animation: login-spin 0.8s linear infinite;
        }
    </style>
</head>

<body class="min-h-screen bg-[#E9EEEA] font-sans text-[#263B32]">

    <main class="min-h-screen flex items-center justify-center p-4 sm:p-8">

        <!-- MAIN CARD -->
        <div
            class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-2
                    bg-white rounded-2xl p-2
                    shadow-[0_24px_70px_rgba(38,59,50,0.10)]
                    border border-white">

            <!-- LEFT BRAND PANEL -->
            <section
                class="hidden lg:flex flex-col justify-between
                            relative overflow-hidden
                            min-h-[620px] rounded-xl
                            bg-[#263B32] p-10 xl:p-12 text-white">

                <!-- Decorative circle -->
                <div
                    class="absolute -right-32 bottom-16
                            w-80 h-80 rounded-full
                            border border-white/10
                            pointer-events-none">
                </div>

                <div
                    class="absolute -right-20 bottom-28
                            w-56 h-56 rounded-full
                            border border-white/10
                            pointer-events-none">
                </div>

                <!-- Logo -->
                <div class="relative z-10 flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-xl
                                bg-white/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#B9D4BD]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 21C12 21 4 16 4 9a5 5 0 0 1 8-4 5 5 0 0 1 8 4c0 7-8 12-8 12Z" />
                        </svg>
                    </div>

                    <span class="text-xl font-semibold tracking-tight">
                        wellbeing
                    </span>
                </div>

                <!-- Brand message -->
                <div class="relative z-10 max-w-sm">
                    <p
                        class="text-[10px] font-semibold uppercase
                              tracking-[0.2em] text-[#AFC9B3] mb-6">
                        Employee Wellbeing Assistant
                    </p>

                    <h1
                        class="text-4xl xl:text-[42px]
                               font-semibold leading-[1.2]
                               tracking-tight">
                        A healthier workplace
                        <span class="text-[#AFC9B3]">
                            starts with you.
                        </span>
                    </h1>

                    <p class="mt-6 text-sm leading-7
                              text-[#CFDAD0] max-w-xs">
                        Take a moment to understand how you feel,
                        build healthier habits, and make your
                        wellbeing a priority every day.
                    </p>
                </div>

                <!-- Footer -->
                <p class="relative z-10 text-xs text-[#AFC0B1]">
                    Your wellbeing matters. Every day.
                </p>

            </section>


            <!-- RIGHT LOGIN PANEL -->
            <section
                class="flex min-h-[620px] flex-col
                            items-center justify-center
                            px-6 py-10 sm:px-12 lg:px-14">

                <div class="w-full max-w-[370px]">

                    <!-- Mobile Logo -->
                    <div class="flex lg:hidden items-center gap-3 mb-12">
                        <div
                            class="w-10 h-10 rounded-xl
                                    bg-[#E5EEE5] flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#426B53]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 21C12 21 4 16 4 9a5 5 0 0 1 8-4 5 5 0 0 1 8 4c0 7-8 12-8 12Z" />
                            </svg>
                        </div>

                        <span class="text-xl font-semibold">
                            wellbeing
                        </span>
                    </div>


                    <!-- Heading -->
                    <div class="mb-9">
                        <p
                            class="text-[10px] font-semibold
                                  uppercase tracking-[0.18em]
                                  text-[#78947B] mb-3">
                            Welcome back
                        </p>

                        <h2
                            class="text-3xl font-semibold
                                   tracking-tight text-[#263B32]">
                            Sign in to your account
                        </h2>

                        <p class="mt-3 text-sm leading-6 text-[#849087]">
                            Enter your account details to access
                            your wellbeing dashboard.
                        </p>
                    </div>


                    <!-- Error messages -->
                    @if (session('info'))
                        <div class="mb-4 rounded-xl bg-blue-50 p-3 text-sm text-blue-700">{{ session('info') }}</div>
                    @endif
                    @if (session('success'))
                        <div class="mb-4 rounded-xl bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                        <div
                            class="mb-6 rounded-lg border border-red-200
                                    bg-red-50 px-4 py-3">
                            @foreach ($errors->all() as $error)
                                <p class="text-xs text-red-600">
                                    {{ $error }}
                                </p>
                            @endforeach
                        </div>
                    @endif

                    @if (session('error'))
                        <div
                            class="mb-6 rounded-lg border border-red-200
                                    bg-red-50 px-4 py-3">
                            <p class="text-xs text-red-600">
                                {{ session('error') }}
                            </p>
                        </div>
                    @endif


                    <!-- Login form -->
                    <form action="{{ route('wellbeing.login.process') }}" method="POST" class="space-y-5">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="email"
                                class="block text-xs font-semibold
                                          text-[#34443A] mb-2">
                                Email address
                            </label>

                            <input type="email" name="email" id="email" value="{{ old('email') }}"
                                placeholder="name@company.com" autocomplete="email" required
                                class="block w-full h-12 rounded-lg
                                       border border-[#E1E7E1]
                                       bg-[#FCFDFC] px-4
                                       text-sm text-[#263B32]
                                       placeholder:text-[#AAB3AB]
                                       outline-none transition
                                       focus:border-[#78947B]
                                       focus:ring-4
                                       focus:ring-[#78947B]/10">
                        </div>


                        <!-- Password -->
                        <div>
                            <label for="password"
                                class="block text-xs font-semibold
                                          text-[#34443A] mb-2">
                                Password
                            </label>

                            <div class="relative">
                                <input type="password" name="password" id="password" placeholder="Enter your password"
                                    autocomplete="current-password" required
                                    class="block w-full h-12 rounded-lg
                                           border border-[#E1E7E1]
                                           bg-[#FCFDFC] px-4 pr-12
                                           text-sm text-[#263B32]
                                           placeholder:text-[#AAB3AB]
                                           outline-none transition
                                           focus:border-[#78947B]
                                           focus:ring-4
                                           focus:ring-[#78947B]/10">

                                <button type="button" id="togglePassword" aria-label="Show password"
                                    class="absolute right-4 top-1/2
                                               -translate-y-1/2
                                               text-[#9AA69B]
                                               hover:text-[#426B53]">

                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        stroke-width="1.6">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <input type="checkbox" name="remember" id="remember" value="1"
                                class="rounded border-[#E1E7E1] text-[#426B53]">
                            <label for="remember" class="text-xs text-[#849087]">
                                Remember me
                            </label>
                        </div>


                        <!-- Submit -->
                        <button type="submit" id="loginButton"
                            class="w-full h-12 rounded-lg
                            bg-[#426B53] text-white
                                text-sm font-semibold
                                transition duration-200
                                hover:bg-[#345640]
                                focus:outline-none
                                focus:ring-4
                                focus:ring-[#78947B]/20
                                flex items-center justify-center gap-2">

                            <svg id="loginSpinner" class="hidden login-spinner w-5 h-5 text-white"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">

                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4">
                                </circle>

                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z">
                                </path>
                            </svg>

                            <span id="loginButtonText">Sign in</span>
                        </button>

                    </form>


                    <!-- Footer -->
                    <div class="mt-9 border-t border-[#E8ECE7] pt-6">
                        <p class="text-center text-xs leading-6 text-[#9AA39B]">
                            Your wellbeing matters.<br>
                            Take care of yourself, one day at a time.
                        </p>
                    </div>

                </div>

            </section>

        </div>

    </main>


    <!-- Password visibility -->
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function() {
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';
            this.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });


        document.querySelector('form').addEventListener('submit', function() {
            const button = document.getElementById('loginButton');
            const spinner = document.getElementById('loginSpinner');
            const text = document.getElementById('loginButtonText');

            button.disabled = true;
            button.classList.add('opacity-80', 'cursor-not-allowed');

            spinner.classList.remove('hidden');
            text.textContent = 'Signing in...';
        });
    </script>

</body>

</html>
