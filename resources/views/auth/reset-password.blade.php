@extends('layouts.guest')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-amber-50 via-red-50 to-orange-50">
        <div class="w-full max-w-md px-6">
            <!-- Logo and Header -->
            <div class="text-center mb-8">
                <a href="/" class="inline-block mb-4">
                    <div
                        class="flex items-center justify-center w-16 h-16 mx-auto rounded-full bg-gradient-to-br from-red-500 to-orange-500 shadow-lg">
                        <span class="text-2xl font-bold text-white">🎂</span>
                    </div>
                </a>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Password Baru</h2>
                <p class="text-gray-600">Buat password baru untuk akun Anda</p>
            </div>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex">
                        <svg class="h-5 w-5 text-red-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                        <div class="text-sm text-red-700">
                            Periksa kembali formulir Anda
                        </div>
                    </div>
                </div>
            @endif

            <!-- Password Reset Form -->
            <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Alamat Email
                    </label>
                    <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition outline-none @error('email') border-red-500 @enderror"
                        placeholder="anda@contoh.com" required autofocus autocomplete="username">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Password Baru
                    </label>
                    <input id="password" type="password" name="password"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition outline-none @error('password') border-red-500 @enderror"
                        placeholder="••••••••" required autocomplete="new-password">
                    <p class="mt-1 text-xs text-gray-500">Minimal 8 karakter, kombinasi huruf dan angka</p>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                        Konfirmasi Password
                    </label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition outline-none @error('password_confirmation') border-red-500 @enderror"
                        placeholder="••••••••" required autocomplete="new-password">
                    @error('password_confirmation')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full bg-gradient-to-r from-red-500 to-orange-500 hover:from-red-600 hover:to-orange-600 text-white font-semibold py-3 px-4 rounded-lg shadow-lg transition transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">
                    Reset Password
                </button>
            </form>

            <!-- Back to Login Link -->
            <div class="mt-6 pt-6 border-t border-gray-200 text-center">
                <p class="text-gray-600 text-sm">
                    Kembali ke
                    <a href="{{ route('login') }}" class="text-orange-600 hover:text-orange-700 font-semibold transition">
                        halaman login
                    </a>
                </p>
            </div>

            <!-- Footer Info -->
            <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                <p class="text-xs text-gray-500">
                    Pastikan password Anda aman dan mudah diingat
                </p>
            </div>
        </div>
    </div>
@endsection
