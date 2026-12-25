@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="w-full max-w-md mx-auto mt-4 sm:mt-8 bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-1">Register</h1>
        <p class="text-sm text-gray-600 mb-6">Create a new staff account for the Training Institute.</p>

        @include('partials.errors')

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <x-form-input
                name="name"
                label="Name"
                type="text"
                :required="true"
                placeholder="Full name"
            />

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
                placeholder="Create a password"
            />

            <x-form-input
                name="password_confirmation"
                label="Confirm Password"
                type="password"
                :required="true"
                placeholder="Re-enter your password"
            />

            <div class="pt-2">
                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer transition"
                >
                    Register
                </button>
            </div>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already registered?
            <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">
                I already have an account
            </a>
        </p>
    </div>
@endsection
