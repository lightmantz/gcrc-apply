<div class="relative" x-data="{ dropdownOpen: false }" @click.outside="dropdownOpen = false">
    <a class="flex items-center gap-4" href="#" @click.prevent="dropdownOpen = ! dropdownOpen">
        <span class="hidden text-right lg:block">
            <span class="block text-sm font-medium text-black dark:text-white">
                {{ auth()->user()->name }} <!-- Dynamic Name -->
            </span>
            <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">
                {{ auth()->user()->getRoleNames()->first() ?? 'Admin' }} <!-- Dynamic Role -->
            </span>
        </span>

        <!-- Dynamic Avatar (If user has no image, use a default placeholder or logo) -->
        <span class="h-12 w-12 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center">
            <img src="{{ asset('images/gabbie-logo.png') }}" alt="User" class="h-full w-full object-cover" />
        </span>

        <svg class="hidden fill-current sm:block" width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M0.410765 0.910734C0.736202 0.585297 1.26384 0.585297 1.58928 0.910734L6.00002 5.32148L10.4108 0.910734C10.7362 0.585297 11.2638 0.585297 11.5893 0.910734C11.9147 1.23617 11.9147 1.76381 11.5893 2.08924L6.58928 7.08924C6.26384 7.41468 5.7362 7.41468 5.41077 7.08924L0.410765 2.08924C0.0853276 1.76381 0.0853276 1.23617 0.410765 0.910734Z" fill="" />
        </svg>
    </a>

    <!-- Dropdown Start -->
    <div
        x-show="dropdownOpen"
        class="absolute right-0 mt-4 flex w-62.5 flex-col rounded-md border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark"
        style="display: none;"
    >
        <!-- Dropdown items -->
        <ul class="flex flex-col gap-5 border-b border-stroke px-6 py-7.5 dark:border-strokedark">
            <li>
                <a href="#" class="flex items-center gap-3.5 text-sm font-medium duration-300 ease-in-out hover:text-primary lg:text-base">
                    <svg class="fill-current" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12 1.5C12.4142 1.5 12.75 1.83579 12.75 2.25V10.5H20.25C20.6642 10.5 21 10.8358 21 11.25C21 11.6642 20.6642 12 20.25 12H12.75V19.5C12.75 19.9142 12.4142 20.25 12 20.25C11.5858 20.25 11.25 19.9142 11.25 19.5V12H3.75C3.33579 12 3 11.6642 3 11.25C3 10.8358 3.33579 10.5 3.75 10.5H11.25V2.25C11.25 1.83579 11.5858 1.5 12 1.5Z" fill=""/>
                    </svg>
                    Account Settings
                </a>
            </li>
            <li>
                <a href="#" class="flex items-center gap-3.5 text-sm font-medium duration-300 ease-in-out hover:text-primary lg:text-base">
                    <svg class="fill-current" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M11 0C8.24281 0 6 2.24281 6 5C6 7.75719 8.24281 10 11 10C13.7572 10 16 7.75719 16 5C16 2.24281 13.7572 0 11 0Z" fill=""/>
                        <path d="M10.75 12C7.02297 12 4 15.0229 4 18.75V20.5C4 21.3284 4.67157 22 5.5 22H17.5C18.3284 22 19 21.3284 19 20.5V18.75C19 15.0229 15.977 12 12.25 12H10.75Z" fill=""/>
                    </svg>
                    My Profile
                </a>
            </li>
        </ul>
        
        <!-- Logout Form -->
        <form method="POST" action="{{ route('logout') }}" class="px-6 py-5">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3.5 text-sm font-medium duration-300 ease-in-out hover:text-primary lg:text-base text-red-500">
                <svg class="fill-current" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.25 1.5C8.25 1.08579 8.58579 0.75 9 0.75H16.5C17.7426 0.75 18.75 1.75736 18.75 3V19C18.75 20.2426 17.7426 21.25 16.5 21.25H9C8.58579 21.25 8.25 20.9142 8.25 20.5C8.25 20.0858 8.58579 19.75 9 19.75H16.5C16.9142 19.75 17.25 19.4142 17.25 19V3C17.25 2.58579 16.9142 2.25 16.5 2.25H9C8.58579 2.25 8.25 1.91421 8.25 1.5ZM12.5303 10.4697C12.8232 10.7626 12.8232 11.2374 12.5303 11.5303L9.78033 14.2803C9.48744 14.5732 9.01256 14.5732 8.71967 14.2803C8.42678 13.9874 8.42678 13.5126 8.71967 13.2197L10.4393 11.5H1.5C1.08579 11.5 0.75 11.1642 0.75 10.75C0.75 10.3358 1.08579 10 1.5 10H10.4393L8.71967 8.28033C8.42678 7.98744 8.42678 7.51256 8.71967 7.21967C9.01256 6.92678 9.48744 6.92678 9.78033 7.21967L12.5303 9.96967C12.8232 10.2626 12.8232 10.7374 12.5303 11.0303L12.5303 10.4697Z" fill=""/>
                </svg>
                Logout
            </button>
        </form>
    </div>
</div>