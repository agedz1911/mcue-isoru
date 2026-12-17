<style>
    [x-cloak] {
        display: none !important;
    }
</style>
<div x-data="{
    searchTerm: '',
    matchesSearch(text) {
        return text.includes(this.searchTerm.trim().toLowerCase());
    }
}">

    <livewire:breadcrumbs title="Program at Glance" category="Scientific Program" />

    <section class="py-16 sm:py-24 bg-base-100 md:-mt-20">
        <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
            <div class="w-full mb-6 inline-flex flex-col md:flex-row items-start gap-2">
                <label class="input input-primary rounded-xl input-lg w-full">
                    <i class="fa-solid fa-search h-[1em] opacity-50"></i>
                    <input x-model.debounce.200ms="searchTerm" type="text" class="w-full"
                        placeholder="Search session, topic, Room, Speaker..." />
                    <button type="button" x-show="searchTerm !== ''" x-cloak x-on:click="searchTerm = ''"
                        aria-label="Clear search" class="btn btn-ghost btn-circle btn-sm">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </label>
                @if ($downloads->isNotEmpty())
                <div class="flex flex-col gap-2">
                    <div class="flex flex-wrap items-center">
                        <a href="{{ asset($downloads->first()->schedule ?? $downloads->first()->atglance) }}"
                            target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
                            <i class="fa fa-download" aria-hidden="true"></i>
                            Download PDF Schedule
                        </a>
                        <span class="text-xs italic text-neutral">
                            Updated {{ \Carbon\Carbon::parse($downloads->first()->updated_at)->format('jS F, Y') }}
                        </span>
                    </div>
                    <span class="text-xs italic text-neutral">
                        The PDF schedule always reflects the most up-to-date information.
                    </span>
                </div>
                @endif
            </div>

            <div x-data="{ openTab: 1 }" class="space-y-4 ">
                <nav class="flex gap-2 overflow-x-auto pb-1" aria-label="Programme dates">
                    @foreach ($days as $index => $day)
                    <button type="button" x-on:click="openTab = {{ $index + 1 }}"
                        x-bind:class="openTab === {{ $index + 1 }} ? 'bg-primary shadow' : 'bg-base-200 hover:bg-secondary hover:cursor-pointer'"
                        class="shrink-0 rounded-xl px-4 py-2 text-left transition">
                        {{-- <span class="block text-xs opacity-80">Programme</span> --}}
                        <span class="font-semibold">{{ $day['label'] }}</span>
                    </button>
                    @endforeach
                </nav>

                @foreach ($days as $index => $day)
                <section x-show="openTab === {{ $index + 1 }}" x-cloak
                    class="overflow-hidden rounded-xl bg-base-200 border border-primary shadow-sm"
                    aria-label="{{ $day['label'] }} schedule">
                    @if ($day['sessions']->isEmpty())
                    <p class="p-6 text-center text-sm text-neutral">
                        No sessions found for {{ $day['label'] }}.
                    </p>
                    @else
                    <div class="max-h-[75vh] overflow-auto">
                        <div class="grid min-w-max text-xs"
                            style="grid-template-columns: 96px repeat({{ $day['rooms']->count() }}, minmax(150px, 1fr));">
                            <div
                                class="sticky left-0 top-0 z-30 flex items-center bg-base-100 p-3 font-semibold text-neutral">
                                TIME
                            </div>
                            @foreach ($day['rooms'] as $roomName)
                            <div
                                class="sticky top-0 z-20 border-l border-primary/50 bg-base-100 p-3 text-center font-semibold text-neutral">
                                {{ $roomName }}
                            </div>
                            @endforeach

                            @foreach ($day['timeSlots'] as $slot)
                            <div
                                class="sticky left-0 z-10 flex items-center border-t border-primary/50 bg-base-100 p-3 font-semibold text-neutral">
                                {{ $slot['time'] ?: 'Time to be announced' }}
                            </div>

                            @foreach ($slot['rooms'] as $room)
                            <div class="min-h-21 border-l border-t border-primary/50 p-1">
                                @foreach ($room['sessions'] as $session)
                                <button type="button"
                                    data-search-text="{{ \Illuminate\Support\Str::lower(implode(' ', array_filter([
                                        $session->title,
                                        $session->room?->name,
                                        $session->categorySession?->name,
                                        $session->moderator,
                                        $session->panelist,
                                        $session->schedules->pluck('topic_title')->implode(' '),
                                        $session->schedules->pluck('speaker')->implode(' '),
                                    ]))) }}"
                                    x-bind:class="searchTerm.trim()
                                        ? (matchesSearch($el.dataset.searchText) ? 'ring-2 ring-neutral-400 shadow-lg' : 'opacity-25')
                                        : ''"
                                    onclick="document.getElementById('session-{{ $session->id }}').showModal()"
                                    class="mb-1 block min-h-19 w-full rounded-lg border border-neutral/30 bg-neutral/10 p-2 text-left transition hover:ring-2 hover:ring-warning">
                                    <span
                                        class="mb-1 inline-block rounded-full bg-secondary px-2 py-0.5 text-[10px] font-semibold uppercase">
                                        {{ $session->categorySession?->name ?: 'Session' }}
                                    </span>
                                    <span class="block font-semibold leading-tight">
                                        {{ $session->title ?: 'Untitled session' }}
                                    </span>
                                    @if ($session->moderator)
                                    <span class="mt-1 block text-[11px]">
                                        {{ $session->moderator }}
                                    </span>
                                    @endif
                                </button>

                                <dialog id="session-{{ $session->id }}" class="modal">
                                    <div class="modal-box max-h-[85vh] w-11/12 max-w-5xl text-left bg-base-200">
                                        <div class="flex items-start justify-between gap-4">
                                            <div>
                                                <span class="badge badge-secondary badge-sm">
                                                    {{ $session->categorySession?->name ?: 'Session' }}
                                                </span>
                                                <h2 class="mt-2 text-xl font-bold text-neutral">
                                                    {{ $session->title ?: 'Untitled session' }}
                                                </h2>
                                            </div>
                                            <form method="dialog">
                                                <button class="btn btn-ghost btn-sm"
                                                    aria-label="Close dialog">✕</button>
                                            </form>
                                        </div>

                                        <dl class="mt-5 grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 text-sm">
                                            <dt class="text-neutral">Date</dt>
                                            <dd>{{ \Carbon\Carbon::parse($session->date)->format('d F Y') }}</dd>
                                            <dt class="text-neutral">Time</dt>
                                            <dd>{{ $session->time ?: 'To be announced' }}</dd>
                                            <dt class="text-neutral">Room</dt>
                                            <dd>{{ $session->room?->name ?: 'To be announced' }}</dd>
                                            <dt class="text-neutral">Moderator</dt>
                                            <dd>{{ $session->moderator ?: 'To be announced' }}</dd>
                                            @if ($session->panelist)
                                            <dt class="text-neutral">Panelist</dt>
                                            <dd>{{ $session->panelist }}</dd>
                                            @endif
                                        </dl>

                                        <div class="mt-6 overflow-x-auto">
                                            <table class="table table-zebra">
                                                <thead>
                                                    <tr>
                                                        <th>Time</th>
                                                        <th>Topic</th>
                                                        <th>Speaker</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($session->schedules as $schedule)
                                                    <tr>
                                                        <th>{{ $schedule->time }}</th>
                                                        <td>{{ $schedule->topic_title }}</td>
                                                        <td>{{ $schedule->speaker }}</td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="3" class="text-center text-primary">
                                                            No session details available.
                                                        </td>
                                                    </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="mt-4 justify-end flex">
                                            <a href="{{ route('schedule', $session) }}" class="btn btn-primary btn-sm">
                                                View Details <i class="fas fa-arrow-right ml-2"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <form method="dialog" class="modal-backdrop">
                                        <button aria-label="Close dialog">close</button>
                                    </form>
                                </dialog>
                                @endforeach
                            </div>
                            @endforeach
                            @endforeach
                        </div>
                    </div>
                    @endif
                </section>
                @endforeach
            </div>
            <p class="px-1 text-sm italic text-error">
                Note: The scientific schedule is provisional and may be adjusted as required.
            </p>
        </div>
    </section>
</div>