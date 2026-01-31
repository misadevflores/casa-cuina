<div class="flex justify-center items-center bg-gray-200 dark:bg-zinc-950 p-8 rounded-3xl">
    <div class="relative w-[320px] h-[640px] bg-black rounded-[3.5rem] border-[10px] border-zinc-800 shadow-2xl overflow-hidden ring-4 ring-zinc-700/20">
        
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1550684848-fac1c5b4e853?q=80&w=1000&auto=format&fit=crop');">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-[1px]"></div>
        </div>

        <div class="relative z-10 p-7 text-center flex flex-col h-full">
            
            <div class="mt-14 mb-16">
                <h1 class="text-white text-5xl font-serif tracking-widest leading-none" style="font-family: 'Playfair Display', serif;">C<span class="lowercase">asa</span> Ç<span class="lowercase">uina</span></h1>
                <div class="flex items-center justify-center gap-2 mt-4">
                    <div class="h-[1px] w-8 bg-zinc-500"></div>
                    <p class="text-white text-[9px] tracking-[0.4em] uppercase font-light">Santa Cruz • Bolivia</p>
                    <div class="h-[1px] w-8 bg-zinc-500"></div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between w-full p-4 bg-white/10 backdrop-blur-xl border border-white/20 rounded-[2rem] shadow-lg">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 flex items-center justify-center bg-zinc-800/80 text-orange-400 rounded-full text-xl border border-zinc-700/50">
                            {{ $getState() ?? '📅' }}
                        </div>
                        <span class="text-white font-medium text-base tracking-wide">
                            {{ $getRecord()?->title ?? 'Reservar' }}
                        </span>
                    </div>
                    
                    <div class="w-7 h-7 flex items-center justify-center bg-zinc-800/60 rounded-full text-zinc-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </div>

                @php $placeholders = ['Menú', 'Viernes de After office', 'Buffet de Brunch']; @endphp
                @foreach($placeholders as $item)
                <div class="flex items-center justify-between w-full p-4 bg-white/10 backdrop-blur-md border border-white/10 rounded-[2rem] opacity-60">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-zinc-800/40 rounded-full border border-white/10"></div>
                        <span class="text-white/80 text-base">{{ $item }}</span>
                    </div>
                    <div class="text-zinc-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>