<div>
    <livewire:breadcrumbs title="Our Sponsors" category="Sponsors" />

    <section class="bg-base-100 px-3 py-16 sm:py-24 md:-mt-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="space-y-8">
                @forelse ($categories as $category)
                @php
                [$cardSize, $logoSize] = match (true) {
                $loop->index === 0 => ['w-full sm:w-96', 'h-36 sm:h-40'],
                $loop->index === 1 => ['w-full sm:w-72', 'h-28 sm:h-32'],
                $loop->index === 2 => ['w-full sm:w-60', 'h-24 sm:h-28'],
                default => ['w-full sm:w-48', 'h-20 sm:h-24'],
                };
                @endphp
                <section
                    class="rounded-3xl border border-primary/15 bg-base-100 px-5 py-8 shadow-lg shadow-primary/5 sm:px-8 sm:py-10">
                    <div class="flex items-center gap-4">
                        <span class="h-px flex-1 bg-primary/20"></span>
                        <h2 class="text-center text-sm font-bold uppercase tracking-[0.2em] text-neutral sm:text-base">
                            {{ $category->name }}
                        </h2>
                        <span class="h-px flex-1 bg-primary/20"></span>
                    </div>

                    <div class="mt-8 flex flex-wrap items-stretch justify-center gap-4 sm:gap-6">
                        @foreach ($category->sponsors as $sponsor)
                        @php
                        $website = $sponsor->website;
                        $hasWebsite = $website && filter_var($website, FILTER_VALIDATE_URL)
                        && in_array(strtolower(parse_url($website, PHP_URL_SCHEME)), ['http', 'https'], true);
                        @endphp
                        <div class="{{ $cardSize }} max-w-full opacity-0 animate-fade-up motion-reduce:animate-none! motion-reduce:opacity-100"
                            style="animation-delay: {{ min($loop->index * 80, 400) }}ms">
                            <div
                                class="group flex h-full flex-col items-center rounded-2xl border border-primary/50 bg-base-200/70 p-5 text-center transition duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg hover:shadow-primary/10 motion-reduce:transform-none motion-reduce:transition-none">
                                @if ($hasWebsite)
                                <a href="{{ $website }}" target="_blank" rel="noopener noreferrer"
                                    aria-label="{{ $sponsor->company ?: 'Sponsor' }} (opens in a new tab)"
                                    class="flex {{ $logoSize }} w-full items-center justify-center">
                                    @else
                                    <div class="flex {{ $logoSize }} w-full items-center justify-center">
                                        @endif
                                        @if ($sponsor->logo)
                                        <img src="{{ asset('storage/' . $sponsor->logo) }}"
                                            alt="{{ $sponsor->company ?: 'Sponsor' }}"
                                            class="max-h-full max-w-full object-contain" loading="lazy" />
                                        @else
                                        <span class="text-lg font-bold text-neutral">{{ $sponsor->company ?: 'Sponsor'
                                            }}</span>
                                        @endif
                                        @if ($hasWebsite)
                                </a>
                                @else
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
            </div>

    </section>
    @empty
    <p class="rounded-3xl border border-primary/15 bg-base-300 px-6 py-12 text-center text-neutral/70">
        Sponsor information is not available yet.
    </p>
    @endforelse
    
        <div class="mt-12 border-t border-primary/50 flex flex-wrap justify-around items-center py-10 gap-3">
            <h1 class="text-lg font-bold tracking-widest text-neutral uppercase">Interested in partnership ?</h1>
            <a href="{{ route('become-sponsors') }}" wire:navigate
            class="btn btn-outline btn-primary py-2 px-6 tracking-wider">Become a
            Sponsor</a>
        </div>
    
</div>