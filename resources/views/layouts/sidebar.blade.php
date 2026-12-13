<aside
    :class="$store.sidebar.isMobileOpen ? 'translate-x-0' : '-translate-x-full'"
    class="absolute left-0 top-0 z-9999 flex h-screen w-[290px] flex-col overflow-y-hidden bg-black duration-300 ease-linear dark:bg-boxdark lg:static lg:translate-x-0"
>
    {{-- Brand --}}
    <div class="flex items-center justify-between gap-2 px-6 py-5.5 lg:py-6.5">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
            <span class="text-white text-xl font-bold tracking-wide">Gabriella</span>
            <span class="text-gray-400 text-xs">Admin</span>
        </a>

        {{-- Mobile Close/Toggle Button --}}
        <button
            @click="$store.sidebar.setMobileOpen(false)"
            class="block lg:hidden text-white"
        >
            <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20">
                <path d="M2 5h16M2 10h16M2 15h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>
    </div>

    {{-- Nav --}}
    <nav class="mt-4 flex flex-col gap-1 px-4 py-4">
        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
           class="group flex items-center gap-3 rounded-md px-4 py-2.5 text-sm font-medium
                  {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <span class="text-lg">📊</span>
            <span>Dashibodi</span>
        </a>

        {{-- Applications --}}
        <a href="{{ route('admin.applications.index') }}"
           class="group flex items-center gap-3 rounded-md px-4 py-2.5 text-sm font-medium
                  {{ request()->routeIs('admin.applications.*') ? 'bg-primary text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <span class="text-lg">📝</span>
            <span>Maombi</span>
        </a>

        {{-- Users --}}
        <a href="{{ route('admin.users.index') }}"
           class="group flex items-center gap-3 rounded-md px-4 py-2.5 text-sm font-medium
                  {{ request()->routeIs('admin.users.*') ? 'bg-primary text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <span class="text-lg">👥</span>
            <span>Watumiaji</span>
        </a>

        {{-- Settings --}}
        <a href="{{ route('admin.settings.edit') }}"
           class="group flex items-center gap-3 rounded-md px-4 py-2.5 text-sm font-medium
                  {{ request()->routeIs('admin.settings.*') ? 'bg-primary text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <span class="text-lg">⚙️</span>
            <span>Mipangilio</span>
        </a>

        {{-- Logs --}}
        <a href="{{ route('admin.logs.index') }}"
           class="group flex items-center gap-3 rounded-md px-4 py-2.5 text-sm font-medium
                  {{ request()->routeIs('admin.logs.*') ? 'bg-primary text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
            <span class="text-lg">🗂️</span>
            <span>Kumbukumbu</span>
        </a>
    </nav>

    {{-- User footer --}}
    <div class="mt-auto px-4 pb-6">
        <div class="rounded-md bg-gray-800 px-3 py-3 text-sm text-gray-300">
            <div class="font-semibold text-white">{{ auth()->user()->name }}</div>
            <div class="text-xs truncate">{{ auth()->user()->email }}</div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button class="w-full bg-red-600 hover:bg-red-700 text-white rounded py-1.5 text-xs font-semibold">
                    Toka
                </button>
            </form>
        </div>
    </div>
</aside>