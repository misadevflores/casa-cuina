<div class="flex justify-center items-center bg-gray-100 dark:bg-gray-900 p-6 rounded-2xl border border-dashed border-gray-300">
    <div class="relative w-[280px] h-[560px] bg-black rounded-[2.5rem] border-[7px] border-gray-800 shadow-2xl overflow-hidden shadow-orange-500/10">
        
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1557683316-973673baf926?auto=format&fit=crop&w=500');">
            <div class="absolute inset-0 bg-black/40 backdrop-blur-[2px]"></div>
        </div>

        <div class="relative z-10 p-5 text-center flex flex-col items-center h-full">
            <h1 class="text-white text-3xl font-serif tracking-[0.2em] uppercase mt-10">Casa Cuina</h1>
            <p class="text-white text-[7px] tracking-[0.3em] mb-12">SANTA CRUZ • BOLIVIA</p>

            <div class="w-full px-2">
                <div class="flex items-center justify-between w-full p-3 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 flex items-center justify-center bg-orange-500/20 text-orange-500 rounded-full text-base border border-orange-500/30">
                            {{ $getRecord()?->icon ?? ($getState() ?? '📅') }}
                        </div>
                        <span class="text-white font-light text-sm tracking-wide">
                            {{ $getRecord()?->title ?? 'Título de ejemplo' }}
                        </span>
                    </div>
                    <div class="text-orange-500/80">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>