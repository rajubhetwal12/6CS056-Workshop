@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Course</h1>
            <p class="mt-1 text-sm text-gray-600">Update the details for {{ $course->name }}.</p>
        </div>

        @include('partials.errors')

        <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <x-form-input
                name="name"
                label="Name"
                type="text"
                :value="$course->name"
            />

            <x-form-textarea
                name="description"
                label="Description"
                :value="$course->description"
            />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input
                    name="duration"
                    label="Duration (weeks)"
                    type="number"
                    :value="$course->duration"
                />

                <x-form-input
                    name="fee"
                    label="Fee"
                    type="number"
                    step="0.01"
                    :value="$course->fee"
                />
            </div>

            <x-form-select
                name="difficulty"
                label="Difficulty"
                :options="['Easy', 'Medium', 'Hard']"
                :selected="$course->difficulty ?? ''"
            />

            <div>
                <input type="hidden" name="is_active" value="0">
                <label for="is_active" class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 cursor-pointer">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}
                    >
                    Active
                </label>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer transition"
                >
                    Update Course
                </button>

                <a
                    href="{{ route('courses.index') }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition"
                >
                    Back to Courses
                </a>
            </div>
        </form>
    </div>
@endsection
