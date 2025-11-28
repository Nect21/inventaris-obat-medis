<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 bg-white">
        
        <div class="max-w-sm w-full space-y-6">

            <!-- Header -->
            <div class="text-center">
                <div class="mb-6">
                    <!-- Ikon asli (tidak diubah) -->
                    <svg class="mx-auto h-16 w-16 text-[#4A8FE7]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>

                <h2 class="text-3xl font-extrabold text-[#111] mb-1 tracking-tight">
                    Inventaris Obat
                </h2>

                <p class="text-[#555] text-base">
                    Login to manage your medicine inventory
                </p>
            </div>

            <!-- Card utama -->
            <div class="p-6 rounded-2xl bg-white"
                 style="border:3px solid #000; box-shadow:8px 8px 0 #000;">

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-4">
                        <x-input-label for="email" :value="__('Email')" class="text-[#111] font-semibold" />

                        <div class="relative mt-2">
                            <x-text-input id="email"
                                class="block w-full pl-12 pr-4 py-3 rounded-xl border-2 text-[#111] bg-white"
                                style="border-color:#000;"
                                type="email" name="email"
                                :value="old('email')" required autofocus autocomplete="username"
                                placeholder="Enter your email" />

                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <!-- Ikon Email (tidak diubah) -->
                                <svg class="h-5 w-5 text-[#4A8FE7]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                </svg>
                            </div>
                        </div>

                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600" />
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <x-input-label for="password" :value="__('Password')" class="text-[#111] font-semibold" />

                        <div class="relative mt-2">
                            <x-text-input id="password"
                                class="block w-full pl-12 pr-4 py-3 rounded-xl border-2 text-[#111] bg-white"
                                style="border-color:#000;"
                                type="password" name="password" required autocomplete="current-password"
                                placeholder="Enter your password" />

                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <!-- Ikon Password (tidak diubah) -->
                                <svg class="h-5 w-5 text-[#4A8FE7]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center mb-6">
                        <label class="inline-flex items-center">
                            <input id="remember_me" type="checkbox"
                                   class="rounded border-[#000] text-[#4A8FE7]" name="remember">
                            <span class="ml-2 text-sm text-[#111]">Remember me</span>
                        </label>
                    </div>

                    <!-- Tombol Login -->
                    <button type="submit"
                        class="w-full py-3 rounded-xl font-bold text-[#111]"
                        style="background:#4A8FE7; border:3px solid #000; box-shadow:5px 5px 0 #000;">
                        Log in
                    </button>

                </form>
            </div>

        </div>
    </div>
</x-guest-layout>
