<div>
    <livewire:breadcrumbs title="Topics" category="Scientific Program" />

    <section class="py-16 sm:py-24 bg-base-100 md:-mt-20">
        <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
            @foreach ($uniqueCategories as $category)
            <div class="group-rule">
                <span>{{ $category }}</span>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3">
                @foreach ($topics->where('category', $category) as $topic)
                <div
                    class="group relative flex items-center gap-4 rounded-xl bg-base-200 px-4 py-3.5 sm:px-5 sm:py-4 border border-l-4 border-primary shadow-2xs hover:border-primary hover:shadow-md hover:shadow-primary hover:-translate-y-0.5 transition-all duration-200">
                    <span
                        class="shrink-0 inline-flex items-center justify-center w-9 h-8 rounded-lg bg-red-50 text-red-700 font-bold text-xs sm:text-sm tracking-wide group-hover:bg-red-600 group-hover:text-white transition-colors duration-200 tabular-nums">
                        {{ $loop->iteration }}
                    </span>
                    <span
                        class="text-sm sm:text-[15px] font-bold text-slate-300 group-hover:text-red-700 transition-colors leading-snug">
                        {{ $topic->name }}
                    </span>
                    <span
                        class="pointer-events-none absolute bottom-0 left-4 right-4 h-0.5 scale-x-0 group-hover:scale-x-100 origin-left bg-linear-to-r from-primary to-red-600 transition-transform duration-300 rounded-full"></span>
                </div>
                @endforeach
            </div>
            @endforeach
        </div>
    </section>
    <section class="py-16 sm:py-24 max-w-4xl mx-auto bg-base-100 border-t border-primary">
        <div class="px-2 sm:px-6 lg:px-8 ">
            <div class="flex flex-wrap gap-4 justify-center sm:justify-between items-center">
                <h1 class="text-xl font-bold">
                    See Details Programme
                </h1>
                <a href="{{ route('at-glance') }}" wire:navigate class="btn btn-sm btn-primary btn-outline px-5">
                    Program at Glance <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>
</div>