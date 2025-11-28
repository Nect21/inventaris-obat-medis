<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 bg-white">

        <div class="max-w-sm w-full space-y-6">

            <!-- Header -->
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-[#111] mb-1 tracking-tight">
                    Lupa Password
                </h2>
                <p class="text-[#555] text-base">
                    Masukkan email Anda untuk reset password.
                </p>
            </div>

            <!-- Card utama -->
            <div class="p-6 rounded-2xl bg-white"
                 style="border:3px solid #000; box-shadow:8px 8px 0 #000;">

                <div class="mb-4 text-sm text-gray-600">
                    {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="mb-4">
                        <x-input-label for="email" :value="__('Email')" class="text-[#111] font-semibold" />
                        <div class="relative mt-2">
                             <x-text-input id="email" class="block w-full pl-12 pr-4 py-3 rounded-xl border-2 text-[#111] bg-white"
                                style="border-color:#000;"
                                type="email" name="email" :value="old('email')" required autofocus
                                placeholder="Enter your email" />
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-[#4A8FE7]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                </svg>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600" />
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <button type="submit"
                            class="w-full py-3 rounded-xl font-bold text-[#111]"
                            style="background:#4A8FE7; border:3px solid #000; box-shadow:5px 5px 0 #000;">
                            {{ __('Email Password Reset Link') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
