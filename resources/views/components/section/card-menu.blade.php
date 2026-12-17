<section class="py-16 sm:py-24 bg-base-100 border-b border-primary/20 relative overflow-hidden">
    <div class="pointer-events-none absolute top-0 left-1/2 -translate-x-1/2 w-175 h-87.5 bg-linear-to-tr from-neutral/10 via-primary/10 to-transparent blur-3xl rounded-full"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center sm:text-start mb-8">
            <h2 class="text-3xl sm:text-4xl font-bold bg-linear-to-t from-white to-slate-500 bg-clip-text text-transparent mt-2">
                Everything you need, in one place
            </h2>
            
        </div>

        <div class="group-rule">
            <span>Congress Information</span>
        </div>

        <div class="flex flex-wrap justify-center gap-5 [&>a]:w-[calc((100%-1.25rem)/2)] lg:[&>a]:w-[calc((100%-3.75rem)/4)]">
            <!-- Card 1 -->
            <a href="{{route('welcome-message')}}" wire:navigate class="group relative overflow-hidden rounded-2xl bg-primary/30 p-6 sm:p-7 border border-primary shadow-xs hover:shadow-lg hover:border-primary transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center mb-5 group-hover:bg-neutral group-hover:text-white transition-colors duration-300">
                    <i class="fa-regular w-5 h-5 font-bold fa-message"></i>
                </div>
                <h3 class="text-lg font-bold tracking-wider text-slate-200 group-hover:text-neutral transition-colors">
                    Welcome Message
                </h3>
                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-warning">
                    Read more
                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </span>
                <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-neutral group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="{{route('committee')}}" wire:navigate class="group relative overflow-hidden rounded-2xl bg-primary/30 p-6 sm:p-7 border border-primary shadow-xs hover:shadow-lg hover:border-primary transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center mb-5 group-hover:bg-neutral group-hover:text-white transition-colors duration-300">
                    <i class="fa w-5 h-5 font-bold fa-users"></i>
                </div>
                <h3 class="text-lg font-bold tracking-wider text-slate-200 group-hover:text-neutral transition-colors">
                    Organizing Committee
                </h3>
                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-warning">
                    View
                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </span>
                <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-neutral group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="{{route('faculties')}}" wire:navigate class="group relative overflow-hidden rounded-2xl bg-primary/30 p-6 sm:p-7 border border-primary shadow-xs hover:shadow-lg hover:border-primary transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center mb-5 group-hover:bg-neutral group-hover:text-white transition-colors duration-300">
                    <i class="fa w-5 h-5 font-bold fa-user-graduate"></i>
                </div>
                <h3 class="text-lg font-bold tracking-wider text-slate-200 group-hover:text-neutral transition-colors">
                    Faculties
                </h3>
                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-warning">
                    View
                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </span>
                <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-neutral group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="{{route('important-dates')}}" wire:navigate class="group relative overflow-hidden rounded-2xl bg-primary/30 p-6 sm:p-7 border border-primary shadow-xs hover:shadow-lg hover:border-primary transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center mb-5 group-hover:bg-neutral group-hover:text-white transition-colors duration-300">
                    <i class="fa w-5 h-5 font-bold fa-calendar"></i>
                </div>
                <h3 class="text-lg font-bold tracking-wider text-slate-200 group-hover:text-neutral transition-colors">
                    Important Dates
                </h3>
                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-warning">
                    View
                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </span>
                <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-neutral group-hover:w-full transition-all duration-300"></span>
            </a>
        </div>
        <div class="group-rule">
            <span>Abstract</span>
        </div>

        <div class="flex flex-wrap justify-center gap-5 [&>a]:w-[calc((100%-1.25rem)/2)] lg:[&>a]:w-[calc((100%-3.75rem)/4)]">
            <!-- Card 1 -->
            <a href="{{route('submission-abstract')}}" wire:navigate class="group relative overflow-hidden rounded-2xl bg-primary/30 p-6 sm:p-7 border border-primary shadow-xs hover:shadow-lg hover:border-primary transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center mb-5 group-hover:bg-neutral group-hover:text-white transition-colors duration-300">
                    <i class="fa-solid w-5 h-5 font-bold fa-file-upload"></i>
                </div>
                <h3 class="text-lg font-bold tracking-wider text-slate-200 group-hover:text-neutral transition-colors">
                    Abstract Submission
                </h3>
                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-warning">
                    Submit
                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </span>
                <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-neutral group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="javascript:void(0)" class="group relative overflow-hidden rounded-2xl bg-primary/30 p-6 sm:p-7 border border-primary shadow-xs hover:shadow-lg hover:border-primary transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center mb-5 group-hover:bg-neutral group-hover:text-white transition-colors duration-300">
                    <i class="fa-regular w-5 h-5 font-bold fa-calendar-days"></i>
                </div>
                <h3 class="text-lg font-bold tracking-wider text-slate-200 group-hover:text-neutral transition-colors">
                    Free Paper Schedule
                </h3>
                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-warning">
                    Read more
                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </span>
                <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-neutral group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="javascript:void(0)" class="group relative overflow-hidden rounded-2xl bg-primary/30 p-6 sm:p-7 border border-primary shadow-xs hover:shadow-lg hover:border-primary transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center mb-5 group-hover:bg-neutral group-hover:text-white transition-colors duration-300">
                    <i class="fa-regular w-5 h-5 font-bold fa-file-lines"></i>
                </div>
                <h3 class="text-lg font-bold tracking-wider text-slate-200 group-hover:text-neutral transition-colors">
                    Free Paper Presentation Submission
                </h3>
                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-warning">
                    Submit
                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </span>
                <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-neutral group-hover:w-full transition-all duration-300"></span>
            </a>
        </div>
        <div class="group-rule">
            <span>Scientific Program & Registration</span>
        </div>

        <div class="flex flex-wrap justify-center gap-5 [&>a]:w-[calc((100%-1.25rem)/2)] lg:[&>a]:w-[calc((100%-3.75rem)/4)]">
            <!-- Card 1 -->
            <a href="{{route('at-glance')}}" wire:navigate class="group relative overflow-hidden rounded-2xl bg-primary/30 p-6 sm:p-7 border border-primary shadow-xs hover:shadow-lg hover:border-primary transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center mb-5 group-hover:bg-neutral group-hover:text-white transition-colors duration-300">
                    <i class="fa-solid w-5 h-5 font-bold fa-chalkboard-user"></i>
                </div>
                <h3 class="text-lg font-bold tracking-wider text-slate-200 group-hover:text-neutral transition-colors">
                    Program at Glance
                </h3>
                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-warning">
                    Learn more
                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </span>
                <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-neutral group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="{{route('topics')}}" wire:navigate class="group relative overflow-hidden rounded-2xl bg-primary/30 p-6 sm:p-7 border border-primary shadow-xs hover:shadow-lg hover:border-primary transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center mb-5 group-hover:bg-neutral group-hover:text-white transition-colors duration-300">
                    <i class="fa-regular w-5 h-5 font-bold fa-file-powerpoint"></i>
                </div>
                <h3 class="text-lg font-bold tracking-wider text-slate-200 group-hover:text-neutral transition-colors">
                    Topics
                </h3>
                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-warning">
                    Learn more
                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </span>
                <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-neutral group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="{{route('reg&acc')}}" wire:navigate class="group relative overflow-hidden rounded-2xl bg-primary/30 p-6 sm:p-7 border border-primary shadow-xs hover:shadow-lg hover:border-primary transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center mb-5 group-hover:bg-neutral group-hover:text-white transition-colors duration-300">
                    <i class="fa w-5 h-5 font-bold fa-user-pen"></i>
                </div>
                <h3 class="text-lg font-bold tracking-wider text-slate-200 group-hover:text-neutral transition-colors">
                    Registration
                </h3>
                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-warning">
                    Register
                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </span>
                <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-neutral group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="{{route('reg&acc')}}#accommodation" wire:navigate class="group relative overflow-hidden rounded-2xl bg-primary/30 p-6 sm:p-7 border border-primary shadow-xs hover:shadow-lg hover:border-primary transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center mb-5 group-hover:bg-neutral group-hover:text-white transition-colors duration-300">
                    <i class="fa w-5 h-5 font-bold fa-hotel"></i>
                </div>
                <h3 class="text-lg font-bold tracking-wider text-slate-200 group-hover:text-neutral transition-colors">
                    Accommodation
                </h3>
                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-warning">
                    Book Now
                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </span>
                <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-neutral group-hover:w-full transition-all duration-300"></span>
            </a>
        </div>
        <div class="group-rule">
            <span>Partnership & Visiting</span>
        </div>

        <div class="flex flex-wrap justify-center gap-5 [&>a]:w-[calc((100%-1.25rem)/2)] lg:[&>a]:w-[calc((100%-3.75rem)/4)]">
            <!-- Card 1 -->
            <a href="javascript:void(0)" class="group relative overflow-hidden rounded-2xl bg-primary/30 p-6 sm:p-7 border border-primary shadow-xs hover:shadow-lg hover:border-primary transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center mb-5 group-hover:bg-neutral group-hover:text-white transition-colors duration-300">
                    <i class="fa-regular w-5 h-5 font-bold fa-handshake"></i>
                </div>
                <h3 class="text-lg font-bold tracking-wider text-slate-200 group-hover:text-neutral transition-colors">
                    Become a Sponsor
                </h3>
                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-warning">
                    Learn more
                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </span>
                <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-neutral group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="{{route('venue')}}" wire:navigate class="group relative overflow-hidden rounded-2xl bg-primary/30 p-6 sm:p-7 border border-primary shadow-xs hover:shadow-lg hover:border-primary transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center mb-5 group-hover:bg-neutral group-hover:text-white transition-colors duration-300">
                    <i class="fa-regular w-5 h-5 font-bold fa-building"></i>
                </div>
                <h3 class="text-lg font-bold tracking-wider text-slate-200 group-hover:text-neutral transition-colors">
                    Venue
                </h3>
                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-warning">
                    Explore
                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </span>
                <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-neutral group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="{{route('visiting')}}" wire:navigate class="group relative overflow-hidden rounded-2xl bg-primary/30 p-6 sm:p-7 border border-primary shadow-xs hover:shadow-lg hover:border-primary transition-all duration-300 hover:-translate-y-1">
                <div class="w-11 h-11 rounded-xl bg-primary flex items-center justify-center mb-5 group-hover:bg-neutral group-hover:text-white transition-colors duration-300">
                    <i class="fa w-5 h-5 font-bold fa-compass"></i>
                </div>
                <h3 class="text-lg font-bold tracking-wider text-slate-200 group-hover:text-neutral transition-colors">
                    About Malang
                </h3>
                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-warning">
                    Explore
                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </span>
                <span class="absolute bottom-0 left-0 h-0.5 w-0 bg-neutral group-hover:w-full transition-all duration-300"></span>
            </a>
        </div>
</section>