<footer class="bg-[#07070a] text-white">
    <div class="mx-auto max-w-7xl px-6 py-14">
        <div class="grid gap-10 lg:grid-cols-[1fr_.82fr]">
            <div class="grid gap-10 md:grid-cols-[1.1fr_.8fr_.8fr]">
                <div>
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 items-center justify-center bg-white">
                            <img src="{{ asset('images/REDLION LOGO REGULAR.png') }}"
                                 class="h-11 w-11 object-contain"
                                 alt="RedLion Logo">
                        </div>
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.24em] text-red-300">RedLion</p>
                            <h3 class="text-xl font-black">Construction</h3>
                        </div>
                    </div>

                    <p class="mt-5 max-w-sm text-sm leading-7 text-white/62">
                        Contracting, renovation, design planning, permit support, and practical project coordination for residential and commercial works.
                    </p>

                    <div class="mt-6 flex gap-3">
                        <a href="https://www.facebook.com/redlion.construction.aggregates.trading/" class="footer-social-fx" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.instagram.com/constructionredlion/" class="footer-social-fx" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.tiktok.com/@danielfabe945" class="footer-social-fx" aria-label="TikTok">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="footer-heading">Explore</h4>
                    <ul class="mt-5 space-y-3 text-sm">
                        <li><a href="/" class="footer-link">Home</a></li>
                        <li><a href="{{ route('about') }}" class="footer-link">About</a></li>
                        <li><a href="{{ route('services.index') }}" class="footer-link">Services</a></li>
                        <li><a href="{{ route('portfolio') }}" class="footer-link">Portfolio</a></li>
                        <li><a href="{{ route('signin') }}" class="footer-link">Account</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-heading">Services</h4>
                    <ul class="mt-5 space-y-3 text-sm text-white/62">
                        <li>Contracting</li>
                        <li>Renovation</li>
                        <li>Design & Planning</li>
                        <li>Permit Support</li>
                    </ul>
                </div>
            </div>

            <div class="grid overflow-hidden border border-white/10 bg-white/[0.04] md:grid-cols-[.9fr_1fr]">
                <div class="relative min-h-64 bg-black">
                    <iframe
                        src="https://maps.google.com/maps?q=East%20Horizon%20Square%20Cugman%20Cagayan%20de%20Oro&t=k&z=18&ie=UTF8&iwloc=B&output=embed"
                        class="absolute inset-0 h-full w-full contrast-110 saturate-125 opacity-90"
                        style="border:0;"
                        loading="lazy"
                        allowfullscreen="">
                    </iframe>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/35 to-transparent"></div>
                </div>

                <div class="p-6">
                    <h4 class="footer-heading">Visit / Contact</h4>

                    <ul class="mt-5 space-y-4 text-sm">
                        <li class="footer-contact-row">
                            <span class="footer-icon"><i class="fa-regular fa-envelope"></i></span>
                            <a href="mailto:inquire.redlion@gmail.com" class="break-all hover:text-white">inquire.redlion@gmail.com</a>
                        </li>
                        <li class="footer-contact-row">
                            <span class="footer-icon"><i class="fa-solid fa-phone"></i></span>
                            <a href="tel:09171409986" class="hover:text-white">0917 140 9986</a>
                        </li>
                        <li class="footer-contact-row">
                            <span class="footer-icon"><i class="fa-solid fa-phone-volume"></i></span>
                            <a href="tel:09190997693" class="hover:text-white">0919 099 7693</a>
                        </li>
                        <li class="footer-contact-row">
                            <span class="footer-icon"><i class="fa-solid fa-location-dot"></i></span>
                            <span>Unit 207-208 East Horizon Square, Cugman, Cagayan de Oro City</span>
                        </li>
                    </ul>

                    <a href="https://maps.google.com/?q=Unit%20207-208%20East%20Horizon%20Square%20Cugman%20Cagayan%20de%20Oro%20City"
                       target="_blank"
                       rel="noopener"
                       class="mt-6 inline-flex w-full items-center justify-center gap-2 bg-white px-4 py-3 text-sm font-black uppercase tracking-wide text-[#111216] transition hover:bg-red-100">
                        <i class="fa-solid fa-location-arrow text-red-600"></i>
                        Open Map
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-white/45 md:flex-row md:items-center md:justify-between">
            <p>&copy; {{ date('Y') }} RedLion Construction. All rights reserved.</p>
            <p>Building strong foundations, one project at a time.</p>
        </div>
    </div>
</footer>

<style>
.footer-heading{
    color:#fff;
    font-size:.75rem;
    font-weight:900;
    letter-spacing:.24em;
    text-transform:uppercase;
}

.footer-link{
    color:rgba(255,255,255,.64);
    transition:.22s ease;
}

.footer-link:hover{
    color:#fff;
}

.footer-social-fx{
    width:40px;
    height:40px;
    display:flex;
    align-items:center;
    justify-content:center;
    border:1px solid rgba(255,255,255,.12);
    background:rgba(255,255,255,.05);
    color:rgba(255,255,255,.78);
    transition:.22s ease;
}

.footer-social-fx:hover{
    background:#dc2626;
    color:#fff;
    transform:translateY(-2px);
}

.footer-contact-row{
    display:flex;
    align-items:flex-start;
    gap:.85rem;
    color:rgba(255,255,255,.66);
    line-height:1.6;
}

.footer-icon{
    width:32px;
    height:32px;
    flex:0 0 32px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:rgba(220,38,38,.14);
    color:#fca5a5;
}
</style>
