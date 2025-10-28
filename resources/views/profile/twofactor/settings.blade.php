@extends('layouts.app')

@section('content')
    <div class="max-w-lg mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-4">Two-Factor Authentication</h1>

        @if (session('ok'))
            <div class="bg-green-100 text-green-800 p-3 mb-3 rounded">{{ session('ok') }}</div>
        @endif
        @error('code')
            <div class="bg-red-100 text-red-800 p-3 mb-3 rounded">{{ $message }}</div>
        @enderror

        {{-- QR setup --}}
        <div class="mb-6">
            <p class="text-gray-700 mb-2">Scan QR code di aplikasi Authenticator kamu:</p>
            <img src="{{ $qr }}" alt="QR Code" width="240" height="240" class="mb-3 border rounded shadow">
            <p class="text-sm text-gray-600">Atau masukkan secret manual:</p>
            <code class="font-mono bg-gray-100 px-2 py-1 rounded">{{ $secret }}</code>
        </div>

        @if (auth()->user()->two_factor_enabled)
            <div class="p-3 bg-blue-50 border-l-4 border-blue-400 mb-4">
                <p>✅ 2FA aktif sejak {{ auth()->user()->two_factor_confirmed_at?->format('d M Y H:i') }}</p>
            </div>

            <form method="POST" action="{{ route('profile.2fa.disable') }}"
                onsubmit="return confirm('Yakin mau matikan 2FA?')" class="mb-6">
                @csrf
                <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    Disable 2FA
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('profile.2fa.enable') }}" class="space-y-3 mb-6">
                @csrf
                <label class="block">
                    <span class="text-gray-700">Masukkan kode 6 digit dari aplikasi Authenticator</span>
                    <input type="text" name="code" class="border rounded p-2 w-full" placeholder="123 456" autofocus>
                </label>
                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Enable 2FA
                </button>
            </form>
        @endif

        <hr class="my-6">

        {{-- Recovery codes --}}
        <h2 class="text-xl font-semibold mb-2">Recovery Codes</h2>
        <p class="text-sm text-gray-600 mb-2">
            Gunakan kode berikut jika kamu kehilangan akses ke aplikasi Authenticator.
            <span class="text-red-600 font-semibold">Setiap kode hanya bisa digunakan sekali.</span>
        </p>

        <div class="grid grid-cols-2 gap-2 font-mono text-sm mb-4">
            @foreach ($recovery ?? [] as $code)
                <div class="bg-gray-100 p-2 rounded text-center">{{ $code }}</div>
            @endforeach
        </div>

        <form method="POST" action="{{ route('profile.2fa.recovery.regen') }}">
            @csrf
            <button class="border border-gray-400 px-4 py-2 rounded hover:bg-gray-100">
                Regenerate Recovery Codes
            </button>
        </form>
    </div>
@endsection
