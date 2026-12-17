<div>
    <livewire:breadcrumbs title="Become a Sponsor" category="Sponsors" />

    <section class="py-16 sm:py-24 bg-base-100 md:-mt-20 px-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="w-full mb-6 gap-2 ">
                @if ($becomeSponsors->isEmpty())
                <p class="rounded-3xl border border-primary/15 bg-base-200 px-6 py-12 text-center text-neutral/80">
                    Sponsor information is not available yet.
                </p>
                @endif
                @foreach ($becomeSponsors as $item)
                <div
                    class="card bg-base-100 border border-primary/50 shadow-xs rounded-xl mb-5 opacity-0 animate-fade-up animation-delay-300">
                    <div class="card-body p-5 space-y-3">
                        <h4 class="card-title text-lg font-bold text-neutral border-l-4 border-neutral pl-3">{{
                            $item->title }}</h4>
                        {!! str($item->description)->markdown()->sanitizeHtml() !!}
                    </div>
                </div>
                @endforeach
                <div class="mt-12 border-t border-primary/50 flex flex-wrap justify-around items-center py-4 gap-3">
                    <h1 class="text-lg font-bold tracking-widest text-neutral uppercase">See our sponsors <i
                            class="fas fa-arrow-right"></i></h1>
                    <a href="{{ route('sponsors') }}" wire:navigate
                        class="btn btn-outline btn-primary py-2 px-6 tracking-wider">View Sponsors</a>
                </div>
            </div>
        </div>
    </section>
</div>