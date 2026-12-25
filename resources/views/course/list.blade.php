@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Browse, search, and manage training institute courses.</p>
        </div>

        <a
            href="{{ route('courses.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer transition"
        >
            Create Course
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-200 bg-gray-50">
            <label for="course-search" class="block text-sm font-medium text-gray-700 mb-1">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="block w-full md:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            >
            <p id="course-error" class="mt-2 text-sm text-red-600" style="display: none;"></p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs font-semibold uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Duration (weeks)</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        @php
                            $difficultyClass = match($course->difficulty) {
                                'Easy' => 'bg-green-100 text-green-800',
                                'Medium' => 'bg-amber-100 text-amber-800',
                                'Hard' => 'bg-red-100 text-red-800',
                                default => 'bg-gray-100 text-gray-800',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ $course->duration }}</td>
                            <td class="px-4 py-3 text-gray-700 whitespace-nowrap">Rs. {{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $difficultyClass }}">
                                    {{ $course->difficulty }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $course->is_active ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @can('manage-course', $course)
                                    <div class="inline-flex items-center gap-2">
                                        <a
                                            href="{{ route('courses.show', $course) }}"
                                            class="rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-100 transition"
                                        >
                                            View
                                        </a>
                                        <a
                                            href="{{ route('courses.edit', $course) }}"
                                            class="rounded-md bg-blue-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-blue-700 transition"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('courses.destroy', $course) }}"
                                            method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Are you sure you want to delete this record?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="rounded-md bg-red-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-red-700 cursor-pointer transition"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseError = document.querySelector('#course-error');

        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function getDifficultyBadgeClass(difficulty) {
            if (difficulty === 'Easy') return 'bg-green-100 text-green-800';
            if (difficulty === 'Medium') return 'bg-amber-100 text-amber-800';
            if (difficulty === 'Hard') return 'bg-red-100 text-red-800';
            return 'bg-gray-100 text-gray-800';
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const activeText = course.is_active ? 'Yes' : 'No';
            const activeBadgeClass = course.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700';
            const difficultyBadgeClass = getDifficultyBadgeClass(course.difficulty);

            return `
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap">${escapeHtml(course.id)}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${escapeHtml(course.duration)}</td>
                    <td class="px-4 py-3 text-gray-700 whitespace-nowrap">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ${difficultyBadgeClass}">
                            ${escapeHtml(course.difficulty)}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ${activeBadgeClass}">
                            ${activeText}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <a href="/courses/${encodeURIComponent(course.id)}" class="rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-100 transition">View</a>
                            <a href="/courses/${encodeURIComponent(course.id)}/edit" class="rounded-md bg-blue-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-blue-700 transition">Edit</a>
                            <form action="/courses/${encodeURIComponent(course.id)}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="rounded-md bg-red-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-red-700 cursor-pointer transition">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();
            courseError.style.display = 'none';
            courseError.textContent = '';

            const params = new URLSearchParams();
            if (search.trim() !== '') {
                params.set('search', search.trim());
            }

            const queryString = params.toString();
            const url = queryString ? `/courses/search?${queryString}` : '/courses/search';

            try {
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const courses = await response.json();

                if (!Array.isArray(courses) || courses.length === 0) {
                    courseResults.innerHTML = '<tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseError.textContent = 'Failed to search courses. Please try again.';
                courseError.style.display = 'block';
            }
        }

        searchInput.addEventListener('input', function () {
            const value = this.value;
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function () {
                searchCourses(value);
            }, 300);
        });
    </script>
@endsection
