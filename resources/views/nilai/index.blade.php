<x-app-layout>
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 no-print" x-data="{ activeTab: 'komponen' }">
    
    {{-- HEADER & FILTER (DESAIN HEADER BARU + DROPDOWN MODERN) --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-end md:justify-between gap-6 relative z-20">
        
        {{-- DESAIN HEADER --}}
        <div class="flex-1">
            <h1 class="text-2xl sm:text-4xl font-black text-slate-800 tracking-tight flex items-center gap-3">
                <div class="bg-gradient-to-br from-[#004269] to-[#009DA5] p-2.5 rounded-xl shadow-sm text-white">
                    <i class="fas fa-graduation-cap text-xl sm:text-2xl"></i>
                </div>
                Nilai Akademik
            </h1>
            <p class="text-sm sm:text-base text-slate-500 font-medium mt-3 flex items-center gap-2">
                Pantau dan evaluasi performa studimu semester ini.
            </p>
        </div>

        {{-- CUSTOM DROPDOWN FILTER (MODERN UI) --}}
        <form x-ref="filterForm" method="GET" class="w-full md:w-auto relative z-50">
            <div x-data="{ open: false }" class="relative w-full md:w-64">
                
                {{-- Hidden input untuk menampung value form yang disubmit --}}
                <input type="hidden" name="semester" id="semester_input" value="{{ request('semester') }}">
                
                {{-- Tombol Trigger Dropdown --}}
                <button @click="open = !open" type="button" @click.away="open = false" 
                        class="bg-white border border-gray-200 shadow-sm rounded-full px-5 py-2.5 flex items-center gap-3 hover:shadow-md transition-all duration-300 w-full focus:outline-none focus:ring-2 focus:ring-[#009DA5]/30 focus:border-[#009DA5]">
                    <div class="text-[#009DA5] flex-shrink-0">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="flex-1 text-left">
                        <span class="text-sm font-bold text-gray-700">
                            {{ request('semester') ? 'Semester ' . request('semester') : 'Semua Semester' }}
                        </span>
                    </div>
                    <div class="text-gray-400 pointer-events-none flex-shrink-0 transition-transform duration-300" :class="open ? 'rotate-180' : ''">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </button>

                {{-- Menu Dropdown Custom --}}
                <div x-show="open" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                     class="absolute right-0 mt-2 w-full bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-50 origin-top" 
                     style="display: none;">
                    
                    {{-- Header Dropdown Biru --}}
                    <div class="bg-[#f0fafa] px-5 py-3 border-b border-gray-100">
                        <span class="text-xs font-bold text-[#009DA5]">Pilih Semester</span>
                    </div>
                    
                    {{-- List Item Semester --}}
                    <div class="max-h-60 overflow-y-auto custom-scrollbar py-2">
                        <div @click="document.getElementById('semester_input').value = ''; $refs.filterForm.submit();" 
                             class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-[#f8fdfd] hover:text-[#009DA5] cursor-pointer transition-colors flex items-center justify-between">
                            <span>Semua Semester</span>
                            @if(!request('semester')) <i class="fas fa-check text-[#009DA5] text-xs"></i> @endif
                        </div>
                        
                        @for ($i = 1; $i <= 8; $i++)
                            <div @click="document.getElementById('semester_input').value = '{{ $i }}'; $refs.filterForm.submit();" 
                                 class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-[#f8fdfd] hover:text-[#009DA5] cursor-pointer transition-colors flex items-center justify-between">
                                <span>Semester {{ $i }}</span>
                                @if(request('semester') == $i) <i class="fas fa-check text-[#009DA5] text-xs"></i> @endif
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- TABS --}}
    <div class="mb-4 sm:mb-6 tech-tabs-container overflow-x-auto whitespace-nowrap scrollbar-hide">
        <button @click="activeTab = 'komponen'" :class="activeTab === 'komponen' ? 'tech-tab active' : 'tech-tab inactive'">
            <i class="fas fa-list-ul mr-1 sm:mr-2"></i> <span class="hidden sm:inline">Detail </span>Komponen
        </button>
        <button onclick="openModal()" class="tech-tab inactive hover:bg-gray-200">
            <i class="fas fa-file-invoice mr-1 sm:mr-2"></i> <span class="hidden sm:inline">Kartu Hasil Studi (</span>KHS<span class="hidden sm:inline">)</span>
        </button>
    </div>

    {{-- TAB 1: DETAIL KOMPONEN (WEB VIEW) --}}
    <div x-show="activeTab === 'komponen'"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="space-y-4 relative z-10">
       
        @forelse ($nilai as $item)
        <div class="card-item-border overflow-hidden" x-data="{ expanded: false }">
            <div @click="expanded = !expanded" class="p-3 sm:p-5 cursor-pointer flex justify-between items-center group relative overflow-hidden gap-2 sm:gap-4">
                <div class="absolute inset-0 bg-gradient-to-r from-[#009DA5]/0 to-[#009DA5]/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="flex items-center gap-3 sm:gap-5 relative z-10 flex-1 min-w-0">
                    <div class="w-10 h-10 sm:w-14 sm:h-14 flex-shrink-0 rounded-xl sm:rounded-2xl bg-gradient-to-br from-[#004269] to-[#006064] flex items-center justify-center text-white font-black text-lg sm:text-xl shadow-lg">
                        {{ substr($item->materiAjar->nama_mk, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-sm sm:text-lg font-bold text-[#004269] group-hover:text-[#009DA5] transition-colors truncate">{{ $item->materiAjar->nama_mk }}</h3>
                        <div class="flex items-center gap-1 sm:gap-2 text-[0.6rem] sm:text-xs font-bold text-gray-400 uppercase tracking-wide mt-0.5 sm:mt-1">
                            <span class="bg-gray-100 px-1.5 sm:px-2 py-0.5 rounded border border-gray-200 whitespace-nowrap">SKS: {{ $item->materiAjar->sks }}</span>
                            <span class="hidden sm:inline">•</span>
                            <span class="whitespace-nowrap hidden sm:inline">Semester {{ $item->materiAjar->semester }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2 sm:gap-6 relative z-10 flex-shrink-0">
                    <div class="text-right bg-white/80 p-1.5 sm:p-2 rounded-lg backdrop-blur-sm border border-gray-100">
                        <span class="block text-[0.55rem] sm:text-[0.65rem] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Nilai Akhir</span>
                        <div class="flex items-center gap-1.5 sm:gap-2 justify-end">
                            <span class="text-lg sm:text-2xl font-black text-[#004269]">{{ $item->nilai_akhir }}</span>
                            @php
                                $g = ucfirst($item->grade);
                                $gradeColor = str_starts_with($g, 'A') ? 'green' : (str_starts_with($g, 'B') ? 'blue' : (str_starts_with($g, 'C') ? 'orange' : 'red'));
                            @endphp
                            <span class="px-1.5 py-0.5 sm:px-2 rounded text-xs sm:text-sm font-black bg-{{$gradeColor}}-100 text-{{$gradeColor}}-700 border border-{{$gradeColor}}-200 shadow-sm">
                                {{ $item->grade }}
                            </span>
                        </div>
                    </div>
                    <div class="w-6 h-6 sm:w-8 sm:h-8 rounded-full flex items-center justify-center text-gray-400 bg-gray-50 border border-gray-200">
                        <svg :class="expanded ? 'rotate-180' : ''" class="w-4 h-4 sm:w-5 sm:h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>
            <div x-show="expanded" x-collapse class="border-t-2 border-dashed border-gray-200 bg-gray-50/80 p-4 sm:p-6 relative">
                <div class="relative z-10">
                    <div class="grid grid-cols-4 gap-2 sm:gap-4 mb-3 sm:mb-6">
                        <div class="bg-white p-1.5 sm:p-3 rounded-lg sm:rounded-xl border border-gray-200 text-center shadow-sm flex flex-col items-center justify-center">
                            <div class="text-blue-400 mb-0.5 sm:mb-1"><i class="fas fa-user-clock text-[0.65rem] sm:text-base"></i></div>
                            <span class="text-[0.45rem] sm:text-[0.65rem] text-gray-400 font-bold uppercase tracking-wider block mb-0.5 sm:mb-1">Hadir</span>
                            <span class="text-sm sm:text-lg font-black text-[#004269] leading-none">{{ $item->nilai_kehadiran ?? '-' }}</span>
                        </div>
                        <div class="bg-white p-1.5 sm:p-3 rounded-lg sm:rounded-xl border border-gray-200 text-center shadow-sm flex flex-col items-center justify-center">
                            <div class="text-purple-400 mb-0.5 sm:mb-1"><i class="fas fa-smile text-[0.65rem] sm:text-base"></i></div>
                            <span class="text-[0.45rem] sm:text-[0.65rem] text-gray-400 font-bold uppercase tracking-wider block mb-0.5 sm:mb-1">Sikap</span>
                            <span class="text-sm sm:text-lg font-black text-[#004269] leading-none">{{ $item->nilai_sikap ?? '-' }}</span>
                        </div>
                        <div class="bg-white p-1.5 sm:p-3 rounded-lg sm:rounded-xl border border-gray-200 text-center shadow-sm flex flex-col items-center justify-center">
                            <div class="text-orange-400 mb-0.5 sm:mb-1"><i class="fas fa-tasks text-[0.65rem] sm:text-base"></i></div>
                            <span class="text-[0.45rem] sm:text-[0.65rem] text-gray-400 font-bold uppercase tracking-wider block mb-0.5 sm:mb-1">Tugas</span>
                            <span class="text-sm sm:text-lg font-black text-[#004269] leading-none">{{ $item->nilai_tugas ?? '-' }}</span>
                        </div>
                        <div class="bg-white p-1.5 sm:p-3 rounded-lg sm:rounded-xl border border-gray-200 text-center shadow-sm flex flex-col items-center justify-center">
                            <div class="text-pink-400 mb-0.5 sm:mb-1"><i class="fas fa-question-circle text-[0.65rem] sm:text-base"></i></div>
                            <span class="text-[0.45rem] sm:text-[0.65rem] text-gray-400 font-bold uppercase tracking-wider block mb-0.5 sm:mb-1">Formatif</span>
                            <span class="text-sm sm:text-lg font-black text-[#004269] leading-none">{{ $item->nilai_formative ?? '-' }}</span>
                        </div>
                    </div>
                   
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                        <div class="bg-gradient-to-r from-[#009DA5]/10 to-transparent p-3 sm:p-4 rounded-xl border-l-4 border-[#009DA5] flex justify-between items-center">
                            <span class="text-xs sm:text-sm font-bold text-[#009DA5] uppercase flex items-center gap-2"><i class="fas fa-file-alt"></i> UTS</span>
                            <span class="text-xl sm:text-2xl font-black text-[#004269]">{{ $item->nilai_uts ?? '-' }}</span>
                        </div>
                        <div class="bg-gradient-to-r from-[#f15b67]/10 to-transparent p-2 sm:p-4 rounded-lg sm:rounded-xl border-l-4 border-[#f15b67] flex justify-between items-center">
                            <span class="text-[0.65rem] sm:text-sm font-bold text-[#f15b67] uppercase flex items-center gap-1 sm:gap-2"><i class="fas fa-file-signature"></i> UAS</span>
                            <span class="text-base sm:text-2xl font-black text-[#004269]">{{ $item->nilai_uas ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white p-12 rounded-xl border-2 border-dashed border-gray-300 text-center">
            <i class="fas fa-folder-open text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 font-medium">Belum ada data nilai untuk semester yang dipilih.</p>
        </div>
        @endforelse
    </div>
</div>

{{-- STYLE UNTUK CETAK & SCROLLBAR CUSTOM --}}
<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 10px;
    }

    .a4-container {
        width: 210mm !important;
        height: 297mm !important;
        min-width: 210mm !important;
        max-width: 210mm !important;
        min-height: 297mm !important;
        max-height: 297mm !important;
        padding: 15mm 20mm;
        box-sizing: border-box;
        margin: 0 auto;
        background-color: white;
        overflow: hidden;
    }
   
    @media print {
        @page {
            size: A4 portrait;
            margin: 0;
        }
        body * {
            visibility: hidden;
        }
        #khsModal, #khsModal * {
            visibility: visible;
        }
        #khsModal {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            height: 100% !important;
            background: white !important;
            backdrop-filter: none !important;
            overflow: visible !important;
        }
        .print-toolbar, .no-print {
            display: none !important;
        }
        #printWrapper {
            display: block !important;
            width: 100% !important;
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
        }
        #zoomContainer {
            transform: none !important;
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
        }
        #paperKHS {
            width: 210mm !important;
            height: 297mm !important;
            min-height: 297mm !important;
            max-height: 297mm !important;
            margin: 0 !important;
            box-shadow: none !important;
            border: none !important;
            transform: none !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

<div id="khsModal" class="fixed inset-0 bg-gray-900/90 hidden z-[9999] overflow-hidden backdrop-blur-sm transition-opacity flex flex-col">
   
    <div class="print-toolbar w-full bg-white border-b border-gray-200 px-3 sm:px-4 py-2 sm:py-3 flex justify-between items-center shadow-md z-[10000] flex-shrink-0">
        <div class="flex items-center gap-2 sm:gap-3">
            <div class="bg-blue-100 p-1.5 sm:p-2 rounded-lg text-blue-700">
                <i class="fas fa-file-invoice text-sm sm:text-base"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-800 text-xs sm:text-sm">Pratinjau KHS</h3>
                <p class="hidden sm:block text-xs text-gray-500">Kertas A4 (210 x 297 mm)</p>
            </div>
        </div>
       
        {{-- ZOOM KONTROL --}}
        <div class="flex gap-2 sm:gap-3 items-center">
            <div class="flex items-center gap-1 sm:gap-2 mr-1 sm:mr-2 border-r border-gray-300 pr-2 sm:pr-4">
                <button onclick="zoomOut()" class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition" title="Zoom Out">
                    <i class="fas fa-minus text-xs"></i>
                </button>
                <span id="zoomLevel" class="text-[10px] sm:text-xs font-bold text-gray-600 w-8 sm:w-10 text-center">100%</span>
                <button onclick="zoomIn()" class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition" title="Zoom In">
                    <i class="fas fa-plus text-xs"></i>
                </button>
            </div>
            <button onclick="closeModal()" class="px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-bold text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
                Tutup <span class="hidden sm:inline">(Esc)</span>
            </button>
            <button onclick="printDocument()" class="px-3 sm:px-5 py-1.5 sm:py-2 text-xs sm:text-sm font-bold text-white bg-[#004269] hover:bg-[#003355] rounded-lg shadow-lg flex items-center gap-2 transition-transform hover:scale-105">
                <i class="fas fa-print"></i> <span class="hidden sm:inline">Cetak</span>
            </button>
        </div>
    </div>

    {{-- WRAPPER UNTUK PREVIEW --}}
    <div id="printWrapper" class="flex-1 w-full overflow-auto pt-6 pb-12 flex justify-center">
       
        <div id="zoomContainer" style="transform-origin: top center; transition: transform 0.2s ease-out; padding-bottom: 50px; width: 210mm;">
            <div id="paperKHS" class="a4-container font-poppins text-black relative shadow-2xl">
               
                {{-- WATERMARK --}}
                <div class="absolute inset-0 flex items-center justify-center z-0 pointer-events-none">
                    <img src="{{ asset('/img/lp3i-putih.png') }}" class="w-[70%] h-auto object-contain opacity-15">
                </div>

                {{-- KONTEN KHS --}}
                <div class="relative z-10">
                    
                    {{-- KOP SURAT YANG LEBIH RAPI & PRESISI SEPERTI DOKUMEN RESMI --}}
                    <div style="position: relative; text-align: center; padding-bottom: 12px; min-height: 80px; display: flex; flex-direction: column; justify-content: center;">
                        {{-- Logo diposisikan absolut agar tulisan di tengah tidak tergeser --}}
                        <div style="position: absolute; left: 0; top: 50%; transform: translateY(-50%); width: 85px;">
                            <img src="{{ asset('/img/lp3i-putih.png') }}" style="width: 100%; height: auto; object-fit: contain;">
                        </div>
                        
                        {{-- Teks rata tengah dengan padding kiri-kanan agar tidak menabrak logo --}}
                        <div style="padding: 0 95px;">
                            <h1 style="font-size: 19pt; font-weight: 900; color: #004269; margin: 0 0 6px 0; letter-spacing: 0.5px;">LP3I COLLEGE KARAWANG</h1>
                            <p style="font-size: 9pt; margin: 0; line-height: 1.4; color: #1f2937; font-weight: 500;">
                                Gedung Karawang Hijau, Jl. Tarumanegara No. 4-6, Desa Purwadana,<br>
                                Kecamatan Telukjambe Timur, Kabupaten Karawang, Jawa Barat 41361<br>
                                Telp. (0267) 411286
                            </p>
                        </div>
                    </div>
                   
                    <div style="border-top: 3px solid #000; border-bottom: 1px solid #000; height: 2px; margin-bottom: 25px;"></div>
                    
                    <div style="font-size: 14pt; font-weight: 700; text-decoration: underline; text-transform: uppercase; text-align: center; margin-bottom: 5px;" class="tegak">KARTU HASIL STUDI (KHS)</div>
                    <div style="font-size: 11pt; font-weight: 600; text-align: center; margin-bottom: 20px; text-transform: uppercase;" class="tegak">TAHUN AKADEMIK 2025/2026</div>
                    
                    <table class="table-biodata" style="width: 100%; font-size: 9.5pt; margin-bottom: 20px;">
                        <tr>
                            <td class="col-label" style="width: 150px; padding: 3px 0; font-weight: 600;">NIPD</td>
                            <td class="col-separator" style="width: 15px;">:</td>
                            <td class="col-value" style="font-weight: 700;">{{ auth()->user()->mahasiswa->nipd }}</td>
                        </tr>
                        <tr>
                            <td class="col-label" style="padding: 3px 0; font-weight: 600;">Nama</td>
                            <td class="col-separator">:</td>
                            <td class="col-value" style="font-weight: 700;">{{ ucfirst(auth()->user()->mahasiswa->nama_mhs) }}</td>
                        </tr>
                        <tr>
                            <td class="col-label" style="padding: 3px 0; font-weight: 600;">Tempat, Tanggal Lahir</td>
                            <td class="col-separator">:</td>
                            <td class="col-value" style="font-weight: 700;">{{ auth()->user()->mahasiswa->tempat_lahir }} / {{ \Carbon\Carbon::parse(auth()->user()->mahasiswa->tgl_lahir)->translatedFormat('d F Y') }}</td>
                        </tr>
                        <tr>
                            <td class="col-label" style="padding: 3px 0; font-weight: 600;">Bidang Keahlian</td>
                            <td class="col-separator">:</td>
                            <td class="col-value" style="font-weight: 700;">{{ ucfirst(auth()->user()->mahasiswa->bidangKeahlian->nama_program_studi ?? '-') }}</td>
                        </tr>
                    </table>
                    
                    <table class="table-surat w-full mb-6 mt-4" style="border-collapse: collapse; width: 100%; border: 1px solid #000;">
                        <thead>
                            <tr style="border-bottom: 1px solid #000; background-color: transparent;">
                                <th style="width: 40px; border: 1px solid #000; padding: 6px; background-color: transparent;">No</th>
                                <th style="text-align: left; padding-left: 10px; border: 1px solid #000; background-color: transparent;">Materi Ajar</th>
                                <th style="width: 50px; border: 1px solid #000; background-color: transparent;">SKS</th>
                                <th style="width: 60px; border: 1px solid #000; background-color: transparent;">Huruf</th>
                                <th style="width: 60px; border: 1px solid #000; background-color: transparent;">Angka</th>
                                <th style="width: 80px; border: 1px solid #000; background-color: transparent;">Mutu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="6" style="padding: 6px 10px; font-weight: 700; background-color: transparent; text-transform: uppercase; font-size: 9pt; border: 1px solid #000;" class="tegak">
                                    Semester {{ request('semester', '1') }}
                                </td>
                            </tr>
                            @php
                                $no = 1; $totalSks = 0; $totalMutu = 0;
                            @endphp
                           
                            @foreach ($nilai as $item)
                            @php
                                $sks = $item->materiAjar->sks;
                                $huruf = $item->grade;
                                $angka = $item->bobot_ip;
                                $mutu = $sks * $angka;
                                $totalSks += $sks;
                                $totalMutu += $mutu;
                            @endphp
                            <tr>
                                <td style="text-align: center; border: 1px solid #000; padding: 4px; background-color: transparent;">{{ $no++ }}</td>
                                <td style="padding-left: 10px; border: 1px solid #000; background-color: transparent;">
                                    <div style="font-weight: 600; font-size: 9pt;">{{ $item->materiAjar->nama_mk }}</div>
                                </td>
                                <td style="text-align: center; border: 1px solid #000; background-color: transparent;">{{ $sks }}</td>
                                <td style="text-align: center; font-weight: 700; border: 1px solid #000; background-color: transparent;">{{ $huruf }}</td>
                                <td style="text-align: center; border: 1px solid #000; background-color: transparent;">{{ number_format($angka, 2) }}</td>
                                <td style="text-align: center; border: 1px solid #000; background-color: transparent;">{{ number_format($mutu, 2) }}</td>
                            </tr>
                            @endforeach
                            <tr style="font-weight: 700; background-color: transparent;">
                                <td colspan="2" style="text-align: right; padding-right: 15px; border: 1px solid #000; background-color: transparent;">TOTAL</td>
                                <td style="text-align: center; border: 1px solid #000; background-color: transparent;">{{ $totalSks }}</td>
                                <td colspan="2" style="border: 1px solid #000; background-color: transparent;"></td>
                                <td style="text-align: center; border: 1px solid #000; background-color: transparent;">{{ number_format($totalMutu, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <div style="margin-top: 20px; border: 1px solid #000; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center; background-color: transparent;">
                        <div style="font-size: 10pt;">
                            <strong>IPS (Indeks Prestasi Semester) :</strong>
                            <span style="font-size: 12pt; font-weight: 800; margin-left: 8px;">
                                {{ $totalSks > 0 ? number_format($totalMutu / $totalSks, 2) : '0.00' }}
                            </span>
                        </div>
                        <div style="font-size: 10pt;">
                            <strong>Predikat :</strong>
                            <span style="font-weight: 600; margin-left: 5px;">
                                @php
                                    $ips = $totalSks > 0 ? ($totalMutu / $totalSks) : 0;
                                    if ($ips >= 3.50) { echo 'Sangat Memuaskan'; }
                                    elseif ($ips >= 2.75) { echo 'Memuaskan'; }
                                    elseif ($ips >= 2.00) { echo 'Kurang Puas'; }
                                    elseif ($ips >= 1.00) { echo 'Tidak Puas'; }
                                    else { echo 'Ayok Tingkatkan Lagi'; }
                                @endphp
                            </span>
                        </div>
                    </div>
                    <div style="margin-top: 40px; display: flex; justify-content: flex-end; padding-right: 20px;">
                        <div style="text-align: center; min-width: 280px;">
                            <p style="margin-bottom: 60px;">Karawang, {{ now()->translatedFormat('d F Y') }}</p>
                            <p style="font-weight: 700; text-decoration: underline; font-size: 10pt; white-space: nowrap;">Eko Marmanto P.U, S.Kom.,M.Kom.,MOS. CDMP</p>
                            <p style="font-size: 9pt;">Head of Education</p>
                        </div>
                    </div>
                </div> {{-- End Relative z-10 --}}
                
                {{-- FOOTER BIRU DI BAWAH --}}
                <div style="position: absolute; bottom: 12mm; left: 5mm; right: 5mm; background-color: #1a365d; display: flex; justify-content: space-between; align-items: center; padding: 15px 25px; color: white; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important;">
                    <div style="font-size: 7.5pt; color: #94a3b8; font-weight: 400; line-height: 1.4; text-align: left;">
                        Kartu hasil studi ini sah apabila dibubuhi stempel LP3I.<br>
                        jika ada penghapusan / coretan dinyatakan tidak sah
                    </div>
                    <div style="font-size: 15pt; font-weight: 700; letter-spacing: 0.5px;">
                        #beranipunyaskill
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<script>
    let currentZoom = 1;
    function openModal() {
        document.getElementById('khsModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        const paperWidthPx = 210 * 3.7795275591;
        const screenWidth = window.innerWidth;
       
        if (screenWidth < 850) {
            currentZoom = (screenWidth - 30) / paperWidthPx;
            if (currentZoom < 0.3) currentZoom = 0.3;
        } else {
            currentZoom = 1;
        }
        updateZoom();
    }
    function closeModal() {
        document.getElementById('khsModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    function zoomIn() {
        if (currentZoom < 2.5) {
            currentZoom += 0.1;
            updateZoom();
        }
    }
    function zoomOut() {
        if (currentZoom > 0.3) {
            currentZoom -= 0.1;
            updateZoom();
        }
    }
    function updateZoom() {
        const paperContainer = document.getElementById('zoomContainer');
        const zoomLevel = document.getElementById('zoomLevel');
       
        if (paperContainer) {
            paperContainer.style.transform = `scale(${currentZoom})`;
        }
        if (zoomLevel) {
            zoomLevel.innerText = Math.round(currentZoom * 100) + '%';
        }
    }
   
    function printDocument() {
        const originalTitle = document.title;
        const studentName = "{{ ucfirst(auth()->user()->mahasiswa->nama_mhs ?? 'Mahasiswa') }}";
        const semester = "{{ request('semester', '1') }}";
       
        document.title = `Kartu Hasil Studi (KHS) ${studentName} - Semester ${semester}`;
       
        window.print();
       
        setTimeout(() => {
            document.title = originalTitle;
        }, 1000);
    }
    document.addEventListener('keydown', function(e) {
        if(e.key === "Escape") closeModal();
    });
</script>
</x-app-layout>