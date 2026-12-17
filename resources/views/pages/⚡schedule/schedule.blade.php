<div>
    <livewire:breadcrumbs title="Program Details" category="Scientific Program" />

    <section class="py-16 sm:py-24 bg-base-100 md:-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('at-glance') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-neutral hover:text-primary transition-colors mb-6">
                <i class="fa fa-arrow-left" aria-hidden="true"></i>
                Back to Program at Glance
            </a>

            <div class="group/card relative card bg-base-200 border border-primary/30 shadow-sm rounded-2xl mb-5 overflow-hidden hover:border-primary hover:shadow-md hover:shadow-primary motion-safe:hover:-translate-y-0.5 motion-safe:transition-all motion-safe:duration-200">
                <div class="h-1.5 bg-linear-to-r from-secondary via-primary to-warning"></div>
                <div class="card-body p-6 sm:p-8">
                    <span class="badge badge-warning badge-outline uppercase font-semibold">{{ $session->categorySession?->name ?: 'Session' }}</span>
                    <h1 class="text-2xl sm:text-3xl font-bold text-neutral mt-3">{{ $session->title }}</h1>
                    <div class="flex flex-wrap gap-3 mt-5 text-sm text-neutral">
                        <div class="inline-flex items-center gap-2 rounded-xl bg-base-200 px-4 py-2">
                            <i class="fa fa-calendar text-primary" aria-hidden="true"></i>
                            <span>{{ \Carbon\Carbon::parse($session->date)->format('d F Y') }}</span>
                        </div>
                        <div class="inline-flex items-center gap-2 rounded-xl bg-base-200 px-4 py-2">
                            <i class="fa fa-clock text-primary" aria-hidden="true"></i>
                            <span>{{ $session->time ?: 'To be announced' }}</span>
                        </div>
                        <div class="inline-flex items-center gap-2 rounded-xl bg-base-200 px-4 py-2">
                            <i class="fa fa-map-marker text-primary" aria-hidden="true"></i>
                            <span>{{ $session->room?->name ?: 'To be announced' }}</span>
                        </div>
                    </div>
                </div>
                <span class="pointer-events-none absolute bottom-0 left-4 right-4 h-0.5 scale-x-0 group-hover/card:scale-x-100 origin-left bg-linear-to-r from-primary to-red-600 motion-safe:transition-transform motion-safe:duration-300 rounded-full" aria-hidden="true"></span>
            </div>

            @foreach (['Moderator / Course Director' => $session->faculties, 'Faculty' => $panelists] as $heading => $faculties)
            <section class="group/card relative card bg-base-200 border border-primary/30 shadow-sm rounded-2xl mb-5 hover:border-primary hover:shadow-md hover:shadow-primary motion-safe:hover:-translate-y-0.5 motion-safe:transition-all motion-safe:duration-200">
                <div class="card-body p-6 sm:p-8">
                    <h2 class="text-lg sm:text-xl font-bold text-neutral border-l-4 border-primary pl-3">{{ $heading }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
                        @forelse ($faculties as $faculty)
                        <article class="group/faculty relative rounded-2xl border border-primary/50 bg-base-100 p-5 text-center hover:border-primary hover:shadow-md hover:shadow-primary motion-safe:hover:-translate-y-0.5 motion-safe:transition-all motion-safe:duration-200">
                            <div class="w-28 h-28 mx-auto rounded-full p-1 bg-linear-to-br from-secondary via-primary to-secondary">
                                @if ($faculty->image)
                                <img src="{{ asset('storage/' . $faculty->image) }}" alt="{{ $faculty->name }}"
                                    class="w-full h-full rounded-full object-cover object-top border-2 border-base-100" />
                                @else
                                <div class="w-full h-full rounded-full bg-base-200 flex items-center justify-center">
                                    <i class="fa fa-user text-4xl text-neutral/50" aria-hidden="true"></i>
                                </div>
                                @endif
                            </div>
                            <h3 class="font-bold text-base text-neutral mt-4">{{ $faculty->name }}</h3>
                            @if ($faculty->country)
                            <p class="text-xs font-semibold text-primary mt-1">{{ $faculty->country }}</p>
                            @endif
                            @if ($faculty->description)
                            <div class="mt-4 pt-3 border-t border-neutral/10 text-sm text-neutral/80">
                                <p class="text-xs uppercase tracking-widest text-primary font-bold mb-2">Biography</p>
                                @if (\Illuminate\Support\Str::length($faculty->description) > 120)
                                <details>
                                    <summary class="cursor-pointer font-semibold text-primary">Read biography</summary>
                                    <p class="mt-2 whitespace-pre-line">{{ $faculty->description }}</p>
                                </details>
                                @else
                                <p class="whitespace-pre-line">{{ $faculty->description }}</p>
                                @endif
                            </div>
                            @endif
                            <span class="pointer-events-none absolute bottom-0 left-4 right-4 h-0.5 scale-x-0 group-hover/faculty:scale-x-100 origin-left bg-linear-to-r from-primary to-red-600 motion-safe:transition-transform motion-safe:duration-300 rounded-full" aria-hidden="true"></span>
                        </article>
                        @empty
                        <p class="text-sm text-neutral">No faculty available.</p>
                        @endforelse
                    </div>
                </div>
                <span class="pointer-events-none absolute bottom-0 left-4 right-4 h-0.5 scale-x-0 group-hover/card:scale-x-100 origin-left bg-linear-to-r from-primary to-red-600 motion-safe:transition-transform motion-safe:duration-300 rounded-full" aria-hidden="true"></span>
            </section>
            @endforeach

            <section class="group/card relative card bg-base-200 border border-primary/30 shadow-sm rounded-2xl hover:border-primary hover:shadow-md hover:shadow-primary motion-safe:hover:-translate-y-0.5 motion-safe:transition-all motion-safe:duration-200">
                <div class="card-body p-6 sm:p-8">
                    <h2 class="text-lg sm:text-xl font-bold text-neutral border-l-4 border-primary pl-3">Programme</h2>
                    @if ($session->schedules->isNotEmpty())
                    <ol class="mt-6">
                        @foreach ($session->schedules as $schedule)
                        <li class="relative border-l-2 border-primary/50 pl-6 pb-6 last:pb-0">
                            <span class="absolute -left-2 top-1.5 h-3.5 w-3.5 rounded-full bg-primary border-2 border-base-100" aria-hidden="true"></span>
                            <div class="sm:grid sm:grid-cols-[10rem_1fr] sm:gap-6">
                                <p class="text-sm font-bold text-primary mb-2 sm:mb-0">{{ $schedule->time ?: 'To be announced' }}</p>
                                <div>
                                    <h3 class="font-bold text-neutral">{{ $schedule->topic_title }}</h3>
                                    <p class="text-sm text-neutral/70 mt-1">
                                        <i class="fa fa-user mr-1" aria-hidden="true"></i>
                                        {{ $schedule->speaker }}
                                    </p>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ol>
                    @else
                    <p class="text-sm text-neutral mt-5">No session details available.</p>
                    @endif
                </div>
                <span class="pointer-events-none absolute bottom-0 left-4 right-4 h-0.5 scale-x-0 group-hover/card:scale-x-100 origin-left bg-linear-to-r from-primary to-red-600 motion-safe:transition-transform motion-safe:duration-300 rounded-full" aria-hidden="true"></span>
            </section>
        </div>
    </section>
</div>
