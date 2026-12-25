@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
            <p class="mt-1 text-sm text-gray-600">Profile information for the selected student.</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-2">
            <a
                href="{{ route('students.edit', $student) }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition"
            >
                Edit Student
            </a>

            <a
                href="{{ route('students.index') }}"
                class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition"
            >
                Back to Students
            </a>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">ID</p>
                <p class="mt-1 text-base font-medium text-gray-900">{{ $student->id }}</p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Name</p>
                <p class="mt-1 text-base font-semibold text-gray-900">{{ $student->name }}</p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Email</p>
                <p class="mt-1 text-base font-medium text-gray-900">{{ $student->email }}</p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Phone</p>
                <p class="mt-1 text-base font-medium text-gray-900">{{ $student->phone }}</p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Date of Birth</p>
                <p class="mt-1 text-base font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}</p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Age</p>
                <p class="mt-1 text-base font-medium text-gray-900">{{ $student->age ?? 'Not available' }}</p>
            </div>

            <div class="md:col-span-2 pt-4 border-t border-gray-100">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Address</p>
                <p class="mt-1 text-sm leading-relaxed text-gray-800">{{ $student->address ?: 'No address provided.' }}</p>
            </div>
        </div>
    </div>
@endsection
