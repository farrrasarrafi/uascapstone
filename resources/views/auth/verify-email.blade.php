@extends('layouts.guest')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-amber-50 via-red-50 to-orange-50">
        <div class="w-full max-w-md px-6">
            <!-- Logo and Header -->
            <div class="text-center mb-8">
                <a href="/" class="inline-block mb-4">
                    <div
                        class="flex items-center justify-center w-16 h-16 mx-auto rounded-full bg-gradient-to-br from-red-500 to-orange-500 shadow-lg">
                        <span class="text-2xl font-bold text-white">✉️</span>
                    </div>
                </a>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Verifikasi Email</h2>
                <p class="text-gray-600">Selesaikan pendaftaran Anda</p>
            </div>

            <!-- Info Box -->
            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <p class="text-sm text-blue-800">
                    Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi alamat email Anda dengan mengklik
                    tautan yang kami kirimkan. Jika Anda tidak menerima email, kami akan dengan senang hati mengirimkan yang
                    lain.
                </p>
            </div>

            <!-- Verification Link Sent Message -->
            @if (session('status') == 'verification-link-sent')
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex">
                        <svg class="h-5 w-5 text-green-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <div class="text-sm text-green-700">
                            Tautan verifikasi baru telah dikirim ke email Anda
                        </div>
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="space-y-4">
                <!-- Resend Verification Email -->
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-red-500 to-orange-500 hover:from-red-600 hover:to-orange-600 text-white font-semibold py-3 px-4 rounded-lg shadow-lg transition transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">
                        Kirim Ulang Email Verifikasi
                    </button>
                </form>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 px-4 rounded-lg transition">
                        Keluar
                    </button>
                </form>
            </div>

            <!-- Footer Info -->
            <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                <p class="text-xs text-gray-500">
                    Cek folder spam Anda jika email tidak masuk
                </p>
            </div>
        </div>
    </div>
@endsection
</x-guest-layout>
