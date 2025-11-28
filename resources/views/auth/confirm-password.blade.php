<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 bg-white">

        <div class="max-w-sm w-full space-y-6">

            <!-- Header -->
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-[#111] mb-1 tracking-tight">
                    Konfirmasi Password
                </h2>
                <p class="text-[#555] text-base">
                    Area aman. Silakan konfirmasi password Anda.
                </p>
            </div>

            <!-- Card utama -->
            <div class="p-6 rounded-2xl bg-white"
                 style="border:3px solid #000; box-shadow:8px 8px 0 #000;">

                <div class="mb-4 text-sm text-gray-600">
                    {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
                </div>

                <form method="POST" action="{{ route('password.confirm') }}">
                    @csrf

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
                                <svg class="h-5 w-5 text-[#4A8FE7]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600" />
                    </div>

                    <div class="flex justify-end mt-4">
                        <button type="submit"
                            class="w-full py-3 rounded-xl font-bold text-[#111]"
                            style="background:#4A8FE7; border:3px solid #000; box-shadow:5px 5px 0 #000;">
                            {{ __('Confirm') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
