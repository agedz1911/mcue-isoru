<div>
    <livewire:breadcrumbs title="Registration" category="Registration & Accommodation" />

    <section class="py-16 sm:py-24 bg-base-100 md:-mt-20 px-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="tabs tabs-border gap-x-1 sm:gap-x-2">
                @forelse ($regions as $region => $categories)
                <input type="radio" name="registration_regions"
                    class="tab rounded-t-xl px-5 font-semibold text-primary transition-colors hover:text-neutral checked:text-neutral"
                    aria-label="{{ $region }}" @checked($loop->first) />
                <div
                    class="tab-content w-full rounded-b-2xl rounded-tr-2xl border border-primary/60 bg-base-200 p-4 shadow-xl sm:p-8">
                    @foreach ($categories as $category)
                    @php
                    $showRegularRegistration = $category->registrations->contains(
                        fn ($registration) => filled($registration->normal_reg) || filled($registration->date_normal_reg)
                    );
                    @endphp
                    <h1
                        class="mb-5 mt-2 border-l-4 border-warning pl-4 text-xl font-bold tracking-tight text-warning sm:text-2xl">
                        {{ $category->category_registration }}
                    </h1>
                    <div class="mb-8 overflow-x-auto rounded-xl border border-primary/50 bg-base-200 last:mb-0">
                        <table class="table min-w-190">
                            <thead class="bg-primary/10">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-5 text-xs font-bold uppercase tracking-wider text-neutral">
                                        Category</th>
                                    <th scope="col"
                                        class="px-6 py-5 text-center text-xs font-bold uppercase tracking-wider text-neutral">
                                        Early Bird Registration
                                        @foreach ($category->registrations->pluck('date_early_bird')->filter()->unique()->sort() as $registrationDate)
                                        <div class="mt-1 text-xs font-medium normal-case tracking-normal text-neutral">
                                            Up to {{ \Carbon\Carbon::parse($registrationDate)->format('M j, Y') }}</div>
                                        @endforeach
                                    </th>
                                    @if ($showRegularRegistration)
                                    <th scope="col"
                                        class="px-6 py-5 text-center text-xs font-bold uppercase tracking-wider text-neutral">
                                        Regular Registration
                                        @php
                                        $regularPeriods = $category->registrations->map(function ($registration) {
                                        $start = $registration->date_early_bird
                                        ? \Carbon\Carbon::parse($registration->date_early_bird)->addDay()->format('M j,
                                        Y')
                                        : null;
                                        $end = $registration->date_normal_reg
                                        ? \Carbon\Carbon::parse($registration->date_normal_reg)->format('M j, Y')
                                        : null;

                                        if ($start && $end) {
                                        return "{$start} - {$end}";
                                        }

                                        return $start ? "After {$start}" : ($end ? "- {$end}" : null);
                                        })->filter()->unique();
                                        @endphp
                                        @foreach ($regularPeriods as $period)
                                        <div class="mt-1 text-xs font-medium normal-case tracking-normal text-neutral">
                                            {{ $period }}</div>
                                        @endforeach
                                    </th>
                                    @endif
                                    <th scope="col"
                                        class="px-6 py-5 text-center text-xs font-bold uppercase tracking-wider text-neutral">
                                        Late/Normal Registration
                                        @foreach ($category->registrations->pluck('date_early_bird')->filter()->unique()->sort() as $registrationDate)
                                        <div class="mt-1 text-xs font-medium normal-case tracking-normal text-neutral">
                                            {{ \Carbon\Carbon::parse($registrationDate)->addDay()->format('M j, Y') }}
                                            Onward</div>
                                        @endforeach
                                    </th>
                                    <th scope="col" class="px-6 py-5"><span class="sr-only">Registration link</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($category->registrations as $registration)
                                <tr class="border-primary/15 transition-colors hover:bg-primary/10">
                                    <td class="px-6 py-5 font-semibold ">
                                        {{ $registration->title }}
                                        @if ($registration->subtitle)
                                        <div class="mt-1 text-sm font-normal">{{ $registration->subtitle}}</div>
                                        @endif
                                        @if ($registration->description)
                                        <div class="mt-1 text-xs italic text-slate-300">{!! str($registration->description)->markdown()->sanitizeHtml() !!}</div>
                                        @endif
                                    </td>
                                    @foreach ($showRegularRegistration ? ['early_bird_reg', 'normal_reg', 'onsite_reg'] : ['early_bird_reg', 'onsite_reg'] as $fee)
                                    <td class="px-6 py-5 text-center font-medium tabular-nums text-base-content">
                                        @if ($registration->$fee !== null)
                                        @if (filled($category->currency)){{ $category->currency }} @endif{{
                                        number_format($registration->$fee) }}
                                        @else
                                        TBA
                                        @endif
                                    </td>
                                    @endforeach
                                    <td class="px-6 py-5 text-center">
                                        @if ($registration->url && filter_var($registration->url, FILTER_VALIDATE_URL)
                                        && in_array(strtolower(parse_url($registration->url, PHP_URL_SCHEME)), ['http',
                                        'https'], true))
                                        <a href="{{ $registration->url }}" class="btn btn-primary btn-sm rounded-lg">
                                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Register
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="{{ $showRegularRegistration ? 5 : 4 }}" class="px-6 py-8 text-center text-neutral/70">No registrations
                                        available.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @endforeach
                </div>
                @empty
                <p
                    class="w-full rounded-2xl border border-primary/50 bg-base-100 px-6 py-10 text-center text-neutral/70">
                    No registration categories available.</p>
                @endforelse
            </div>

        </div>
    </section>

    <section id="accommodation" class="py-16 sm:py-24 px-3 border-t border-primary/50 bg-base-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1
                class="my-5 border-l-4 border-warning pl-4 text-xl font-extrabold leading-tight tracking-tight text-warning sm:text-3xl lg:text-4xl">
                Accommodation
            </h1>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                @foreach ($accommodations as $item)
                <article style="animation-delay: {{ min($loop->index * 80, 400) }}ms"
                    class="card group overflow-hidden rounded-3xl border border-primary/60 bg-base-100 shadow-lg transition-all duration-300 hover:shadow-2xl opacity-0 animate-fade-up">
                    <figure class="relative h-64 overflow-hidden bg-asps-mint sm:h-80">
                        <img src="{{ 'storage/' . $item->image }}"
                            onerror="this.src='https://placehold.co/900x520/5b0708/FFFFFF?text={{ $item->hotel_name }}'"
                            alt="{{ $item->hotel_name }}"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                        <div class="absolute inset-0 bg-linear-to-t from-primary/70 via-secondary/15 to-transparent"></div>
                        @if ($item->tag !== null)  
                        <div class="absolute top-4 right-4 flex flex-wrap gap-2">
                            <span
                            class="badge badge-primary border-none font-bold text-xs px-3 py-2.5 shadow">
                            {{ $item->tag }}
                        </span>
                        </div>
                        @endif
                        <div class="absolute inset-0 bg-linear-to-t from-black/70 via-black/15 to-transparent"></div>
                        <div class="absolute bottom-3 left-4 right-4 flex items-center justify-between text-xs text-white/90">
                            <span class="font-medium"><i class="fa-solid fa-camera mr-1.5 text-warning"></i>{{
                                $item->hotel_name }}</span>
                                <span class="badge badge-sm bg-white/20 text-white border-none backdrop-blur-sm">
                                    <div class="flex justify-center">
                                    @for ($i = 1; $i <= 5; $i++) @if ($i <=$item->hotel_star)
                                        <i class="fa-solid fa-star text-warning"></i>
                                        @else
                                        <i class="fa-solid fa-star"></i>
                                        @endif
                                    @endfor
                                    </div>
                                </span>
                        </div>
                    </figure>
                    <div class="card-body p-6 sm:p-8">
                        <h3 class="mt-1 font-display text-2xl font-extrabold text-asps-dark">{{ $item->hotel_name }}
                        </h3>
                        <div class="mt-2 text-sm leading-relaxed text-slate-300 sm:text-base">
                             <p class="text-sm"> Estimated Cost/Night</p>
                            <div class="text-sm mb-6 flex justify-center gap-3">
                                @if ($item->idr_price !== null && $item->idr_price !== 0)
                                <p class="font-semibold mb-0"><span class="fw-normal">IDR</span>
                                    {{number_format($item->idr_price, 0, ',', '.')}}
                                </p>
                                @else
                                <p class="text-xs italic">
                                    to be announced
                                </p>
                                @endif
                                @if ($item->usd_price !== null && $item->usd_price !== 0)
                                <p class="font-semibold"><span class="fw-normal">USD</span>
                                    {{$item->usd_price}}
                                </p>
                                @endif
                            </div>
                            <a href="{{$item->url ? $item->url : 'javascript:void(0)'}}"
                            class="btn w-full btn-outline btn-primary">Book Now <i class="fa-solid fa-arrow-right mx-1"></i></a>
                        </div>

                        <div class="mt-2 flex flex-wrap items-end gap-2 border-t border-primary pt-4">
                            <a href="{{$item->direction ? $item->direction : 'javascript:void(0)'}}"
                            class="btn border-none btn-primary "><i
                                class="fa-solid fa-location-dot mx-1"></i>Direction</a>
                            <span class="text-xs text-slate-300">{{$item->distance}}</span>
                        </div>

                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-24 px-3 border-t border-primary/50 bg-base-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1
                class="my-5 border-l-4 border-warning pl-4 text-xl font-extrabold leading-tight tracking-tight text-warning sm:text-3xl lg:text-4xl">
                Registration Information
            </h1>
            <div class="my-10 space-y-3">
                @foreach ($regInfos as $regInfo)
                <div
                    class="collapse collapse-arrow rounded-xl border border-primary/50 bg-base-200 transition-colors hover:border-primary/60">
                    <input type="radio" name="my-accordion-2" />
                    <div class="collapse-title font-semibold text-neutral">{{ $regInfo->title }}</div>
                    <div class="collapse-content text-sm text-slate-300">
                        {!!str($regInfo->description)->markdown()->sanitizeHtml() !!}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</div>