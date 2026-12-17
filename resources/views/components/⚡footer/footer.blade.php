<footer id="footer-contact" class="bg-base-200 border-t-2 border-secondary/20 mt-auto">
    <div class="border-b border-primary/20 ">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="text-center">
                <h3 class="text-4xl font-bold text-neutral">MCUE × ISORU </h3>
                <p class="text-sm mt-1 italic text-primary">Advancing Global Expertise in Reconstructive Urology</p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <div class="space-y-4">
                <img src="{{asset('assets/images/logo-dark.png')}}" alt="ASMIUA 2027 × APSSM Logo" class="w-44 md:w-36">
                <p class="text-xs leading-relaxed text-ivory-muted/80">
                    20th Malang Continuing Urology Education
                </p>
                <div class="flex gap-3 pt-1">
                    <a href="#" aria-label="Instagram"
                        class="w-9 h-9 rounded-lg bg-primary/50 border border-primary/30 hover:bg-primary hover:text-obsidian flex items-center justify-center transition-colors"><i
                            class="fa-brands fa-instagram"></i></a>
                    <a href="https://wa.me/+6285891087800" aria-label="WhatsApp"
                        class="w-9 h-9 rounded-lg bg-primary/50 border border-primary/30 hover:bg-primary hover:text-obsidian flex items-center justify-center transition-colors"><i
                            class="fa-brands fa-whatsapp"></i></a>
                    <a href="callto:+6285891087800" aria-label="Mobile"
                        class="w-9 h-9 rounded-lg bg-primary/50 border border-primary/30 hover:bg-primary hover:text-obsidian flex items-center justify-center transition-colors"><i
                            class="fa-solid fa-mobile-screen-button"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-extrabold text-neutral text-sm uppercase tracking-widest mb-4">Quick Navigation</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{route('welcome-message')}}" class="hover:text-primary transition-colors">Welcome Messages</a></li>
                    <li><a href="{{route('faculties')}}" class="hover:text-primary transition-colors">Faculties</a></li>
                    <li><a href="{{route('at-glance')}}" class="hover:text-primary transition-colors">Scientific Program</a></li>
                    <li><a href="{{route('reg&acc')}}" class="hover:text-primary transition-colors">Registration</a></li>
                    <li><a href="{{route('submission-abstract')}}" class="hover:text-primary transition-colors">Submission</a></li>
                    <li><a class="hover:text-primary transition-colors">Venue</a></li>
                </ul>
            </div>

            <!-- Congress Secretariat -->
            <div>
                <h4 class="font-extrabold text-neutral text-sm uppercase tracking-wider mb-4">Congress Secretariat
                </h4>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-location-dot text-neutral mt-1"></i>
                        <span>Kompleks Perkantoran
                            Duta Merlin Blok C/35
                            Jl. Gajah Mada 3 - 5, Jakarta, Indonesia</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-envelope text-neutral"></i>
                        <a href="mailto:mcue-isoru2027@pharma-pro.com"
                            class="hover:text-primary">mcue-isoru2027@pharma-pro.com</a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-phone text-neutral"></i>
                        <span>+62 21 6386-9502</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-brands fa-whatsapp text-neutral"></i>
                        <a href="https://wa.me/+6285891087800" class="hover:text-primary">+62 858-9108-7800</a>
                    </li>
                </ul>
            </div>
        </div>

    </div>
    <div class="sm:py-5 py-2 bg-base-300 border-t border-primary">
        <div class="w-full max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-white">
            <p>MIS - IT Pharma-Pro © {{ now()->year }}</p>
            <div class="flex gap-5">
                <a class="hover:text-warning hover:cursor-pointer">Privacy Policy</a>
                <a class="hover:text-warning hover:cursor-pointer">Terms & Conditions</a>
            </div>
        </div>
    </div>
</footer>