<div>
    <livewire:breadcrumbs title="About Malang" category="Visiting" />

    <div class="visiting-page">
        <div class="sticky top-28 z-40 border-b border-secondary bg-base-100 shadow-sm backdrop-blur-md">
            <nav aria-label="Visiting categories" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
                <div class="flex items-center justify-start md:justify-center gap-2 sm:gap-3 overflow-x-auto no-scrollbar">
                    @foreach ($visitings as $category)
                        <a href="#visiting-category-{{ $category->id }}" class="btn btn-sm shrink-0 gap-1.5 rounded-full border-none bg-{{ $category->color }}/50 px-4 font-bold text-{{ $category->color }} hover:bg-{{ $category->color }} hover:text-white">
                            <i class="{{ $category->icon }}"></i>
                            <span>{{ $category->title }}</span>
                        </a>
                    @endforeach
                </div>
            </nav>
        </div>

        @foreach ($visitings as $visit)
        <section id="visiting-category-{{ $visit->id }}" class="scroll-mt-44 bg-base-100 py-16 sm:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-8 opacity-0 animate-fade-up">
                    <div class="group-rule w-full">
                        <span>{{ $visit->title }}</span>
                    </div>
                    @if (filled($visit->description))
                    <p class="text-slate-300 mt-2 max-w-2xl text-sm sm:text-base">
                        {{ $visit->description }}
                    </p>
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                    @forelse ($visit->visitings as $item)
                    <article
                        style="animation-delay: {{ min($loop->index * 80, 400) }}ms"
                        class="card group overflow-hidden rounded-3xl border border-primary/50 bg-base-100 shadow-lg transition-all duration-300 hover:shadow-2xl opacity-0 animate-fade-up">
                        <figure class="relative h-64 overflow-hidden bg-asps-mint sm:h-80">
                            <img
                                src="{{ 'storage/' . $item->picture }}"
                                onerror="this.src='https://placehold.co/900x520/5B2361/FFFFFF?text={{ $item->title }}'"
                                alt="{{ $item->title }}"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                            <div class="absolute inset-0 bg-linear-to-t from-secondary/70 via-secondary/15 to-transparent"></div>
                            <div class="absolute bottom-3 left-4 text-xs text-white/90">
                                <span class="font-medium"><i class="fa-solid fa-camera mr-1.5 text-warning"></i>{{ $item->title }}</span>
                            </div>
                        </figure>
                        <div class="card-body p-6 sm:p-8">
                            <h3 class="mt-1 font-display text-2xl font-extrabold">{{ $item->title }}</h3>
                            <div class="mt-2 text-sm leading-relaxed text-slate-300 sm:text-base">
                                {!! str($item->description)->markdown()->sanitizeHtml() !!}
                            </div>
                            @if ($item->tags)
                            <div class="mt-2 flex flex-wrap gap-2 border-t border-secondary pt-4">
                                @foreach ($item->tags as $tag)
                                    <span class="badge border-none bg-secondary text-xs font-bold">{{ $tag }}</span>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </article>
                    @empty
                    <p class="text-slate-300 text-sm sm:col-span-2 sm:text-base">
                        no visiting items available.
                    </p>
                    @endforelse
                </div>
            </div>
        </section>
        @endforeach
    </div>
</div>