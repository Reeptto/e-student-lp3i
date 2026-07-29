<div>
    <div class="space-y-6">
        {{-- Kotak Filter --}}
        {{-- z-[60] ditambahkan agar custom dropdown popup tidak tertimpa elemen di bawahnya --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-[0_2px_12px_-4px_rgba(0,0,0,0.08)] p-4 relative z-20">
            <div class="flex flex-col md:flex-row gap-3 md:gap-4 items-center">
                
                {{-- 1. DROPDOWN SEMESTER (Custom Alpine & Livewire) --}}
                <div x-data="{ open: false }" class="w-full md:w-1/4 relative">
                    <!-- Tombol Trigger -->
                    <button @click="open = !open" @click.outside="open = false" type="button" 
                        class="w-full bg-white border border-slate-200 text-slate-700 font-medium text-sm rounded-xl pl-4 pr-4 py-2.5 focus:outline-none focus:ring-4 focus:ring-[#009da5]/15 focus:border-[#009da5] transition-all cursor-pointer shadow-sm hover:border-slate-300 text-left flex items-center justify-between">
                        <span>{{ $semester ? 'Semester ' . $semester : 'Pilih Semester' }}</span>
                        <i class="fas fa-chevron-down text-xs text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>

                    <!-- Popup List Menu -->
                    <div x-cloak x-show="open" 
                         x-transition.opacity.duration.150ms
                         class="absolute z-50 w-full mt-2 bg-white border border-slate-100 rounded-xl shadow-xl overflow-hidden py-1.5">
                        
                        <div wire:click="$set('semester', '')" @click="open = false" 
                             class="px-4 py-2 text-sm cursor-pointer transition-colors {{ empty($semester) ? 'bg-[#009da5]/10 text-[#009da5] font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                            Pilih Semester
                        </div>
                        
                        @foreach($list_semester as $sem)
                            <div wire:click="$set('semester', '{{ $sem }}')" @click="open = false" 
                                 class="px-4 py-2 text-sm cursor-pointer transition-colors {{ $semester == $sem ? 'bg-[#009da5]/10 text-[#009da5] font-bold' : 'text-slate-600 hover:bg-slate-50 hover:text-[#004269]' }}">
                                Semester {{ $sem }}
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- 2. DROPDOWN MATERI AJAR (Custom Alpine & Livewire) --}}
                <div x-data="{ open: false }" class="w-full md:w-2/4 relative">
                    <!-- Tombol Trigger -->
                    <button @click="if(!{{ empty($list_semester) ? 'true' : 'false' }}) open = !open" @click.outside="open = false" type="button" 
                        class="w-full bg-white border border-slate-200 text-slate-700 font-medium text-sm rounded-xl pl-4 pr-4 py-2.5 focus:outline-none focus:ring-4 focus:ring-[#009da5]/15 focus:border-[#009da5] transition-all text-left flex items-center justify-between {{ empty($list_semester) ? 'bg-slate-50 text-slate-400 border-slate-100 cursor-not-allowed' : 'shadow-sm cursor-pointer hover:border-slate-300' }}">
                        
                        <span class="truncate pr-4">
                            @if(empty($semester))
                                Pilih Semester Terlebih Dahulu
                            @elseif(empty($id_mk))
                                Semua Materi Ajar
                            @else
                                {{ $list_matkul->where('id_mk', $id_mk)->first()->nama_mk ?? 'Semua Materi Ajar' }}
                            @endif
                        </span>
                        <i class="fas fa-chevron-down text-xs text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>

                    <!-- Popup List Menu -->
                    <div x-cloak x-show="open" 
                         x-transition.opacity.duration.150ms
                         class="absolute z-50 w-full mt-2 bg-white border border-slate-100 rounded-xl shadow-xl overflow-y-auto max-h-60 py-1.5">
                        
                        <div wire:click="$set('id_mk', '')" @click="open = false" 
                             class="px-4 py-2 text-sm cursor-pointer transition-colors {{ empty($id_mk) ? 'bg-[#009da5]/10 text-[#009da5] font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                            Semua Materi Ajar
                        </div>

                        @foreach($list_matkul as $mk)
                            <div wire:click="$set('id_mk', '{{ $mk->id_mk }}')" @click="open = false" 
                                 class="px-4 py-2 text-sm cursor-pointer transition-colors {{ $id_mk == $mk->id_mk ? 'bg-[#009da5]/10 text-[#009da5] font-bold' : 'text-slate-600 hover:bg-slate-50 hover:text-[#004269]' }}">
                                {{ $mk->nama_mk }}
                            </div>
                        @endforeach
                    </div>
                </div>
                
                {{-- 3. TOMBOL RESET --}}
                @if($semester || $id_mk)
                    <div class="w-full md:w-auto">
                        <button wire:click="$set('semester', ''); $set('id_mk', '')" 
                        class="block w-full px-5 py-2.5 rounded-xl bg-red-50 hover:bg-red-500 text-red-500 hover:text-white text-sm font-bold text-center border border-red-100 hover:border-red-500 transition-all shadow-sm">
                            Reset
                        </button>
                    </div>
                @endif

            </div>
        </div>

        <div class="space-y-3 md:space-y-4 relative z-0">
                @forelse($semua_tugas as $item)
                    @php
                        $deadline   = \Carbon\Carbon::parse($item->deadline);
                        $submission = $item->submissionByAuth;
                        $isLate     = now()->isAfter($deadline);
                        $isDisabled = $isLate && !$submission; 
                    @endphp

                    {{-- Padding mobile dikurangi menjadi p-3.5 sm:p-4 agar kotak lebih kecil dan ringkas --}}
                    <div class="clean-card rounded-xl p-3.5 sm:p-4 md:p-6 flex flex-col md:flex-row md:items-center gap-3 md:gap-5 relative overflow-hidden group 
                        {{ $isDisabled ? 'opacity-60 bg-slate-50 grayscale-[0.8]' : '' }}">
                        
                        <div class="absolute left-0 top-0 bottom-0 w-[4px] 
                            {{ $submission ? 'bg-emerald-500' : ($isLate ? 'bg-red-500' : 'bg-[#009da5]') }}">
                        </div>

                        {{-- WRAPPER KIRI: Menggabungkan Tanggal dan Teks agar sejajar ke samping di mobile --}}
                        <div class="flex flex-row gap-3 md:gap-5 flex-1 min-w-0">
                            
                            {{-- Kotak Tanggal (Ukurannya sedikit dikecilkan di mobile: w-12 h-12) --}}
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 md:w-14 md:h-14 rounded-xl flex flex-col items-center justify-center border 
                                    {{ $submission ? 'bg-emerald-50 border-emerald-100 text-emerald-600' : ($isDisabled ? 'bg-slate-100 border-slate-200 text-slate-400' : 'bg-cyan-50 border-cyan-100 text-[#009da5]') }}">
                                    <span class="text-[8px] md:text-[9px] font-bold uppercase tracking-wider opacity-70">{{ $deadline->format('M') }}</span>
                                    <span class="text-lg md:text-xl font-heading font-bold leading-none mt-0.5">{{ $deadline->format('d') }}</span>
                                </div>
                            </div>

                            {{-- Teks Tugas --}}
                            <div class="flex-1 min-w-0 flex flex-col justify-center">
                                {{-- Spasi margin bottom dikurangi jadi mb-0.5 --}}
                                <div class="flex items-center gap-2 mb-0.5 md:mb-1">
                                    <span class="text-[8px] md:text-[10px] font-bold tracking-widest text-slate-400 uppercase truncate">
                                        {{ Str::limit($item->materiAjar->nama_mk ?? 'General', 30) }}
                                    </span>
                                    @if($isLate && !$submission)
                                        <span class="px-1.5 py-0.5 rounded text-[8px] md:text-[9px] font-bold bg-red-100 text-red-600 uppercase border border-red-200">Terlewat</span>
                                    @endif
                                </div>
                                
                                {{-- Judul Tugas: text-sm di mobile, text-lg di web. leading-tight agar rapat --}}
                                <h3 class="text-sm md:text-lg font-bold text-slate-800 leading-tight mb-1 truncate pr-4 group-hover:text-[#009da5] transition-colors">
                                    {{ $item->judul_tugas }}
                                </h3>

                                <div class="flex items-center gap-1.5 md:gap-2 text-[10px] md:text-sm text-slate-500 mt-0.5">
                                    <i class="far fa-clock text-slate-400"></i>
                                    <span class="font-medium">{{ $deadline->format('H:i') }} WIB</span>
                                </div>
                            </div>
                        </div>

                        {{-- WRAPPER KANAN: Tombol Aksi --}}
                        {{-- Di mobile ada garis pemisah tipis dan jaraknya lebih rapat (pt-2.5) --}}
                        <div class="flex items-center justify-start md:justify-end pt-2.5 md:pt-0 border-t md:border-t-0 border-slate-100/80">
                            @if($submission)
                                <a href="{{ route('tugas.show', $item->id_tugas) }}" class="flex items-center gap-1.5 md:gap-2 px-3 py-1.5 md:px-4 md:py-2 rounded-lg bg-emerald-50 text-emerald-700 text-xs md:text-sm font-medium hover:bg-emerald-100 transition-colors border border-emerald-100">
                                    <i class="fas fa-check-circle"></i> <span>Terkirim</span>
                                </a>
                            @elseif($isDisabled)
                                <button disabled class="flex items-center gap-1.5 md:gap-2 px-3 py-1.5 md:px-4 md:py-2 rounded-lg bg-slate-100 text-slate-400 text-xs md:text-sm font-medium cursor-not-allowed border border-slate-200">
                                    <i class="fas fa-lock"></i> <span>Terkunci</span>
                                </button>
                            @else
                                <a href="{{ route('tugas.show', $item->id_tugas) }}" wire:navigate class="flex items-center gap-1.5 md:gap-2 px-4 py-1.5 md:px-5 md:py-2 rounded-lg bg-[#009da5] text-white text-xs md:text-sm font-medium shadow-md shadow-cyan-700/10 hover:shadow-cyan-700/20 hover:bg-[#008a91] transition-all transform hover:-translate-y-0.5">
                                    <span>Kerjakan</span> <i class="fas fa-arrow-right text-[9px] md:text-[10px]"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="bg-white border border-dashed border-slate-300 rounded-xl p-8 md:p-10 text-center">
                        <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3 text-slate-300">
                            <i class="fas fa-clipboard-list text-lg md:text-xl"></i>
                        </div>
                        <h3 class="text-slate-800 font-bold text-sm">Tidak ada tugas</h3>
                        <a href="{{ route('tugas') }}" class="inline-block mt-2 text-[#009da5] text-[10px] md:text-xs font-bold hover:underline">Reset Filter</a>
                    </div>
                @endforelse
        </div>
</div>