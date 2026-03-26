<aside id="sidebar"
    class="fixed top-0 left-0 w-64 bg-gray-900 h-full text-white transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out z-40 sidebar-scroll overflow-y-auto">
    <div class="p-4 border-b border-gray-700 flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Dashboard</h1>
        <button id="closeSidebar" class="lg:hidden text-gray-400 hover:text-white focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                </path>
            </svg>
        </button>
    </div>
    <nav class="mt-5">
        <a href="{{ route('dashboard') }}"
            class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 active:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-600">
            <i class="fas fa-home mr-3"></i> Home
        </a>
        <a href="{{ route('dashboard-news.index') }}"
            class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 active:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-600">
            <i class="fas fa-chart-line mr-3"></i> News
        </a>
        <a href="{{ route('dashboard-category.index') }}"
            class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 active:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-600">
            <i class="fas fa-users mr-3"></i> Category
        </a>
        <a href="{{ route('dashboard.user') }}"
            class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 active:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-600">
            <i class="fas fa-users mr-3"></i> User
        </a>

    </nav>
</aside>
