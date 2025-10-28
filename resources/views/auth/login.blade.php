@extends('layouts.app')

@section('content')
    <div class="max-w-sm mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-4 text-center">Login</h1>
        @error('email')
            <div class="bg-red-100 text-red-800 p-3 mb-3 rounded">{{ $message }}</div>
        @enderror

        <form method="POST" action="{{ url('/login') }}" class="space-y-3">
            @csrf
            <input name="email" type="email" class="border p-2 w-full" placeholder="Email" value="{{ old('email') }}"
                autofocus>
            <input name="password" type="password" class="border p-2 w-full" placeholder="Password">
            <label class="inline-flex items-center text-sm">
                <input type="checkbox" name="remember" class="mr-2"> Remember me
            </label>
            <button class="bg-blue-600 text-white w-full py-2 rounded">Login</button>
        </form>
    </div>
@endsection
