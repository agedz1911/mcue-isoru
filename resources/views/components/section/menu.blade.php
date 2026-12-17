<nav class="hidden md:flex items-center space-x-4">
    <a href="{{ route('homepage') }}" wire:navigate @if (request()->routeIs('homepage')) aria-current="page" @endif
        class="{{ request()->routeIs('homepage') ? 'text-primary after:w-full' : 'after:w-0' }} relative py-2 text-sm
        hover:text-secondary transition-all duration-300 hover:-translate-y-0.5 after:content-['']
        after:absolute after:left-0 after:bottom-0 after:h-0.5 after:bg-secondary after:rounded-full
        after:transition-all
        after:duration-300 after:ease-out hover:after:w-full">
        Home
    </a>
    <!-- Dropdown Menu dengan Animasi -->
    <div class="relative group">
        <button
            class="{{ request()->routeIs('faculties') || request()->routeIs('committee') || request()->routeIs('important-dates') || request()->routeIs('welcome-message') ? 'text-primary after:w-full' : 'after:w-0' }} flex items-center gap-1.5 py-2 text-sm font-medium  group-hover:text-secondary transition-all duration-300 group-hover:-translate-y-0.5 after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-0.5 after:w-0 after:bg-secondary after:rounded-full after:transition-all after:duration-300 after:ease-out group-hover:after:w-full">
            <span>Congress Information</span>
            <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-180" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <!-- Dropdown Panel -->
        <div
            class="absolute left-0 mt-2 w-52 rounded-2xl bg-base-100/70 shadow-xl shadow-primary/40 border border-base-200 py-2 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 ease-out">
            <a href="{{ route('welcome-message') }}" wire:navigate @if (request()->routeIs('welcome-message'))
                aria-current="page" @endif
                class="{{ request()->routeIs('welcome-message') ? 'text-primary after:w-full' : 'after:w-0' }} block
                px-4 py-2.5 text-sm hover:text-secondary hover:bg-neutral/60 hover:pl-5 transition-all
                duration-200">
                Welcome Message
            </a>
            <a href="{{ route('committee') }}" wire:navigate @if (request()->routeIs('committee')) aria-current="page"
                @endif
                class="{{ request()->routeIs('committee') ? 'text-primary after:w-full' : 'after:w-0' }} block px-4
                py-2.5 text-sm hover:text-secondary hover:bg-neutral/60 hover:pl-5 transition-all duration-200">
                Organizing Committee
            </a>
            <a href="{{ route('faculties') }}" wire:navigate @if (request()->routeIs('faculties')) aria-current="page"
                @endif
                class="{{ request()->routeIs('faculties') ? 'text-primary after:w-full' : 'after:w-0' }} block px-4
                py-2.5 text-sm hover:text-secondary hover:bg-neutral/60 hover:pl-5 transition-all duration-200">
                Faculties
            </a>
            <a href="{{ route('important-dates') }}" wire:navigate @if (request()->routeIs('important-dates'))
                aria-current="page" @endif
                class="{{ request()->routeIs('important-dates') ? 'text-primary after:w-full' : 'after:w-0' }} block
                px-4 py-2.5 text-sm hover:text-secondary hover:bg-neutral/60 hover:pl-5 transition-all duration-200">
                Important Dates
            </a>
        </div>
    </div>

    <div class="relative group">
        <button
            class="{{ request()->routeIs('at-glance') || request()->routeIs('schedule') || request()->routeIs('topics') ? 'text-primary after:w-full' : 'after:w-0' }} flex items-center gap-1.5 py-2 text-sm font-medium  group-hover:text-secondary transition-all duration-300 group-hover:-translate-y-0.5 after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-0.5 after:w-0 after:bg-secondary after:rounded-full after:transition-all after:duration-300 after:ease-out group-hover:after:w-full">
            <span>Programme</span>
            <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-180" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <!-- Dropdown Panel -->
        <div
            class="absolute left-0 mt-2 w-52 rounded-2xl bg-base-100/70 shadow-xl shadow-primary/40 border border-base-200 py-2 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 ease-out">
            <a href="{{ route('topics') }}" wire:navigate @if (request()->routeIs('topics'))
                aria-current="page" @endif
                class="{{ request()->routeIs('topics') ? 'text-primary after:w-full' : 'after:w-0' }} block px-4
                py-2.5 text-sm hover:text-secondary hover:bg-neutral/60 hover:pl-5 transition-all
                duration-200">
                Topics
            </a>
            <a href="{{ route('at-glance') }}" wire:navigate @if (request()->routeIs('at-glance'))
                aria-current="page" @endif
                class="{{ request()->routeIs('at-glance') || request()->routeIs('schedule') ? 'text-primary after:w-full' : 'after:w-0' }} block px-4
                py-2.5 text-sm hover:text-secondary hover:bg-neutral/60 hover:pl-5 transition-all
                duration-200">
                Program at Glance
            </a>
        </div>
    </div>

    {{-- <a href="{{ route('at-glance') }}" wire:navigate @if (request()->routeIs('at-glance')) aria-current="page"
        @endif
        class="{{ request()->routeIs('at-glance') ? 'text-primary after:w-full' : 'after:w-0' }} relative py-2 text-sm
        font-medium hover:text-secondary transition-all duration-300 hover:-translate-y-0.5 after:content-['']
        after:absolute after:left-0 after:bottom-0 after:h-0.5 after:w-0 after:bg-secondary after:rounded-full
        after:transition-all after:duration-300 after:ease-out hover:after:w-full">
        Scientific Program
    </a> --}}

    <!-- Item Hover dengan Garis Bawah Meluncur -->
    <a href="{{ route('reg&acc') }}" wire:navigate @if (request()->routeIs('reg&acc')) aria-current="page" @endif
        class="{{ request()->routeIs('reg&acc') ? 'text-primary after:w-full' : 'after:w-0' }} relative py-2 text-sm
        font-medium hover:text-secondary transition-all duration-300 hover:-translate-y-0.5 after:content-['']
        after:absolute after:left-0 after:bottom-0 after:h-0.5 after:bg-secondary after:rounded-full
        after:transition-all
        after:duration-300 after:ease-out hover:after:w-full">
        Registration & Accommodation
    </a>

    <div class="relative group">
        <button class="{{request()->routeIs('submission-abstract') ? 'text-primary after:w-full' : 'after:w-0'}} flex items-center gap-1.5 py-2 text-sm font-medium
            group-hover:text-secondary transition-all duration-300 group-hover:-translate-y-0.5 after:content-['']
            after:absolute after:left-0 after:bottom-0 after:h-0.5 after:w-0 after:bg-secondary after:rounded-full
            after:transition-all after:duration-300 after:ease-out group-hover:after:w-full">
            <span>Abstract</span>
            <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-180" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <!-- Dropdown Panel -->
        <div
            class="absolute left-0 mt-2 w-52 rounded-2xl bg-base-100/70 shadow-xl shadow-primary/40 border border-base-200 py-2 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 ease-out">
            <a href="{{ route('submission-abstract') }}" wire:navigate @if (request()->routeIs('submission-abstract'))
                aria-current="page" @endif
                class="{{ request()->routeIs('submission-abstract') ? 'text-primary after:w-full' : 'after:w-0' }}
                block
                px-4 py-2.5 text-sm hover:text-secondary hover:bg-neutral/60 hover:pl-5 transition-all duration-200">
                Abstract Submission
            </a>
            <a href="#"
                class="block px-4 py-2.5 text-sm  hover:text-secondary hover:bg-neutral/60 hover:pl-5 transition-all duration-200">
                Free Paper Presentation Submission
            </a>
            <a href="#"
                class="block px-4 py-2.5 text-sm  hover:text-secondary hover:bg-neutral/60 hover:pl-5 transition-all duration-200">
                Free Paper Schedule
            </a>

        </div>
    </div>
    <a href="{{ route('become-sponsors') }}" wire:navigate @if (request()->routeIs('become-sponsors')) aria-current="page" @endif
        class="{{ request()->routeIs('become-sponsors') || request()->routeIs('sponsors') ? 'text-primary after:w-full' : 'after:w-0' }} relative py-2 text-sm font-medium  hover:text-secondary transition-all duration-300 hover:-translate-y-0.5 after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-0.5 after:w-0 after:bg-secondary after:rounded-full after:transition-all after:duration-300 after:ease-out hover:after:w-full">
        Become a Sponsor
    </a>
    <div class="relative group">
        <button
            class="{{request()->routeIs('venue') || request()->routeIs('visiting') ? 'text-primary after:w-full' : 'after:w-0'}} flex items-center gap-1.5 py-2 text-sm font-medium  group-hover:text-secondary transition-all duration-300 group-hover:-translate-y-0.5 after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-0.5 after:w-0 after:bg-secondary after:rounded-full after:transition-all after:duration-300 after:ease-out group-hover:after:w-full">
            <span>Visiting</span>
            <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-180" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <!-- Dropdown Panel -->
        <div
            class="absolute left-0 mt-2 w-52 rounded-2xl bg-base-100/70 shadow-xl shadow-base-200/70 border border-base-200 py-2 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 ease-out">
            <a href="{{ route('venue') }}" wire:navigate @if (request()->routeIs('venue'))
                aria-current="page" @endif
                class="{{ request()->routeIs('venue') ? 'text-primary after:w-full' : 'after:w-0' }} block px-4 py-2.5
                text-sm hover:text-secondary hover:bg-neutral/60 hover:pl-5 transition-all duration-200">
                Venue
            </a>
            <a href="{{ route('visiting') }}" wire:navigate @if (request()->routeIs('visiting'))
                aria-current="page" @endif
                class="{{ request()->routeIs('visiting') ? 'text-primary after:w-full' : 'after:w-0' }} block px-4 py-2.5
                text-sm hover:text-secondary hover:bg-neutral/60 hover:pl-5 transition-all
                duration-200">
                About Malang
            </a>
        </div>
    </div>

    <a href="{{ route('contact') }}" wire:navigate class="btn btn-primary btn-sm">
        <i class="fas fa-envelope mr-2"></i>
        Contact
    </a>
</nav>