@php
$user = Auth::user();
$isStaff = $user && method_exists($user, 'isStaff')
? $user->isStaff()
: ($user && in_array($user->role, ['koordinator', 'panitia'], true));
$isCandidate = $user && method_exists($user, 'isCandidate')
? $user->isCandidate()
: ($user && $user->role === 'calon_asisten');
$canAccessClasses = $isStaff || ($isCandidate && $user->hasConfirmedClassAccess());
@endphp

<nav x-data="{ open: false }" class="bg-forest-950 text-white border-b-2 border-forest-950 sticky top-0 z-30">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-6">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2.5 px-2.5 py-1.5 bg-forest-800 border-2 border-white/80 shadow-brutal-sm">
                        <x-application-logo class="block h-6 w-auto fill-current text-limecard" />
                        <span class="font-extrabold text-xs uppercase tracking-wider text-white">WargaLab</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:flex sm:items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if ($isStaff)
                    <x-nav-link :href="route('periods.index')" :active="request()->routeIs('periods.*')">
                        {{ __('Periode') }}
                    </x-nav-link>
                    @endif

                    @if ($isStaff || $isCandidate)
                    <x-nav-link :href="route('applications.index')" :active="request()->routeIs('applications.*')">
                        {{ __('Pendaftaran') }}
                    </x-nav-link>

                    <x-nav-link :href="route('selection.index')" :active="request()->routeIs('selection.*')">
                        {{ __('Seleksi') }}
                    </x-nav-link>

                    @endif

                    @if ($canAccessClasses)
                    <x-nav-link :href="route('classes.index')" :active="request()->routeIs('classes.*')">
                        {{ __('Kelas') }}
                    </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48" contentClasses="py-1 bg-white border-2 border-forest-950 shadow-brutal text-ink">
                    <x-slot name="trigger">
                        <button type="button" class="inline-flex items-center gap-2 px-3 py-2 border-2 border-white/75 bg-forest-800 text-xs font-bold uppercase tracking-wider text-white hover:bg-forest-700 focus:outline-none transition">
                            <span>{{ $user?->name }}</span>
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 border-b border-forest-950/20 text-[11px] font-bold uppercase tracking-wider text-forest-800">
                            {{ str_replace('_', ' ', $user?->role ?? '') }}
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" type="button" class="inline-flex items-center justify-center p-2 border-2 border-white/75 bg-forest-800 text-white hover:bg-forest-700 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-forest-900 border-t-2 border-forest-950">
        <div class="pt-2 pb-3 space-y-1 px-3">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if ($isStaff)
            <x-responsive-nav-link :href="route('periods.index')" :active="request()->routeIs('periods.*')">
                {{ __('Periode') }}
            </x-responsive-nav-link>
            @endif

            @if ($isStaff || $isCandidate)
            <x-responsive-nav-link :href="route('applications.index')" :active="request()->routeIs('applications.*')">
                {{ __('Pendaftaran') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('selection.index')" :active="request()->routeIs('selection.*')">
                {{ __('Seleksi') }}
            </x-responsive-nav-link>

            @endif

            @if ($canAccessClasses)
            <x-responsive-nav-link :href="route('classes.index')" :active="request()->routeIs('classes.*')">
                {{ __('Kelas') }}
            </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-4 border-t-2 border-forest-950 px-3">
            <div class="px-2">
                <div class="font-bold text-sm text-white">{{ $user?->name }}</div>
                <div class="font-medium text-xs text-forest-100">{{ $user?->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>