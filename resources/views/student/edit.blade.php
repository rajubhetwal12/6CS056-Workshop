@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Student</h1>
            <p class="mt-1 text-sm text-gray-600">Update student details for {{ $student->name }}.</p>
        </div>

        @include('partials.errors')

        <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <x-form-input
                name="name"
                label="Name"
                type="text"
                :value="$student->name"
            />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input
                    name="email"
                    label="Email"
                    type="email"
                    :value="$student->email"
                />

                <x-form-input
                    name="phone"
                    label="Phone"
                    type="text"
                    :value="$student->phone"
                />
            </div>

            <x-form-textarea
                name="address"
                label="Address"
                :rows="3"
                :value="$student->address"
            />

            <x-form-input
                name="date_of_birth"
                label="Date of Birth"
                type="date"
                :value="$student->date_of_birth?->format('Y-m-d')"
            />

            <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer transition"
                >
                    Update Student
                </button>

                <a
                    href="{{ route('students.index') }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition"
                >
                    Back to Students
                </a>
            </div>
        </form>
    </div>
@endsection
