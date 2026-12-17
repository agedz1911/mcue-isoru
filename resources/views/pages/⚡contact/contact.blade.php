<div>
    <livewire:breadcrumbs title="Contact Us" category="Contact" />

    <section class="py-16 sm:py-24 bg-base-100 md:-mt-20">
        <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 justify-items-stretch ">
                @foreach ($contacts as $contact)
                <div class="card bg-base-200 shadow-sm border-l-4 border-{{$contact->color}} w-full">
                    <div class="card-body">
                        <h2 class="card-title text-{{$contact->color}}"> {{ $contact->title }} </h2>
                        @if ($contact->description !== null && $contact->description !== '')
                        <div class="flex flex-col gap-0 text-slate-300">
                            {!! str($contact->description)->markdown() !!}
                        </div>
                        @endif
                        <div class="stats stats-vertical shadow">
                            @foreach ($contact->contactDetails as $item)   
                            <div class="stat">
                                <div class="stat-figure">
                                    <i class="{{ $item->icon }} inline-block text-4xl stroke-current"></i>
                                </div>
                                <div class="stat-title font-semibold">{{ $item->name }}</div>
                                <div class="stat-desc">{!! str($item->description)->markdown() !!}</div>
                            </div>
                            @endforeach

                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- <section class="py-16 sm:py-24 bg-base-200 md:-mt-20">
        <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 justify-items-stretch ">

                <div class="card bg-base-100 shadow-sm border-l-4 border-warning w-full">
                    <div class="card-body">
                        <h2 class="card-title text-warning"> Congress Secretariat</h2>

                        <div class="stats stats-vertical shadow">
                            <div class="stat">
                                <div class="stat-figure">
                                    <i class="fa fa-user inline-block text-4xl stroke-current"></i>
                                </div>
                                <div class="stat-title font-semibold">Contact</div>
                                <div class="stat-desc">Ms. Sarah / Tiolan</div>
                            </div>

                            <div class="stat">
                                <div class="stat-figure">
                                    <i class="fa-brands fa-whatsapp inline-block text-4xl stroke-current"></i>
                                </div>
                                <div class="stat-title font-semibold">WhatsApp</div>
                                <div class="stat-desc">
                                    <a class="hover:underline hover:text-neutral" href="https://wa.me/+628170032730">+62
                                        817-0032-730</a> /
                                    <a class="hover:underline hover:text-neutral"
                                        href="https://wa.me/+6281317857586">+62 813-1785-7586</a>
                                </div>
                            </div>

                            <div class="stat">
                                <div class="stat-figure">
                                    <i class="fa fa-phone inline-block text-4xl stroke-current"></i>
                                </div>
                                <div class="stat-title font-semibold">Phone</div>
                                <div class="stat-desc"><a class="hover:underline hover:text-neutral"
                                        href="tel:+622163869502">+62 21 6386 9502</a></div>
                            </div>

                            <div class="stat">
                                <div class="stat-figure">
                                    <i class="fa fa-envelope inline-block text-4xl stroke-current"></i>
                                </div>
                                <div class="stat-title font-semibold">Email</div>
                                <div class="stat-desc hover:underline hover:text-neutral"><a
                                        href="mailto:asps2027@pharma-pro.com">asps2027@pharma-pro.com</a></div>
                            </div>

                            <div class="stat">
                                <div class="stat-figure">
                                    <i class="fa fa-building inline-block text-4xl stroke-current"></i>
                                </div>
                                <div class="stat-title font-semibold">Office</div>
                                <div class="stat-desc">
                                    Komplek Duta Merlin Blok C 35-38.<br>Jl. Gajah Mada 3-5, Jakarta 10130, Indonesia
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card bg-base-100 shadow-sm border-l-4 border-neutral w-full">
                    <div class="card-body">
                        <h2 class="card-title text-neutral"> Congress Venue</h2>
                        <div class="flex flex-col gap-0 text-gray-600">
                            <p class="font-bold text-lg">The Alana Yogyakarta Hotel and Convention Center,
                            </p>
                            <span class="text-sm font-semibold">Yogyakarta, Indonesia</span>
                        </div>
                        <div class="stats stats-vertical shadow">
                            <div class="stat">
                                <div class="stat-figure">
                                    <i class="fa fa-user inline-block text-4xl stroke-current"></i>
                                </div>
                                <div class="stat-title font-semibold">Address</div>
                                <div class="stat-desc">Jl. Palagan Tentara Pelajar No.KM.7,<br> Sleman, Yogyakarta,
                                    55581</div>
                            </div>

                            <div class="stat">
                                <div class="stat-figure">
                                    <i class="fa fa-map-marker inline-block text-4xl stroke-current"></i>
                                </div>
                                <div class="stat-title font-semibold">Open in Google Maps</div>
                                <div class="stat-desc">
                                    <a href="https://maps.app.goo.gl/HnVCeWpX5aLg7EQM7"
                                        class="btn btn-neutral mt-5 btn-sm" target="_blank">View on Google Maps</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
</div>