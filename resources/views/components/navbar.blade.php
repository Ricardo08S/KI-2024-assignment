<nav class="bg-white w-full z-20 top-0 sticky start-0 border-b border-gray-200">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
        <a href="/dashboard" class="flex items-center space-x-3 rtl:space-x-reverse">
            <span class="self-center text-2xl font-semibold whitespace-nowrap">Abisun</span>
        </a>
        <div class="flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault();
                                    this.closest('form').submit();" class="font-medium px-3 py-2 rounded">
                    {{ __('Log Out') }}
                </x-responsive-nav-link>
            </form>
        </div>
        <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="navbar-sticky">
            <ul class="flex flex-col p-4 md:p-0 mt-4 font-medium border border-gray-100 rounded-lg bg-gray-50 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-white">
                <li>
                    <a href="/dashboard"    
                        class="block py-2 px-3 rounded 
                        {{ Request::is('dashboard') ? 'text-blue-700 bg-blue-700' : 'text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700' }} 
                        md:bg-transparent md:p-0">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="/biodata/create"
                        class="block py-2 px-3 rounded 
                        {{ Request::is('biodata*') ? 'text-blue-700 bg-blue-700' : 'text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700' }} 
                        md:bg-transparent md:p-0">
                        Biodata
                    </a>
                </li>
                <li>
                    <a href="/friends"    
                        class="block py-2 px-3 rounded 
                        {{ Request::is('friends') ? 'text-blue-700 bg-blue-700' : 'text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700' }} 
                        md:bg-transparent md:p-0">
                        Friends
                    </a>
                </li>
                <li>
                    <a href="/inbox"    
                        class="block py-2 px-3 rounded 
                        {{ Request::is('inbox') ? 'text-blue-700 bg-blue-700' : 'text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700' }} 
                        md:bg-transparent md:p-0">
                        Inbox
                    </a>
                </li>
                <li>
                    <a href="/profile"
                        class="block py-2 px-3 rounded 
                        {{ Request::is('profile') ? 'text-blue-700 bg-blue-700' : 'text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700' }} 
                        md:bg-transparent md:p-0">
                        Profile
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
