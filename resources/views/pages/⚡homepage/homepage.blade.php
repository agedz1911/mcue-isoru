<div>
  <section class="hero min-h-screen" style="background-image: url('{{asset('assets/images/background/bg.png')}}');">
    <div class="hero-overlay bg-slate-800/30"></div>
    <div class="hero-content text-neutral-content">
      <div class="max-w-7xl flex flex-col items-center justify-between sm:flex-row">
        <div class="w-full sm:w-1/2 order-2 sm:order-1 sm:mt-10">
          <div class="mb-5 flex items-center">
            <img src="{{asset('assets/images/logo_all.png')}}" alt="Logo" class="max-h-32">
          </div>
          <div class="flex flex-col items-center justify-center tracking-widest sm:items-start sm:justify-start">
            <h2
              class="mb-1 text-base font-bold uppercase tracking-[0.6em] text-white/90 drop-shadow-[0_4px_6px_rgba(0,0,0,0.6)] md:text-xl">
              Reconstruction
            </h2>
            <h1
              class="tulisan2 px-4 text-4xl font-black italic uppercase leading-none tracking-tight text-metallic effect-3d sm:text-5xl md:text-6xl lg:text-7xl">
              Homecoming
            </h1>
            <p
              class="mt-3 mb-2 text-center text-base font-bold uppercase tracking-wide text-white/80 drop-shadow-[0_4px_6px_rgba(0,0,0,0.6)] md:text-start md:text-lg">
              Advancing Global Expertise in Reconstructive Urology
            </p>
            <p class="mb-3 text-center text-sm sm:text-start text-white">
              In Conjunction with<br>
              <span class="text-lg font-bold">InaGURS Annual Meeting</span>
            </p>
            <p class="mb-3 text-center sm:text-start text-white">
              Collaboration with<br>
              <span class="text-lg font-bold">ISORU - GURS - APSARUS</span>
            </p>
          </div>

          <div class="card shadow-lg text-neutral shadow-primary/20 ">
            <div class="card-body">
              <div class="inline-flex flex-wrap justify-between items-center mb-2 gap-3">
                <div class="flex items-center gap-1.5">
                  <i class="fa fa-calendar-o text-3xl text-primary"></i>
                  <div class="flex-1 min-w-0 ms-4">
                    <p class="text-sm font-extrabold  truncate">
                      April 3rd & May 6th - 8th, 2027
                    </p>
                    <p class="text-sm truncate">
                      Saturday & Thursday to Saturday
                    </p>
                  </div>
                </div>
                <div class="flex items-center gap-1.5">
                  <i class="fa fa-map-marker text-3xl text-primary"></i>
                  <div class="flex-1 min-w-0 ms-4 hidden sm:block">
                    <p class="text-sm font-extrabold  truncate">
                      Animal Lab, Faculty of Veterinary, Universitas Brawijaya <br>
                      Dr. Saiful Anwar General Hospital <br>
                      Faculty of Medicine Universitas Brawijaya <br>
                      Grand Mercure Malang Mirama
                    </p>
                    <p class="text-sm truncate">
                      Malang, Indonesia
                    </p>
                  </div>
                  <div class="sm:hidden ms-4">
                    <p class="text-sm font-extrabold ">
                      Animal Lab, Faculty of Veterinary, Universitas Brawijaya <br>
                      Dr. Saiful Anwar General Hospital <br>
                      Faculty of Medicine Universitas Brawijaya <br>
                      Grand Mercure Malang Mirama
                    </p>
                    <p class="text-sm">
                      Malang, Indonesia
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="w-full sm:w-1/2 order-1 sm:order-2 mt-16 sm:mt-0">
          <livewire:flyer />
        </div>
      </div>
    </div>
  </section>

  <section class="bg-linear-to-b from-primary to-base-100 px-10 py-10">
    <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 divide-y md:divide-y-0 md:divide-x divide-secondary/80 ">

        <div
          class="flex flex-col items-center justify-center gap-2 group cursor-pointer opacity-0 animate-fade-up animation-delay-100">
          <h2 class="card-title text-2xl">
            <span data-target="100">0+</span>
          </h2>
          <p class="font-bold">Speakers</p>
        </div>

        <div
          class="flex flex-col items-center justify-center gap-2 group cursor-pointer opacity-0 animate-fade-up animation-delay-200">
          <h2 class="card-title text-2xl">
            <span data-target="4">0+</span>
          </h2>
          <p class="font-bold">Pre & Congress Days</p>
        </div>

        <div
          class="flex flex-col items-center justify-center gap-2 group cursor-pointer opacity-0 animate-fade-up animation-delay-300">
          <h2 class="card-title text-2xl">
            <span data-target="5">0+</span>
          </h2>
          <p class="font-bold">Workshop & Live Surgeries</p>
        </div>

        <div
          class="flex flex-col items-center justify-center gap-2 group cursor-pointer opacity-0 animate-fade-up animation-delay-400">
          <h2 class="card-title text-2xl">
            <span data-target="50">0+</span>
          </h2>
          <p class="font-bold">Topics</p>
        </div>

      </div>
    </div>
  </section>

  <x-section.card-menu />

  <livewire:carousel-sponsor />

  <section class="sm:pt-12 sm:pb-18 py-14 relative">
    <div class="pointer-events-none  absolute -z-10 -top-24 -left-24 w-64 h-64 rounded-full bg-primary/50 blur-3xl">
    </div>
    <div id="countdown-section" class="w-full max-w-4xl mx-auto">
      <div class=" overflow-hidden rounded-3xl p-6 sm:p-10">
        <div class="relative z-10 text-center space-y-6">
          <div class="space-y-2">
            <span
              class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-semibold tracking-wider uppercase text-neutral border border-primary/70">
              <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
              Join us
            </span>
            <h2 class="text-3xl sm:text-5xl font-bold text-neutral tracking-wide uppercase">
              Malang Awaits
            </h2>
            <p class="text-neutral/70 pt-1 text-xs sm:text-sm">
              6 - 8 May 2027 | Grand Mercure Malang Mirama, Malang, Indonesia
            </p>
          </div>
          <div id="countdown-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-5 pt-2">
            <div
              class="group relative rounded-2xl bg-primary/30 hover:bg-secondary border border-primary hover:border-neutral p-4 sm:p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-neutral/10">
              <div
                class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-100/80 group-hover:text-white transition-colors tabular-nums"
                id="days">
                00
              </div>
              <div
                class="mt-1.5 text-xs sm:text-sm font-semibold uppercase tracking-widest group-hover:text-white transition-colors">
                Days
              </div>
              <div
                class="mt-3 h-1 w-8 mx-auto rounded-full bg-neutral/30 group-hover:w-14 group-hover:bg-white transition-all duration-300">
              </div>
            </div>

            <div
              class="group relative rounded-2xl bg-primary/30 hover:bg-secondary border border-primary hover:border-neutral p-4 sm:p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-neutral/10">
              <div
                class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-100/80 group-hover:text-white transition-colors tabular-nums"
                id="hours">
                00
              </div>
              <div
                class="mt-1.5 text-xs sm:text-sm font-semibold uppercase tracking-widest group-hover:text-white transition-colors">
                Hours
              </div>
              <div
                class="mt-3 h-1 w-8 mx-auto rounded-full bg-neutral/30 group-hover:w-14 group-hover:bg-white transition-all duration-300">
              </div>
            </div>

            <div
              class="group relative rounded-2xl bg-primary/30 hover:bg-secondary border border-primary hover:border-neutral p-4 sm:p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-neutral/10">
              <div
                class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-100/80 group-hover:text-white transition-colors tabular-nums"
                id="minutes">
                00
              </div>
              <div
                class="mt-1.5 text-xs sm:text-sm font-semibold uppercase tracking-widest group-hover:text-white transition-colors">
                Minutes
              </div>
              <div
                class="mt-3 h-1 w-8 mx-auto rounded-full bg-neutral/30 group-hover:w-14 group-hover:bg-white transition-all duration-300">
              </div>
            </div>

            <div
              class="group relative rounded-2xl bg-linear-to-t from-primary to-secondary p-4 sm:p-6 shadow-md shadow-white/20 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-primary/30">
              <div class="pointer-events-none absolute inset-x-0 bottom-0 h-10 opacity-25 overflow-hidden">
                <svg class="w-[200%] h-full animate-wave-fast" viewBox="0 0 1200 120" preserveAspectRatio="none">
                  <path d="M0,40 C150,80 450,0 600,40 C750,80 1050,0 1200,40 L1200,120 L0,120 Z" fill="#FFFFFF6B"></path>
                </svg>
              </div>
              <div class="text-3xl sm:text-5xl font-extrabold tracking-tight tabular-nums" id="seconds">
                00
              </div>
              <div class="mt-1.5 text-xs sm:text-sm font-semibold uppercase tracking-widest text-white">
                Seconds
              </div>
              <div class="mt-3 h-1 w-10 mx-auto rounded-full bg-primary/50 animate-soft-pulse"></div>
            </div>
          </div>

          <div class="py-6">
            <a href="{{route('reg&acc')}}" class="btn btn-primary btn-outline rounded-xl uppercase px-4"><i
                class="fa-solid fa-edit mr-2"></i>
              Register Now</a>
          </div>
        </div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-20 sm:h-24 overflow-hidden leading-none">

          <svg class="absolute bottom-0 left-0 w-[200%] h-full animate-wave-slow text-primary/15" viewBox="0 0 1200 120"
            preserveAspectRatio="none">
            <path d="M0,30 C150,80 450,-20 600,30 C750,80 1050,-20 1200,30 L1200,120 L0,120 Z" fill="currentColor">
            </path>
          </svg>

          <svg class="absolute bottom-0 left-0 w-[200%] h-4/5 animate-wave-medium text-neutral/20"
            viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M0,50 C150,0 450,100 600,50 C750,0 1050,100 1200,50 L1200,120 L0,120 Z" fill="currentColor"></path>
          </svg>

          <svg class="absolute bottom-0 left-0 w-[200%] h-3/5 animate-wave-fast text-secondary/40"
            viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M0,45 C150,85 450,5 600,45 C750,85 1050,5 1200,45 L1200,120 L0,120 Z" fill="currentColor"></path>
          </svg>

        </div>
      </div>
    </div>
  </section>
</div>