<div wire:init="loadFaculties">
    <livewire:breadcrumbs title="Faculties" category="Congress Information" />
    <section class="py-16 sm:py-24 bg-base-100 md:-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="w-full mb-6 inline-flex items-center gap-2 ">
                <label class="input input-primary rounded-xl input-lg w-full">
                    <i class="fa-solid fa-search h-[1em] opacity-50"></i>
                    <input wire:model.live.debounce.300ms="searchTerm" type="text" class="w-full"
                        placeholder="Search faculty name.." />
                    <span wire:loading wire:target="searchTerm"
                        class="loading loading-spinner loading-sm text-primary"></span>
                    @if ($searchTerm !== '')
                    <button type="button" wire:click="resetSearch" aria-label="Clear search"
                        class="btn btn-ghost btn-circle btn-sm">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    @endif
                </label>
                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-secondary btn-lg rounded-xl indicator">
                        @if ($activeFilters > 0)
                        <span class="indicator-item badge badge-secondary badge-sm">{{ $activeFilters }}</span>
                        @endif
                        <i class="fa-solid fa-filter"></i>
                    </div>
                    <div tabindex="0"
                        class="dropdown-content z-10 mt-2 w-72 p-4 shadow-xl bg-base-100 rounded-2xl border border-neutral/30 space-y-3">
                        <label class="block">
                            <span class="text-xs font-bold uppercase ">Country</span>
                            <select wire:model.live="country" class="select select-neutral w-full mt-1">
                                <option value="">All countries</option>
                                @foreach ($countries as $item)
                                <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block">
                            <span class="text-xs font-bold uppercase ">Category</span>
                            <select wire:model.live="category" class="select select-neutral w-full mt-1">
                                <option value="">All categories</option>
                                @foreach ($categories as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </label>
                        @if ($activeFilters > 0)
                        <button type="button" wire:click="resetFilters" class="btn btn-ghost btn-sm w-full">Clear
                            filters</button>
                        @endif
                    </div>
                </div>
            </div>
            @if (!$ready)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @for ($i = 0; $i < 8; $i++) <div
                    class="card bg-base-100 rounded-3xl border border-primary/30 py-6 px-4 items-center gap-3">
                    <div class="skeleton w-48 h-48 rounded-full"></div>
                    <div class="skeleton h-5 w-3/4 mt-2"></div>
                    <div class="skeleton h-3 w-1/2"></div>
                    <div class="skeleton h-3 w-full mt-4"></div>
                    <div class="skeleton h-3 w-5/6"></div>
            </div>
            @endfor
        </div>
        @else
        @if ($faculties->isEmpty())
        <div class="text-center py-16 text-neutral">
            <p class="font-semibold">No faculties found.</p>
            @if ($searchTerm !== '' || $activeFilters > 0)
            <button type="button" wire:click="resetSearch(true)" class="btn btn-secondary btn-sm mt-4">Reset
                search</button>
            @endif
        </div>
        @endif
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 transition-opacity duration-200"
            wire:loading.class="opacity-50" wire:target="searchTerm,resetSearch,country,category,resetFilters">
            @foreach ($faculties as $faculty)
            <div wire:key="faculty-{{ $faculty->id }}" style="animation-delay: {{ ($loop->index % 8) * 80 }}ms"
                onclick="document.getElementById('faculty-modal-{{ $faculty->id }}').showModal()"
                class="opacity-0 animate-fade-up card bg-base-100 rounded-3xl shadow-xl hover:shadow-primary/15 transition-shadow duration-300 border border-primary/50 hover:border-primary py-6 px-1 text-center group hover:cursor-pointer">
                <div class="relative w-48 h-48 mx-auto mb-4">
                    <div
                        class="w-full h-full rounded-full p-1 bg-linear-to-br from-primary via-secondary to-primary shadow-lg">
                        <img src="{{ asset('storage/' . $faculty->image) }}"
                            onerror="this.src='https://placehold.co/400x400/5b0708/f5921d?text={{ $faculty->name }}'"
                            alt="{{ $faculty->name }}"
                            class="w-full h-full rounded-full object-cover object-top border-2 border-warning group-hover:scale-105 transition-transform duration-500" />
                    </div>
                    <span
                        class="badge rounded-4xl bg-base-100 text-warning border border-secondary text-[10px] font-semibold absolute -bottom-2 left-1/2 -translate-x-1/2">{{$faculty->country}}</span>
                </div>
                <h3 class="font-bold text-lg mt-2">{{ $faculty->name }}</h3>
                <p class="text-xs text-slate-300 mt-1">{{ $faculty->categoryFaculties->pluck('name')->join(', ') }}
                </p>
                <div class="mt-4 pt-3 border-t border-neutral/20">
                    @if (!empty($faculty->description))
                    <p class="text-[10px] uppercase tracking-widest text-primary font-bold">Biography</p>
                    <p class="text-xs mt-1">{{ $faculty->description }}</p>
                    @endif
                </div>
            </div>
            <dialog id="faculty-modal-{{ $faculty->id }}" class="modal">
                <div class="modal-box w-10/12 max-w-6xl bg-base-200">
                    <div class="inline-flex flex-row gap-4 items-center">
                        <div class="w-20 h-20 mx-auto">
                            <div
                                class="w-full h-full rounded-full p-1 bg-linear-to-br from-primary via-secondary to-primary shadow-lg">
                                <img src="{{ asset('storage/' . $faculty->image) }}"
                                    onerror="this.src='https://placehold.co/400x400/5b0708/f5921d?text={{ $faculty->name }}'"
                                    alt="{{ $faculty->name }}"
                                    class="w-full h-full rounded-full object-cover object-top border-2 border-warning group-hover:scale-105 transition-transform duration-500" />
                            </div>
                        </div>
                        <div class="text-neutral">
                            <p class="mb-0">
                                <span class="text-lg font-semibold text-neutral">{{ $faculty->name }}</span>
                                <br>
                                {{ $faculty->country }}
                            </p>
                            @if ($faculty->description)
                            <p class="text-sm">
                                {{ $faculty->description }}
                            </p>
                            @endif
                        </div>
                    </div>
                    @if ($faculty->scheduleSessions->isNotEmpty())
                    <div class="border-t border-primary text-slate-300 pt-5">
                        <p class="text-lg font-medium">Session as Moderator</p>
                        @foreach ($faculty->scheduleSessions as $session)
                        <div class="flex flex-wrap gap-5">
                            <p>{{ \Carbon\Carbon::parse($session->date)->format('d F Y') }}</p>
                            <p>{{ $session->time }}</p>
                            <p>{{ $session->room?->name }}</p>
                        </div>
                        <p class="mb-5 border-b border-dashed border-primary pb-3">
                            {{ $session->title }}
                        </p>
                        @endforeach
                    </div>
                    @endif
                    @if ($faculty->schedules->isNotEmpty())
                    <div class="border-t border-primary text-slate-300 pt-5">
                        <p class="text-lg font-medium">Topic as Speaker</p>
                        @foreach ($faculty->schedules as $schedule)
                        <div class="flex flex-wrap gap-5">
                            <p>{{ $schedule->scheduleSession?->date ?
                                \Carbon\Carbon::parse($schedule->scheduleSession->date)->format('d F Y') : '' }}</p>
                            <p>{{ $schedule->time }}</p>
                            <p>{{ $schedule->scheduleSession?->room?->name }}</p>
                        </div>
                        <p class="mb-1">{{ $schedule->scheduleSession?->title }}</p>
                        <p class="mb-5 border-b border-dashed border-primary pb-3">
                            {{ $schedule->topic_title }}
                        </p>
                        @endforeach
                    </div>
                    @endif
                    @if ($faculty->scheduleSessions->isEmpty() && $faculty->schedules->isEmpty())
                    <p class="mb-5 text-center text-xs">*Session not available</p>
                    @endif
                    <div class="modal-action">
                        <form method="dialog">
                            <button class="btn btn-error">Close</button>
                        </form>
                    </div>
                </div>
            </dialog>
            @endforeach
        </div>
        @if ($hasMore)
        <div wire:key="load-more-{{ $perPage }}" wire:intersect="loadMore" class="flex justify-center py-8">
            <span class="loading loading-spinner loading-md text-accent"></span>
        </div>
        @endif
        @endif
</div>
</section>
</div>