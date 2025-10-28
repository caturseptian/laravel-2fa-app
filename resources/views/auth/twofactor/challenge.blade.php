@extends('layouts.app')

@section('content')
    <div class="max-w-sm mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-4 text-center">Two-Factor Verification</h1>

        @if (session('ok'))
            <div class="bg-green-100 text-green-800 p-3 mb-3 rounded">{{ session('ok') }}</div>
        @endif
        @error('code')
            <div class="bg-red-100 text-red-800 p-3 mb-3 rounded">{{ $message }}</div>
        @enderror

        <p class="text-gray-700 mb-4 text-center">
            Masukkan kode 6 digit dari aplikasi Authenticator atau recovery code kamu.
        </p>

        <form method="POST" action="{{ route('twofactor.challenge.store') }}" class="space-y-4">
            @csrf
            <input type="text" name="code" autofocus
                class="w-full border rounded p-2 text-center tracking-widest text-lg" placeholder="123 456">

            <button class="bg-blue-600 text-white w-full py-2 rounded hover:bg-blue-700">
                Verify
            </button>
        </form>
    </div>
@endsection
