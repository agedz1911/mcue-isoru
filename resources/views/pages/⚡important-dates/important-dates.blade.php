<div>
    <livewire:breadcrumbs title="Important Dates" category="Congress Information" />

    <section class="py-16 sm:py-24 bg-base-100 md:-mt-20 px-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <ul class="timeline timeline-snap-icon max-md:timeline-compact timeline-vertical">
                @foreach($importantDates as $index => $date)
                <li class="opacity-0 animate-fade-up" style="animation-delay: {{ $index * 100 }}ms">
                    @if($index > 0)
                    <hr class="bg-warning" />
                    @endif
                    <div class="timeline-middle">
                        <i class="fa fa-calendar-check-o text-primary text-lg"></i>
                    </div>
                    @if($index % 2 === 0)
                    <div class="timeline-start mb-10 md:text-end text-neutral">
                        <time class="font-mono italic">{{ $date->title }}</time>
                        <div class="text-lg font-black">
                            @if ($date->end_date && !$date->date)
                            {{
                        \Carbon\Carbon::parse($date->end_date)->format('F jS, Y')
                        }}
                            @elseif ($date->end_date)
                            {{
                        \Carbon\Carbon::parse($date->date)->format('F, jS') . ' - ' .
                        \Carbon\Carbon::parse($date->end_date)->format('F jS, Y')
                        }}
                            @else
                            {{
                        \Carbon\Carbon::parse($date->date)->format('F, Y')
                        }}
                            @endif
                        </div>
                    </div>
                    @else
                    <div class="timeline-end md:mb-10 text-neutral">
                        <time class="font-mono italic">{{ $date->title }}</time>
                        <div class="text-lg font-black">
                            @if ($date->end_date !== null && !$date->date)
                            {{
                        \Carbon\Carbon::parse($date->end_date)->format('F jS, Y')
                        }}
                            @elseif ($date->end_date !== null)
                            {{
                        \Carbon\Carbon::parse($date->date)->format('F, jS') . ' - ' .
                        \Carbon\Carbon::parse($date->end_date)->format('F jS, Y')
                        }}
                            @else
                            {{
                        \Carbon\Carbon::parse($date->date)->format('F, Y')
                        }}
                            @endif
                        </div>
                    </div>
                    @endif
                    @if($index < $importantDates->count() - 1)
                        <hr class="bg-secondary" />
                        @endif
                </li>
                @endforeach
            </ul>
        </div>
    </section>
</div>