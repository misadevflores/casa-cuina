<div class="flex justify-center items-center bg-gray-200 dark:bg-zinc-950 p-8 rounded-3xl">
    <div class="relative w-[320px] h-[640px] bg-black rounded-[3.5rem] border-[10px] border-zinc-800 shadow-2xl overflow-hidden ring-4 ring-zinc-700/20">

        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1550684848-fac1c5b4e853?q=80&w=1000&auto=format&fit=crop');">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-[1px]"></div>
        </div>

        <div class="relative z-10 flex w-full max-w-[420px] flex-col px-6 py-10 min-h-screen">
            <header class="mb-10 flex flex-col items-center text-center animate-fade-in">
                <div class="w-full max-w-[280px] md:max-w-[340px] px-6 mx-auto mb-6">
                    <img src="/assets/logo-COvXC9iC.png" alt="Casa Çuina Logo" class="w-full h-auto object-contain brightness-0 invert">
                </div>
                <div class="mt-3 flex items-center gap-4">
                    <span class="h-[0.5px] w-8 bg-white/30"></span>
                    <p class="font-display text-[10px] font-light tracking-[0.3em] text-white/90 uppercase"> Santa Cruz • Bolivia </p>
                    <span class="h-[0.5px] w-8 bg-white/30"></span>
                </div>
            </header>
            <main class="flex flex-col gap-4">
                <div class="my-2 h-px w-full bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
                <div class="group relative flex w-full items-center justify-between rounded-3xl transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] shadow-lg overflow-hidden glass-light px-5 py-4 bg-white/25 border border-white/40">
                    <div class="flex items-center gap-5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border transition-all duration-300 border-primary/20 bg-white/50 text-primary">
                            {{ $get('icon') ?? '📅' }}
                        </div>
                        <div class="flex flex-col text-left">
                            <span class="font-display text-lg font-semibold tracking-wide transition-colors text-[#1c1917]">
                                {{ $get('title') ?? 'Reservar' }}
                            </span>
                        </div>
                    </div>
                    <div class="flex h-8 w-8 items-center justify-center rounded-full transition-all duration-300 group-hover:translate-x-1 bg-primary/10 text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="iconify iconify--lucide text-sm">
                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18l6-6l-6-6"></path>
                        </svg>
                    </div>
                </div>
                @php $placeholders = ['Menú', 'Viernes de After office', 'Buffet de Brunch', 'Eventos', 'Consulta Por Whatsapp']; @endphp
                @foreach($placeholders as $item)
                <div class="group relative flex w-full items-center justify-between rounded-3xl transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] shadow-lg overflow-hidden glass-light px-5 py-4 bg-white/25 border border-white/40">
                    <div class="flex items-center gap-5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border transition-all duration-300 border-primary/20 bg-white/50 text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="iconify iconify--lucide text-xl">
                                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                                </g>
                            </svg>
                        </div>
                        <div class="flex flex-col text-left">
                            <span class="font-display text-lg font-semibold tracking-wide transition-colors text-[#1c1917]">{{ $item }}</span>
                        </div>
                    </div>
                    <div class="flex h-8 w-8 items-center justify-center rounded-full transition-all duration-300 group-hover:translate-x-1 bg-primary/10 text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="iconify iconify--lucide text-sm">
                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18l6-6l-6-6"></path>
                        </svg>
                    </div>
                </div>
                @endforeach
            </main>
            <footer class="mt-auto pt-12 pb-8 flex flex-col items-center gap-8 animate-fade-in-up">
                <div class="flex gap-6">
                    <a href="https://instagram.com/casacuina" target="_blank" class="flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-white/5 backdrop-blur-md text-white transition-all duration-300 hover:bg-primary hover:border-primary hover:scale-110 active:scale-95 shadow-lg" title="Instagram">
                        <svg xmlns="http://www.w3.org/2000/svg" class="iconify iconify--ri text-xl">
                            <path fill="currentColor" d="M12.001 9a3 3 0 1 0 0 6a3 3 0 0 0 0-6m0-2a5 5 0 1 1 0 10a5 5 0 0 1 0-10m6.5-.25a1.25 1.25 0 0 1-2.5 0a1.25 1.25 0 0 1 2.5 0M12.001 4c-2.474 0-2.878.007-4.029.058c-.784.037-1.31.142-1.798.332a2.9 2.9 0 0 0-1.08.703a2.9 2.9 0 0 0-.704 1.08c-.19.49-.295 1.015-.331 1.798C4.007 9.075 4 9.461 4 12c0 2.475.007 2.878.058 4.029c.037.783.142 1.31.331 1.797c.17.435.37.748.702 1.08c.337.336.65.537 1.08.703c.494.191 1.02.297 1.8.333C9.075 19.994 9.461 20 12 20c2.475 0 2.878-.007 4.029-.058c.782-.037 1.308-.142 1.797-.331a2.9 2.9 0 0 0 1.08-.703c.337-.336.538-.649.704-1.08c.19-.492.296-1.018.332-1.8c.052-1.103.058-1.49.058-4.028c0-2.474-.007-2.878-.058-4.029c-.037-.782-.143-1.31-.332-1.798a2.9 2.9 0 0 0-.703-1.08a2.9 2.9 0 0 0-1.08-.704c-.49-.19-1.016-.295-1.798-.331C14.926 4.006 14.54 4 12 4m0-2c2.717 0 3.056.01 4.123.06c1.064.05 1.79.217 2.427.465c.66.254 1.216.598 1.772 1.153a4.9 4.9 0 0 1 1.153 1.772c.247.637.415 1.363.465 2.428c.047 1.066.06 1.405.06 4.122s-.01 3.056-.06 4.122s-.218 1.79-.465 2.428a4.9 4.9 0 0 1-1.153 1.772a4.9 4.9 0 0 1-1.772 1.153c-.637.247-1.363.415-2.427.465c-1.067.047-1.406.06-4.123.06s-3.056-.01-4.123-.06c-1.064-.05-1.789-.218-2.427-.465a4.9 4.9 0 0 1-1.772-1.153a4.9 4.9 0 0 1-1.153-1.772c-.248-.637-.415-1.363-.465-2.428C2.012 15.056 2 14.717 2 12s.01-3.056.06-4.122s.217-1.79.465-2.428a4.9 4.9 0 0 1 1.153-1.772A4.9 4.9 0 0 1 5.45 2.525c.637-.248 1.362-.415 2.427-.465C8.945 2.013 9.284 2 12.001 2"></path>
                        </svg>
                    </a>
                    <a href="https://wa.me/tu-numero" target="_blank" class="flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-white/5 backdrop-blur-md text-white transition-all duration-300 hover:bg-primary hover:border-primary hover:scale-110 active:scale-95 shadow-lg" title="WhatsApp">
                        <svg xmlns="http://www.w3.org/2000/svg" class="iconify iconify--ri text-xl">
                            <path fill="currentColor" d="m7.254 18.494l.724.423A7.95 7.95 0 0 0 12.001 20a8 8 0 1 0-8-8a7.95 7.95 0 0 0 1.084 4.024l.422.724l-.653 2.401zM2.005 22l1.352-4.968A9.95 9.95 0 0 1 2.001 12c0-5.523 4.477-10 10-10s10 4.477 10 10s-4.477 10-10 10a9.95 9.95 0 0 1-5.03-1.355zM8.392 7.308q.202-.014.403-.004q.081.006.162.016c.159.018.334.115.393.249q.447 1.015.868 2.04c.062.152.025.347-.093.537c-.06.097-.154.233-.263.372c-.113.145-.356.411-.356.411s-.099.118-.061.265c.014.056.06.137.102.205l.059.095c.256.427.6.86 1.02 1.268c.12.116.237.235.363.346c.468.413.998.75 1.57 1l.005.002c.085.037.128.057.252.11q.093.039.191.066q.036.01.073.011a.35.35 0 0 0 .295-.142c.723-.876.79-.933.795-.933v.002a.48.48 0 0 1 .378-.127q.092.004.177.04c.531.243 1.4.622 1.4.622l.582.261c.098.047.187.158.19.265c.004.067.01.175-.013.373c-.032.259-.11.57-.188.733a1.2 1.2 0 0 1-.21.302a2.4 2.4 0 0 1-.33.288q-.124.092-.125.09a5 5 0 0 1-.383.22a2 2 0 0 1-.833.23c-.185.01-.37.024-.556.014c-.008 0-.568-.087-.568-.087a9.45 9.45 0 0 1-3.84-2.046c-.226-.199-.436-.413-.65-.626c-.888-.885-1.561-1.84-1.97-2.742a3.5 3.5 0 0 1-.33-1.413a2.73 2.73 0 0 1 .565-1.68c.073-.094.142-.192.261-.305c.126-.12.207-.184.294-.228a1 1 0 0 1 .371-.1"></path>
                        </svg>
                    </a>
                    <a href="https://goo.gl/maps/..." target="_blank" class="flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-white/5 backdrop-blur-md text-white transition-all duration-300 hover:bg-primary hover:border-primary hover:scale-110 active:scale-95 shadow-lg" title="Ubicación">
                        <svg xmlns="http://www.w3.org/2000/svg" class="iconify iconify--ri text-xl">
                            <path fill="currentColor" d="m12 23.728l-6.364-6.364a9 9 0 1 1 12.728 0zm4.95-7.778a7 7 0 1 0-9.9 0L12 20.9zM12 13a2 2 0 1 1 0-4a2 2 0 0 1 0 4"></path>
                        </svg>
                    </a>
                </div>
                <div class="flex flex-col items-center gap-4 text-center">
                    <div class="flex items-center gap-4">
                        <span class="h-px w-6 bg-primary/40"></span>
                        <p class="font-display text-[10px] uppercase tracking-[0.4em] text-white/60"> Equipetrol • Santa Cruz </p>
                        <span class="h-px w-6 bg-primary/40"></span>
                    </div>
                    <p class="font-display text-[9px] uppercase tracking-[0.2em] text-white/30"> © 2026 Casa Çuina </p>
                </div>
            </footer>
        </div>
    </div>
</div>
