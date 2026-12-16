<div class="fixed inset-x-0 top-0 z-50 transition-all duration-300 border-b border-primary/50"
    x-data="{ scrolled: false, updateScroll() { this.scrolled = window.scrollY >= window.innerHeight / 2 } }"
    x-init="updateScroll()" @scroll.window="updateScroll()" @resize.window="updateScroll()"
    :class="scrolled ? 'bg-base-100 shadow-xl' : 'bg-base-100/60 lg:shadow-none shadow-xl'">

    <x-section.topbar />

    <div class="navbar w-full max-w-7xl mx-auto justify-between py-3">
        <div class="navbar-start w-full max-w-40">
            <img src="{{ asset('assets/images/logo-dark.png') }}" alt="Logo" class="h-12" x-show="scrolled">
            <img src="{{ asset('assets/images/logo-dark.png') }}" alt="Logo" class="h-12" x-show="!scrolled"
                style="display: none">
        </div>
        <div class="navbar-end hidden lg:flex w-full">
            <x-section.menu />
        </div>

        <div class="drawer drawer-end navbar-end lg:hidden">
            <input id="my-drawer-5" type="checkbox" class="drawer-toggle" />
            <div class="drawer-content">
                <!-- Page content here -->
                <label for="my-drawer-5" class="drawer-button text-primary" :class="scrolled ? 'text-white' : ''">
                    <i class="fa-solid fa-bars text-2xl hover:cursor-pointer hover:scale-110"></i>
                </label>
            </div>
            <div class="drawer-side">
                <label for="my-drawer-5" aria-label="close sidebar" class="drawer-overlay"></label>
                <ul class="menu bg-base-200 min-h-full w-80 p-4">
                    <img src="{{ asset('assets/images/logo-light.png') }}" alt="Logo" class="w-full" x-show="scrolled" style="display: none">
                    <img src="{{ asset('assets/images/logo-dark.png') }}" alt="Logo" class="w-full" x-show="!scrolled">
                    <x-section.menu-mobile />
                </ul>
            </div>
        </div>
        <button type="button" class="btn btn-primary w-8 rounded-full btn-sm fixed bottom-4 right-4"
            aria-label="Back to top" x-show="scrolled" style="display: none"
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })">
            <i class="fas fa-angles-up" aria-hidden="true"></i>
        </button>
    </div>
</div>