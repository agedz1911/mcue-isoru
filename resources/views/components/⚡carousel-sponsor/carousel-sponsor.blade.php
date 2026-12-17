<div>
    <section class="w-full pt-24 pb-3 px-2 lg:px-4 bg-base-100">
        <div class="border-b-2 border-dashed border-primary pb-10">
            <div class="">
                <div class="text-center pb-6 w-60 m-auto">
                    <h2 class="mb-1 text-xl text-neutral md:text-3xl font-extrabold uppercase">SPONSors</h2>
                </div>
                <div class="mt-10" x-data="{
                    currentIndex: 0,
                    visibleItems: 1,
                    timer: null,
                    init() {
                        this.handleResize();
                        this.startInterval();
                    },
                    destroy() {
                        this.stopInterval();
                    },
                    get maxIndex() {
                        return Math.max(0, this.$refs.track.children.length - this.visibleItems);
                    },
                    handleResize() {
                        this.visibleItems = window.innerWidth >= 1024 ? 6 : window.innerWidth >= 768 ? 3 : window.innerWidth >= 640 ? 2 : 1;
                        this.currentIndex = Math.min(this.currentIndex, this.maxIndex);
                    },
                    nextSlide() {
                        this.currentIndex = this.currentIndex >= this.maxIndex ? 0 : this.currentIndex + 1;
                    },
                    prevSlide() {
                        this.currentIndex = this.currentIndex <= 0 ? this.maxIndex : this.currentIndex - 1;
                    },
                    startInterval() {
                        this.stopInterval();
                        this.timer = setInterval(() => this.nextSlide(), 3000);
                    },
                    stopInterval() {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                }" @resize.window="handleResize()" @mouseenter="stopInterval()" @mouseleave="startInterval()"
                    @focusin="stopInterval()" @focusout="if (! $el.contains($event.relatedTarget)) startInterval()">
                    <div class="mb-4 flex items-center justify-end gap-2 px-2">
                        <button type="button" class="btn btn-sm btn-primary btn-outline rounded-full"
                            aria-label="Previous sponsors" :disabled="maxIndex === 0" @click="prevSlide()">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-primary btn-outline rounded-full"
                            aria-label="Next sponsors" :disabled="maxIndex === 0" @click="nextSlide()">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>
                    <div class="w-full mx-auto overflow-hidden rounded-box px-4 py-8 md:px-6 md:py-12">
                        <div x-ref="track"
                            class="grid grid-flow-col auto-cols-[100%] gap-4 transition-transform duration-700 ease-in-out sm:auto-cols-[calc((100%-1rem)/2)] md:auto-cols-[calc((100%-2rem)/3)] lg:auto-cols-[calc((100%-5rem)/6)]"
                            :style="`transform: translateX(calc(-${currentIndex * 100 / visibleItems}% - ${currentIndex / visibleItems}rem))`">
                            @foreach ($sponsors as $sponsor)
                            <div class="group card bg-base-200/80 border-t-4 border-primary transition-all duration-300 ease-out hover:shadow-lg hover:shadow-primary/20 motion-safe:hover:-translate-y-1 motion-reduce:transition-none">
                                <div class="items-center text-center card-body">
                                    <div class="tooltip tooltip-primary tooltip-bottom" data-tip="{{$sponsor->company}}">
                                        <span class="text-xs text-neutral font-semibold tracking-wide text-center">
                                        {{$sponsor->catSponsor->name}}
                                    </span>
                                    <div
                                        class="flex h-24 items-center justify-center p-2 opacity-75 group-hover:opacity-100 transition-opacity duration-300 motion-reduce:transition-none text-center md:h-28">
                                        <a href="{{$sponsor->website ? $sponsor->website : 'javascript:void(0)'}}"
                                            target="_blank" class="flex h-full w-full items-center justify-center">
                                            {!! $sponsor->logo ? '<img src="' . asset('storage/' . $sponsor->logo) . '"
                                                class="max-h-full w-auto max-w-full object-contain"
                                                alt="' . $sponsor->company . '" />' : '<small
                                                class="text-center text-neutral">' . $sponsor->company . '</small>' !!}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="text-center my-10">
                    <a class="btn btn-primary btn-outline rounded-xl uppercase" href="{{ route('sponsors') }}" wire:navigate>VIEW
                        MORE Sponsors</a>
                </div>
            </div>
        </div>
    </section>
</div>