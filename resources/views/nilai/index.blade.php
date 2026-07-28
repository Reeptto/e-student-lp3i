<x-app-layout>
<style>
    /* Print Specific Styles - Memastikan hanya area kertas yang tercetak */
    @media print {
        body * {
            visibility: hidden;
        }
        #printArea, #printArea * {
            visibility: visible;
        }
        #printArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            transform: none !important; /* Reset zoom saat print */
        }
        .no-print {
            display: none !important;
        }
        @page {
            size: A4;
            margin: 15mm;
        }
    }
    
    /* Scrollbar minimalis untuk area zoom dan dropdown */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 20px;
    }
</style>

<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 no-print" 
     x-data="{ 
        activeTab: 'komponen', 
        isModalOpen: false,
        scale: window.innerWidth < 640 ? 0.45 : (window.innerWidth < 1024 ? 0.7 : 1),
        zoomIn() { if(this.scale < 1.5) this.scale += 0.1 },
        zoomOut() { if(this.scale > 0.3) this.scale -= 0.1 }
     }">
    
    {{-- HEADER & FILTER --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-end md:justify-between gap-6 relative z-20">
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
        
        <form method="GET" class="flex-shrink-0 w-full md:w-auto" x-ref="semForm">
            <div class="bg-white px-4 py-3 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between md:justify-start gap-4 transition-all hover:shadow-md">
                <div class="flex items-center gap-3 w-full">
                    <div class="bg-slate-50 w-10 h-10 rounded-full flex items-center justify-center text-slate-400 border border-slate-100 flex-shrink-0">
                        <i class="fas fa-filter text-sm"></i>
                    </div>
                    
                    {{-- CUSTOM DROPDOWN MODERN ALPINE.JS --}}
                    <div class="flex flex-col relative w-full sm:w-48" 
                         x-data="{ openDropdown: false, selectedSem: '{{ request('semester') ?: '' }}' }" 
                         @click.away="openDropdown = false">
                        <label class="text-[0.65rem] font-bold text-slate-400 uppercase tracking-widest mb-1">Filter Semester</label>
                        
                        <div @click="openDropdown = !openDropdown" 
                             class="cursor-pointer flex items-center justify-between bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-lg px-3 py-1.5 transition-all w-full">
                            <span class="text-sm font-bold text-slate-700 truncate" 
                                  x-text="selectedSem ? 'Semester ' + selectedSem : '-- Semua Semester --'"></span>
                            <i class="fas fa-chevron-down text-xs text-slate-400 transition-transform duration-200" 
                               :class="openDropdown ? 'rotate-180' : ''"></i>
                        </div>
                        
                        <!-- Dropdown Menu -->
                        <div x-show="openDropdown" 
                             style="display: none;"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                             class="absolute top-[calc(100%+0.5rem)] left-0 w-full bg-white rounded-xl shadow-xl border border-slate-100 overflow-hidden z-50">
                            <div class="py-1.5 max-h-60 overflow-y-auto custom-scrollbar">
                                <div @click="selectedSem = ''; $refs.semForm.submit()" 
                                     class="px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 cursor-pointer transition-colors flex items-center justify-between"
                                     :class="selectedSem === '' ? 'font-bold text-[#009DA5] bg-[#009DA5]/5' : ''">
                                    <span>-- Semua Semester --</span>
                                    <i x-show="selectedSem === ''" class="fas fa-check text-[#009DA5] text-xs"></i>
                                </div>
                                @for ($i = 1; $i <= 8; $i++)
                                    <div @click="selectedSem = '{{ $i }}'; $refs.semForm.submit()" 
                                         class="px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 cursor-pointer transition-colors flex items-center justify-between"
                                         :class="selectedSem === '{{ $i }}' ? 'font-bold text-[#009DA5] bg-[#009DA5]/5' : ''">
                                        <span>Semester {{ $i }}</span>
                                        <i x-show="selectedSem === '{{ $i }}'" class="fas fa-check text-[#009DA5] text-xs"></i>
                                    </div>
                                @endfor
                            </div>
                        </div>
                        <input type="hidden" name="semester" :value="selectedSem">
                    </div>
                    {{-- END CUSTOM DROPDOWN --}}

                </div>
            </div>
        </form>
    </div>

    {{-- TABS NAVIGATION --}}
    <div class="mb-6 flex gap-2 overflow-x-auto whitespace-nowrap pb-2 custom-scrollbar relative z-10">
        <button @click="activeTab = 'komponen'" 
                :class="activeTab === 'komponen' ? 'bg-[#004269] text-white shadow-md' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200'"
                class="px-5 py-2.5 rounded-xl font-semibold text-sm transition-all duration-200 flex items-center gap-2">
            <i class="fas fa-list-ul"></i> Detail Komponen
        </button>
        <button @click="isModalOpen = true; document.body.style.overflow = 'hidden'" 
                class="bg-white text-slate-600 hover:bg-slate-50 border border-slate-200 px-5 py-2.5 rounded-xl font-semibold text-sm transition-all duration-200 flex items-center gap-2 shadow-sm">
            <i class="fas fa-file-invoice text-[#009DA5]"></i> Cetak / Pratinjau KHS
        </button>
    </div>

    {{-- TAB 1: DETAIL KOMPONEN (WEB VIEW) --}}
    <div x-show="activeTab === 'komponen'"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="space-y-4 relative z-0">
       
        @forelse ($nilai as $item)
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300" x-data="{ expanded: false }">
            <div @click="expanded = !expanded" class="p-4 sm:p-5 cursor-pointer flex justify-between items-center group gap-3 sm:gap-4">
                <div class="flex items-center gap-4 flex-1 min-w-0">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 flex-shrink-0 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-[#004269] font-black text-xl group-hover:bg-[#009DA5] group-hover:text-white transition-colors duration-300">
                        {{ substr($item->materiAjar->nama_mk, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-sm sm:text-lg font-bold text-slate-800 truncate">{{ $item->materiAjar->nama_mk }}</h3>
                        <div class="flex items-center gap-2 text-xs font-semibold text-slate-400 mt-1">
                            <span class="bg-slate-100 px-2 py-0.5 rounded-md text-slate-500">SKS: {{ $item->materiAjar->sks }}</span>
                            <span class="hidden sm:inline">•</span>
                            <span class="hidden sm:inline">Semester {{ $item->materiAjar->semester }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-4 flex-shrink-0">
                    <div class="text-right">
                        <span class="block text-[0.65rem] font-bold text-slate-400 uppercase tracking-wider mb-1">Nilai Akhir</span>
                        <div class="flex items-center gap-2 justify-end">
                            <span class="text-xl sm:text-2xl font-black text-slate-800">{{ $item->nilai_akhir }}</span>
                            @php
                                $g = ucfirst($item->grade);
                                $gradeColor = str_starts_with($g, 'A') ? 'text-emerald-700 bg-emerald-100 border-emerald-200' : (str_starts_with($g, 'B') ? 'text-blue-700 bg-blue-100 border-blue-200' : (str_starts_with($g, 'C') ? 'text-amber-700 bg-amber-100 border-amber-200' : 'text-rose-700 bg-rose-100 border-rose-200'));
                            @endphp
                            <span class="px-2 py-0.5 rounded-md text-xs sm:text-sm font-black border {{ $gradeColor }}">
                                {{ $item->grade }}
                            </span>
                        </div>
                    </div>
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 bg-slate-50 group-hover:bg-slate-100 transition-colors">
                        <svg :class="expanded ? 'rotate-180' : ''" class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>
            
            <div x-show="expanded" x-collapse class="border-t border-slate-100 bg-slate-50/50 p-4 sm:p-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 mb-4 sm:mb-6">
                    <div class="bg-white p-3 rounded-xl border border-slate-200 flex flex-col items-center">
                        <span class="text-[0.65rem] text-slate-400 font-bold uppercase tracking-wider mb-1">Kehadiran</span>
                        <span class="text-lg font-black text-slate-700">{{ $item->nilai_kehadiran ?? '-' }}</span>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-slate-200 flex flex-col items-center">
                        <span class="text-[0.65rem] text-slate-400 font-bold uppercase tracking-wider mb-1">Attitude</span>
                        <span class="text-lg font-black text-slate-700">{{ $item->nilai_sikap ?? '-' }}</span>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-slate-200 flex flex-col items-center">
                        <span class="text-[0.65rem] text-slate-400 font-bold uppercase tracking-wider mb-1">Tugas</span>
                        <span class="text-lg font-black text-slate-700">{{ $item->nilai_tugas ?? '-' }}</span>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-slate-200 flex flex-col items-center">
                        <span class="text-[0.65rem] text-slate-400 font-bold uppercase tracking-wider mb-1">Formative</span>
                        <span class="text-lg font-black text-slate-700">{{ $item->nilai_formative ?? '-' }}</span>
                    </div>
                </div>
               
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                    <div class="bg-white p-4 rounded-xl border border-slate-200 flex justify-between items-center shadow-sm relative overflow-hidden">
                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-[#009DA5]"></div>
                        <span class="text-sm font-bold text-slate-500 uppercase">Nilai UTS</span>
                        <span class="text-2xl font-black text-slate-800">{{ $item->nilai_uts ?? '-' }}</span>
                    </div>
                    <div class="bg-white p-4 rounded-xl border border-slate-200 flex justify-between items-center shadow-sm relative overflow-hidden">
                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-[#f15b67]"></div>
                        <span class="text-sm font-bold text-slate-500 uppercase">Nilai UAS</span>
                        <span class="text-2xl font-black text-slate-800">{{ $item->nilai_uas ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white p-12 rounded-2xl border border-slate-200 text-center shadow-sm">
            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-folder-open text-2xl text-slate-300"></i>
            </div>
            <p class="text-slate-500 font-medium">Belum ada data nilai untuk semester yang dipilih.</p>
        </div>
        @endforelse
    </div>

    {{-- MODAL KHS (KARTU HASIL STUDI) --}}
    <div x-show="isModalOpen" 
         style="display: none;"
         class="fixed inset-0 z-[9999] bg-slate-900/80 backdrop-blur-sm flex flex-col transition-opacity">
       
        {{-- TOOLBAR CONTROL UI --}}
        <div class="no-print w-full bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 py-3 flex flex-wrap justify-between items-center shadow-sm gap-3 z-50 sticky top-0">
            <div class="flex items-center gap-3">
                <div class="bg-blue-50 text-blue-600 p-2 rounded-lg">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-sm">Pratinjau KHS Formal</h3>
                    <p class="text-xs text-slate-500 hidden sm:block">Gunakan zoom untuk melihat detail di HP</p>
                </div>
            </div>

            {{-- Zoom Controls & Actions --}}
            <div class="flex items-center gap-2 sm:gap-4 w-full sm:w-auto justify-between sm:justify-end">
                <div class="flex items-center bg-slate-100 rounded-lg p-1 border border-slate-200">
                    <button @click="zoomOut()" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-white rounded shadow-sm transition-all" title="Zoom Out">
                        <i class="fas fa-minus text-xs"></i>
                    </button>
                    <span class="text-xs font-bold text-slate-700 w-12 text-center" x-text="Math.round(scale * 100) + '%'"></span>
                    <button @click="zoomIn()" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-white rounded shadow-sm transition-all" title="Zoom In">
                        <i class="fas fa-plus text-xs"></i>
                    </button>
                </div>

                <div class="flex gap-2">
                    <button @click="isModalOpen = false; document.body.style.overflow = 'auto'" class="px-4 py-2 text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">
                        Tutup
                    </button>
                    <button onclick="window.print()" class="px-4 py-2 text-sm font-bold text-white bg-[#004269] hover:bg-[#003355] rounded-lg shadow-md flex items-center gap-2 transition-all">
                        <i class="fas fa-print"></i> <span class="hidden sm:inline">Cetak Dokumen</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- AREA SCROLL & ZOOM UNTUK KERTAS --}}
        <div class="flex-1 overflow-auto custom-scrollbar flex justify-center items-start pt-8 pb-16 px-4">
            
            {{-- KERTAS A4 FORMAL (TIDAK BOLEH ADA FONT LAIN SELAIN ARIAL 12) --}}
            <div id="printArea" 
                 class="bg-white shadow-2xl relative transition-transform duration-200 ease-out origin-top"
                 :style="`transform: scale(${scale}); width: 210mm; min-height: 297mm; padding: 20mm; font-family: Arial, Helvetica, sans-serif; font-size: 12pt; color: #000; box-sizing: border-box;`">
               
                <!-- Watermark Halus -->
                <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; z-index: 0; pointer-events: none;">
                    <img src="{{ asset('/img/lp3i-putih.png') }}" style="width: 60%; height: auto; object-fit: contain; opacity: 0.08;">
                </div>
                
                <div style="position: relative; z-index: 10;">
                    
                    <!-- WRAPPER HEADER KHS BIKIN RAPIH SEPERTI DIMINTA -->
                    <div class="khs-header-section" style="margin-bottom: 25px;">
                        <!-- Kop Surat Resmi -->
                        <table style="width: 100%; border-collapse: collapse; margin-bottom: 5px;">
                            <tr>
                                <td style="width: 100px; vertical-align: middle; padding: 0;">
                                    <img src="{{ asset('/img/lp3i-putih.png') }}" style="width: 90px; height: auto;">
                                </td>
                                <td style="text-align: center; vertical-align: middle; padding: 0;">
                                    <div style="font-size: 18pt; font-weight: bold; color: #000; margin-bottom: 5px; letter-spacing: 1px;">LP3I COLLEGE KARAWANG</div>
                                    <div style="font-size: 10pt; line-height: 1.3;">
                                        Gedung Karawang Hijau, Jl. Tarumanegara No. 4-6, Desa Purwadana,<br>
                                        Kecamatan Telukjambe Timur, Kabupaten Karawang, Jawa Barat 41361<br>
                                        Telp (0267) 411286
                                    </div>
                                </td>
                                <td style="width: 100px;"></td>
                            </tr>
                        </table>
                        
                        <!-- Garis Ganda Kop Surat -->
                        <div style="border-top: 3px solid #000; border-bottom: 1px solid #000; height: 2px; margin-bottom: 20px;"></div>
                        
                        <!-- Judul Dokumen -->
                        <div style="text-align: center; margin-bottom: 25px;">
                            <div style="font-size: 14pt; font-weight: bold; text-decoration: underline; margin-bottom: 3px;">KARTU HASIL STUDI (KHS)</div>
                            <div style="font-size: 12pt; font-weight: bold;">TAHUN AKADEMIK 2025/2026</div>
                        </div>

                        <!-- Biodata Mahasiswa (Tanggal Lahir diubah format locale id) -->
                        <table style="width: 100%; font-size: 12pt; border-collapse: collapse;">
                            <tr>
                                <td style="width: 180px; padding: 4px 0; vertical-align: top;">NIPD</td>
                                <td style="width: 20px; padding: 4px 0; vertical-align: top;">:</td>
                                <td style="padding: 4px 0; font-weight: bold;">{{ auth()->user()->mahasiswa->nipd }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 4px 0; vertical-align: top;">Nama Mahasiswa</td>
                                <td style="padding: 4px 0; vertical-align: top;">:</td>
                                <td style="padding: 4px 0; font-weight: bold;">{{ ucwords(strtolower(auth()->user()->mahasiswa->nama_mhs)) }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 4px 0; vertical-align: top;">Tempat, Tanggal Lahir</td>
                                <td style="padding: 4px 0; vertical-align: top;">:</td>
                                <td style="padding: 4px 0;">{{ ucwords(strtolower(auth()->user()->mahasiswa->tempat_lahir)) }}, {{ \Carbon\Carbon::parse(auth()->user()->mahasiswa->tgl_lahir)->locale('id')->translatedFormat('d F Y') }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 4px 0; vertical-align: top;">Program Studi</td>
                                <td style="padding: 4px 0; vertical-align: top;">:</td>
                                <td style="padding: 4px 0;">{{ ucwords(strtolower(auth()->user()->mahasiswa->bidangKeahlian->nama_program_studi ?? '-')) }}</td>
                            </tr>
                        </table>
                    </div>
                    <!-- END WRAPPER HEADER -->

                    <!-- Tabel Nilai Bersih & Formal -->
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 12pt;">
                        <thead>
                            <tr>
                                <th style="border: 1px solid #000; padding: 8px; width: 40px; text-align: center; background-color: #f3f4f6;">No</th>
                                <th style="border: 1px solid #000; padding: 8px; text-align: center; background-color: #f3f4f6;">Mata Kuliah</th>
                                <th style="border: 1px solid #000; padding: 8px; width: 60px; text-align: center; background-color: #f3f4f6;">SKS</th>
                                <th style="border: 1px solid #000; padding: 8px; width: 70px; text-align: center; background-color: #f3f4f6;">Huruf</th>
                                <th style="border: 1px solid #000; padding: 8px; width: 70px; text-align: center; background-color: #f3f4f6;">Angka</th>
                                <th style="border: 1px solid #000; padding: 8px; width: 80px; text-align: center; background-color: #f3f4f6;">Mutu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="6" style="border: 1px solid #000; padding: 8px 10px; font-weight: bold; background-color: #fafafa;">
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
                                <td style="border: 1px solid #000; padding: 8px; text-align: center;">{{ $no++ }}</td>
                                <td style="border: 1px solid #000; padding: 8px;">{{ $item->materiAjar->nama_mk }}</td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: center;">{{ $sks }}</td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">{{ $huruf }}</td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: center;">{{ number_format($angka, 2) }}</td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: center;">{{ number_format($mutu, 2) }}</td>
                            </tr>
                            @endforeach
                            
                            <!-- Row Total -->
                            <tr>
                                <td colspan="2" style="border: 1px solid #000; padding: 8px 15px; text-align: right; font-weight: bold;">TOTAL</td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">{{ $totalSks }}</td>
                                <td colspan="2" style="border: 1px solid #000; padding: 8px; background-color: #f9f9f9;"></td>
                                <td style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">{{ number_format($totalMutu, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Box Rekapitulasi -->
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 40px;">
                        <tr>
                            <td style="border: 1px solid #000; padding: 12px 15px; width: 50%;">
                                <span style="display: inline-block; width: 230px;">Indeks Prestasi Semester (IPS)</span>
                                <strong>: {{ $totalSks > 0 ? number_format($totalMutu / $totalSks, 2) : '0.00' }}</strong>
                            </td>
                            <td style="border: 1px solid #000; padding: 12px 15px; width: 50%;">
                                <span style="display: inline-block; width: 100px;">Predikat</span>
                                <strong>: 
                                    @php
                                        $ips = $totalSks > 0 ? ($totalMutu / $totalSks) : 0;
                                        if ($ips >= 3.50) { echo 'Sangat Memuaskan'; }
                                        elseif ($ips >= 2.75) { echo 'Memuaskan'; }
                                        elseif ($ips >= 2.00) { echo 'Kurang Puas'; }
                                        elseif ($ips >= 1.00) { echo 'Tidak Puas'; }
                                        else { echo 'Tingkatkan Kembali'; }
                                    @endphp
                                </strong>
                            </td>
                        </tr>
                    </table>

                    <!-- Tanda Tangan (Tanggal Cetak diubah format locale id) -->
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="width: 60%;"></td>
                            <td style="width: 40%; text-align: center;">
                                <div style="margin-bottom: 80px;">
                                    Karawang, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}<br>
                                    Head of Education
                                </div>
                                <!-- NAMA EKO DIPAKSA SATU BARIS PAKAI white-space: nowrap -->
                                <div style="font-weight: bold; text-decoration: underline; white-space: nowrap;">Eko Marmanto P.U, S.Kom.,M.Kom.,MOS. CDMP</div>
                            </td>
                        </tr>
                    </table>
                </div> {{-- End Relative z-10 --}}
            </div>
        </div>
    </div>
</div>
</x-app-layout>