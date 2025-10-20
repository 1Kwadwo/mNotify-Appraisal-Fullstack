<nav class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center">
                <!-- mNotify Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center">
                    <img src="{{ asset('images/mnotify-logo.svg') }}" alt="mNotify Logo" class="h-10 w-auto">
                </a>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:ml-10 sm:flex">
                    <a href="{{ route('dashboard') }}"
                       class="text-orange-600 hover:text-orange-700 font-medium {{ request()->routeIs('dashboard') ? 'underline' : '' }}">
                        Performance Appraisal
                    </a>
                </div>
            </div>

            <!-- Right Side - Notifications & User Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-4">
                <!-- Notification Center -->
                <livewire:notification-center />
                
                <!-- User Dropdown -->
                <div class="relative">
                    <button id="user-menu-button"
                            onclick="document.getElementById('dropdown-menu').classList.toggle('hidden')"
                            class="flex items-center text-sm font-medium text-gray-600 hover:text-gray-800 focus:outline-none">
                        <span>{{ Auth::user()->name ?? 'User' }}</span>
                        <svg class="ml-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                  clip-rule="evenodd" />
                        </svg>
                    </button>

                    <!-- Dropdown -->
                    <div id="dropdown-menu"
                         class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg py-2 z-50">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            Profile
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Simple Dropdown Toggle Script -->
<script>
    document.addEventListener('click', function (e) {
        const menuButton = document.getElementById('user-menu-button');
        const menu = document.getElementById('dropdown-menu');
        if (!menuButton.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });
</script>