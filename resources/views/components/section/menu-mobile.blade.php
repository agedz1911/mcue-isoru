<nav class="space-y-4">
    <ul class="flex flex-col gap-1.5">
        <li>
            <a href="{{ route('homepage') }}" wire:navigate
                class="{{ request()->routeIs('homepage') ? 'text-primary' : '' }} justify-between hover:text-primary after:content-[''] relative after:absolute flex items-center hover:after:items-center transition-all after:transition-all duration-300 after:duration-300 after:bg-primary hover:ps-3 after:left-0 after:h-0 hover:after:h-1.25 after:w-0 hover:after:w-1.25 after:rounded-full">Home
                <i class="fa-solid fa-angle-right"></i></a>
        </li>
        <li>
            <a href="{{ route('welcome-message') }}"
                class="{{ request()->routeIs('welcome-message') ? 'text-primary' : '' }} justify-between hover:text-primary after:content-[''] relative after:absolute flex items-center hover:after:items-center transition-all after:transition-all duration-300 after:duration-300 after:bg-primary hover:ps-3 after:left-0 after:h-0 hover:after:h-1.25 after:w-0 hover:after:w-1.25 after:rounded-full">Welcome
                Message
                <i class="fa-solid fa-angle-right"></i></a>
        </li>
        <li>
            <a href="{{ route('committee') }}" wire:navigate
                class="{{ request()->routeIs('committee') ? 'text-primary' : '' }} justify-between hover:text-primary after:content-[''] relative after:absolute flex items-center hover:after:items-center transition-all after:transition-all duration-300 after:duration-300 after:bg-primary hover:ps-3 after:left-0 after:h-0 hover:after:h-1.25 after:w-0 hover:after:w-1.25 after:rounded-full">Organizing
                Committee
                <i class="fa-solid fa-angle-right"></i></a>
        </li>
        <li>
            <a href="{{ route('faculties') }}" wire:navigate
                class="{{ request()->routeIs('faculties') ? 'text-primary' : '' }} justify-between hover:text-primary after:content-[''] relative after:absolute flex items-center hover:after:items-center transition-all after:transition-all duration-300 after:duration-300 after:bg-primary hover:ps-3 after:left-0 after:h-0 hover:after:h-1.25 after:w-0 hover:after:w-1.25 after:rounded-full">Faculties
                <i class="fa-solid fa-angle-right"></i></a>
        </li>
        <li>
            <a href="{{ route('important-dates') }}" wire:navigate
                class="{{ request()->routeIs('important-dates') ? 'text-primary' : '' }} justify-between hover:text-primary after:content-[''] relative after:absolute flex items-center hover:after:items-center transition-all after:transition-all duration-300 after:duration-300 after:bg-primary hover:ps-3 after:left-0 after:h-0 hover:after:h-1.25 after:w-0 hover:after:w-1.25 after:rounded-full">Important
                Dates
                <i class="fa-solid fa-angle-right"></i></a>
        </li>
        <li>
            <a href="{{ route('topics') }}" wire:navigate
                class="{{ request()->routeIs('topics') ? 'text-primary' : '' }} justify-between hover:text-primary after:content-[''] relative after:absolute flex items-center hover:after:items-center transition-all after:transition-all duration-300 after:duration-300 after:bg-primary hover:ps-3 after:left-0 after:h-0 hover:after:h-1.25 after:w-0 hover:after:w-1.25 after:rounded-full">Topics
                <i class="fa-solid fa-angle-right"></i></a>
        </li>
        <li>
            <a href="{{ route('at-glance') }}" wire:navigate
                class="{{ request()->routeIs('at-glance') ? 'text-primary' : '' }} justify-between hover:text-primary after:content-[''] relative after:absolute flex items-center hover:after:items-center transition-all after:transition-all duration-300 after:duration-300 after:bg-primary hover:ps-3 after:left-0 after:h-0 hover:after:h-1.25 after:w-0 hover:after:w-1.25 after:rounded-full">Program at Glance
                <i class="fa-solid fa-angle-right"></i></a>
        </li>
        <li>
            <a href="{{ route('reg&acc') }}" wire:navigate
                class="{{ request()->routeIs('reg&acc') ? 'text-primary' : '' }} justify-between hover:text-primary after:content-[''] relative after:absolute flex items-center hover:after:items-center transition-all after:transition-all duration-300 after:duration-300 after:bg-primary hover:ps-3 after:left-0 after:h-0 hover:after:h-1.25 after:w-0 hover:after:w-1.25 after:rounded-full">Registration
                & Accommodation
                <i class="fa-solid fa-angle-right"></i></a>
        </li>
        <li>
            <a href="{{ route('submission-abstract') }}" wire:navigate
                class="{{ request()->routeIs('submission-abstract') ? 'text-primary' : '' }} justify-between hover:text-primary after:content-[''] relative after:absolute flex items-center hover:after:items-center transition-all after:transition-all duration-300 after:duration-300 after:bg-primary hover:ps-3 after:left-0 after:h-0 hover:after:h-1.25 after:w-0 hover:after:w-1.25 after:rounded-full">Abstract
                Submission
                <i class="fa-solid fa-angle-right"></i></a>
        </li>
        <li>
            <a
                class="justify-between hover:text-primary after:content-[''] relative after:absolute flex items-center hover:after:items-center transition-all after:transition-all duration-300 after:duration-300 after:bg-primary hover:ps-3 after:left-0 after:h-0 hover:after:h-1.25 after:w-0 hover:after:w-1.25 after:rounded-full">Free
                Paper Presentation Submission
                <i class="fa-solid fa-angle-right"></i></a>
        </li>
        <li>
            <a
                class="justify-between hover:text-primary after:content-[''] relative after:absolute flex items-center hover:after:items-center transition-all after:transition-all duration-300 after:duration-300 after:bg-primary hover:ps-3 after:left-0 after:h-0 hover:after:h-1.25 after:w-0 hover:after:w-1.25 after:rounded-full">Free
                Paper Schedule
                <i class="fa-solid fa-angle-right"></i></a>
        </li>
        <li>
            <a href="{{route('become-sponsors')}}" wire:navigate
                class="{{ request()->routeIs('become-sponsors') || request()->routeIs('sponsors') ? 'text-primary' : '' }} justify-between hover:text-primary after:content-[''] relative after:absolute flex items-center hover:after:items-center transition-all after:transition-all duration-300 after:duration-300 after:bg-primary hover:ps-3 after:left-0 after:h-0 hover:after:h-1.25 after:w-0 hover:after:w-1.25 after:rounded-full">Become
                a Sponsor
                <i class="fa-solid fa-angle-right"></i></a>
        </li>
        <li>
            <a href="{{ route('venue') }}" wire:navigate
                class="{{ request()->routeIs('venue') ? 'text-primary' : '' }} justify-between hover:text-primary after:content-[''] relative after:absolute flex items-center hover:after:items-center transition-all after:transition-all duration-300 after:duration-300 after:bg-primary hover:ps-3 after:left-0 after:h-0 hover:after:h-1.25 after:w-0 hover:after:w-1.25 after:rounded-full">Venue
                <i class="fa-solid fa-angle-right"></i></a>
        </li>
        <li>
            <a href="{{ route('visiting') }}" wire:navigate
                class="{{ request()->routeIs('visiting') ? 'text-primary' : '' }} justify-between hover:text-primary after:content-[''] relative after:absolute flex items-center hover:after:items-center transition-all after:transition-all duration-300 after:duration-300 after:bg-primary hover:ps-3 after:left-0 after:h-0 hover:after:h-1.25 after:w-0 hover:after:w-1.25 after:rounded-full">About
                Malang
                <i class="fa-solid fa-angle-right"></i></a>
        </li>
        <li>
            <a href="{{ route('contact') }}" wire:navigate class="btn btn-primary"><i class="fas fa-envelope mr-2"></i>Contact</a>
        </li>

    </ul>
</nav>