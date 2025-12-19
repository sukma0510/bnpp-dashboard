<!-- Settings Dropdown -->
<div class="hidden sm:flex sm:items-center sm:ml-6">
    <x-dropdown align="right" width="48">
        <x-slot name="trigger">
            <button class="flex items-center text-sm font-medium text-gray-500">
                {{ Auth::user()->name }}
            </button>
        </x-slot>

        <x-slot name="content">
            <!-- Profile -->
            <x-dropdown-link :href="route('profile.edit')">
                Profile
            </x-dropdown-link>

            <!-- Team Management & Other -->
            <!-- ... -->

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-dropdown-link onclick="event.preventDefault(); this.closest('form').submit();">
                    Logout
                </x-dropdown-link>
            </form>
        </x-slot>
    </x-dropdown>
</div>
