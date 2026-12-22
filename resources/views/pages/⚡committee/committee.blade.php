<div wire:init="loadCommittees">
    <livewire:breadcrumbs title="Organizing Committee" category="Congress Information" />

    <section class="py-16 sm:py-24 bg-base-100 md:-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (!$ready)
            <div class="flex flex-wrap justify-center gap-6">
                @for ($i = 0; $i < 8; $i++)
                    <div class="card bg-base-200 rounded-3xl border border-primary/30 py-6 px-4 items-center gap-3 w-full sm:w-64 lg:w-72">
                    <div class="skeleton w-48 h-48 rounded-2xl"></div>
                    <div class="skeleton h-5 w-3/4 mt-2"></div>
                    <div class="skeleton h-3 w-1/2"></div>
            </div>
            @endfor
        </div>
        @elseif ($categories->isEmpty())
        <div class="text-center py-16 text-neutral">
            <p class="font-semibold">No committee members found.</p>
        </div>
        @else
        @foreach ($categories as $category)
        <div class="mb-12 last:mb-0" wire:key="category-{{ $category->id }}">
            <h2 class="font-bold text-2xl text-neutral uppercase text-center mb-6">{{ $category->name }}</h2>
            <div class="flex flex-wrap justify-center gap-6">
                @foreach ($category->committees as $committee)
                <div wire:key="committee-{{ $committee->id }}" style="animation-delay: {{ ($loop->index % 8) * 80 }}ms"
                    class="opacity-0 animate-fade-up card bg-base-200 rounded-3xl shadow-xl hover:shadow-primary/15 transition-shadow duration-300 border border-primary/50 hover:border-t-2 hover:border-t-primary py-6 px-1 text-center group w-full sm:w-64 lg:w-72">
                    @if (!in_array($category->name, ['Patron', 'Board of Advisors'], true))
                    <div class="relative w-48 h-48 mx-auto mb-4">
                        <div
                            class="w-full h-full rounded-2xl p-1 bg-linear-to-br from-secondary via-primary to-secondary shadow-lg">
                            <img src="{{ asset('storage/' . $committee->image) }}"
                                onerror="this.src='https://placehold.co/400x400/5b0708/f5921d?text={{ urlencode($committee->name) }}'"
                                alt="{{ $committee->name }}" loading="lazy"
                                class="w-full h-full rounded-2xl object-cover object-top border-2 border-neutral group-hover:scale-105 transition-transform duration-500" />
                        </div>
                    </div>
                    @endif
                    <h3 class="font-bold text-lg text-neutral mt-2">{{ $committee->name }}</h3>
                    <p class="text-xs text-slate-400 mt-1">{{ $committee->title }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
        @endif
</div>
</section>
</div>