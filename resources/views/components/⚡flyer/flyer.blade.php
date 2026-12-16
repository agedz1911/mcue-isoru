<div>
    @if ($flyers->isNotEmpty())
    <div class="max-w-md mx-auto px-4 py-8" x-data="flyerModal({{ Js::from($modalFlyers) }}, {{ $flyers->count() }})"
        @mouseenter="stopAutoplay()" @mouseleave="startAutoplay()"
        @focusin="stopAutoplay()" @focusout="if (! $el.contains($event.relatedTarget)) startAutoplay()">
        @foreach($flyers as $item)
        <div wire:key="flyer-{{ $item->id }}"
            x-show="slideIndex === {{ $loop->index }}" @if (! $loop->first) style="display: none" @endif>
            <div class="h-full rounded-lg flex flex-col justify-between">
                <div class="flex w-full flex-col">
                    <img src="{{asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                        class="h-full object-cover max-w-full rounded-2xl">
                    @if (filled($item->description))
                    <div class="mt-2 text-center">
                        <button type="button" class="btn btn-warning btn-sm rounded-xl" data-flyer-id="{{ $item->id }}" @click="openModal($el.dataset.flyerId)">Read
                            More</button>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
        @if ($flyers->count() > 1)
        <div class="mt-4 flex justify-center gap-2">
            <button type="button" class="btn btn-sm" aria-label="Previous flyer" @click="previousSlide()">Previous</button>
            <button type="button" class="btn btn-sm" aria-label="Next flyer" @click="nextSlide()">Next</button>
        </div>
        @endif

        <!-- Single Modal Container -->
        <dialog x-ref="modal" class="modal" @close="startAutoplay()">
            <div class="modal-box py-4 w-11/12 max-w-5xl bg-gray-900">
                <h3 class="text-lg font-bold text-white" x-text="currentFlyer?.title || ''"></h3>
                <div class="py-4 text-gray-200" x-html="currentFlyer?.description || ''"></div>
                <div class="modal-action">
                    <div class="flex justify-between w-full gap-2">
                        <div class="flex gap-2">
                            <button type="button" class="btn btn-dark hover:bg-[#C0809A] btn-sm" @click="previousModal()"
                                :disabled="flyers.length <= 1">
                                <i class="fas fa-arrow-left"></i> Previous
                            </button>
                            <button type="button" class="btn btn-dark hover:bg-[#C0809A] btn-sm" @click="nextModal()"
                                :disabled="flyers.length <= 1">
                                Next <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                        <form method="dialog">
                            <button class="btn btn-error">Close</button>
                        </form>
                    </div>
                </div>
            </div>
        </dialog>
    </div>
    @else
    <div class="max-w-md mx-auto px-4 py-8 ">
        {{-- <img src="{{asset('assets/images/banner-new.png')}}" class="w-full rounded-2xl" alt="Banner"> --}}
    </div>
    @endif
</div>