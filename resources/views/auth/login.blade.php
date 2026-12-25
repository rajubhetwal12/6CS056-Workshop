@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="w-full max-w-md mx-auto mt-4 sm:mt-8 bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-1">Login</h1>
        <p class="text-sm text-gray-600 mb-6">Sign in to manage courses and students.</p>

        @include('partials.errors')

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <x-form-input
                name="email"
                label="Email"
                type="email"
                :required="true"
                placeholder="you@example.com"
            />

            <x-form-input
                name="password"
                label="Password"
                type="password"
                :required="true"
                placeholder="Enter your password"
            />

            <div class="pt-2">
                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer transition"
                >
                    Login
                </button>
            </div>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">
                Create an account
            </a>
        </p>
    </div>
@endsection
