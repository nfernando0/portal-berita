<header class="bg-white shadow-md p-4 flex justify-between items-center z-20">
    <div class="flex items-center">
        <button id="openSidebar" class="lg:hidden text-gray-600 hover:text-gray-900 focus:outline-none mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
        <h2 class="text-xl font-semibold text-gray-800">Page Title</h2>
    </div>
    <div class="flex items-center space-x-4">
        <input type="text" placeholder="Search..."
            class="border border-gray-300 rounded-md px-3 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <div class="relative">
            <button id="userMenuButton"
                class="flex items-center space-x-2 text-gray-600 hover:text-gray-900 focus:outline-none">
                <span>{{ Auth()->user()->username }}</span>
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                    </path>
                </svg>
            </button>
            <div id="userMenu" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10 hidden">
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Settings</a>
                <div class="border-t border-gray-100"></div>
                <form action="{{ route('logout.store') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="block px-4 py-2 w-full text-left cursor-pointer text-sm text-gray-700 hover:bg-gray-100">Sign
                        Out</button>
                </form>
            </div>
        </div>
    </div>
</header>
