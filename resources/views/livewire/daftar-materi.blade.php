<div>
    <div class="space-y-6">
    
        {{-- Kotak Filter dengan z-[60] agar dropdown popup berada di atas elemen lain --}}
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

        {{-- LIST MATERI GRID --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 relative z-0">
            @forelse ($materi as $item)
                <div class="card p-5 flex flex-col h-full bg-white group relative overflow-hidden shadow-sm hover:shadow-md transition-shadow rounded-xl border border-slate-100">
                    
                    <div class="absolute top-0 left-0 w-[3px] h-full bg-slate-100 group-hover:bg-[#004269] transition-colors duration-300"></div>

                    <div class="mb-2 pl-3">
                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-[#004269] uppercase tracking-wider border border-blue-100">
                            {{ Str::limit($item->materiAjar->nama_mk ?? 'Umum', 20) }}
                        </span>
                    </div>

                    <h3 class="font-bold text-base md:text-lg text-slate-800 mb-2 line-clamp-1 pl-3 group-hover:text-[#004269] transition-colors" title="{{ $item->judul_materi }}">
                        {{ $item->judul_materi }}
                    </h3>

                    <p class="text-xs text-slate-500 flex-1 line-clamp-2 leading-relaxed pl-3 mb-3">
                        {{ $item->deskripsi ?? 'Tidak ada deskripsi.' }}
                    </p>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between pl-3 mt-auto">
                        <div class="flex items-center gap-1.5 text-[10px] text-slate-400">
                            <i class="far fa-calendar-alt"></i>
                            <span>{{ $item->tgl_upload ? \Carbon\Carbon::parse($item->tgl_upload)->format('d M Y') : '-' }}</span>
                        </div>

                    @if ($item->file_materi != null)
                        <a href="{{ route('material.download', $item->id_materi) }}"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-white bg-[#004269] hover:bg-blue-800 px-3 py-1.5 rounded-lg transition-colors shadow-sm shadow-blue-900/10">
                            <span>Unduh</span>
                            <i class="fas fa-download text-[9px]"></i>
                        </a>
                    @elseif ($item->link_materi != null)
                        <a href="{{ $item->link_materi }}" target="_blank"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-white bg-[#004269] hover:bg-blue-800 px-3 py-1.5 rounded-lg transition-colors shadow-sm shadow-blue-900/10">
                            <span>Lihat Materi</span>
                            <i class="fas fa-eye text-[9px]"></i>
                        </a>
                    @endif
                        
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 mb-3 text-slate-300">
                        <i class="fas fa-folder-open text-2xl"></i>
                    </div>
                    <p class="text-slate-500 text-sm font-medium">Data Kosong</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $materi->links() }}
        </div>
    </div>
</div>