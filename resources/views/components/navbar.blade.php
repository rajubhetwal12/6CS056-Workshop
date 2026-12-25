<nav class="bg-gray-900 text-white shadow-sm">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a
            href="@auth{{ route('courses.index') }}@else{{ route('login') }}@endauth"
            class="text-lg font-bold tracking-tight text-white hover:text-blue-300 transition"
        >
            Training Institute
        </a>

        <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-3">
            @auth
                <a
                    href="{{ route('courses.index') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Courses
                </a>

                <a
                    href="{{ route('students.index') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Students
                </a>

                <span class="px-3 py-2 text-sm text-gray-300 border-t border-gray-800 md:border-t-0 md:border-l md:border-gray-700 md:pl-4">
                    {{ auth()->user()->name }} ({{ auth()->user()->role }})
                </span>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button
                        type="submit"
                        class="w-full md:w-auto text-left md:text-center px-3 py-2 rounded-md text-sm font-medium bg-gray-800 text-gray-200 hover:bg-red-600 hover:text-white transition cursor-pointer"
                    >
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a
                    href="{{ route('login') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Login
                </a>

                <a
                    href="{{ route('register') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Register
                </a>
            @endguest
        </div>
    </div>
</nav>
