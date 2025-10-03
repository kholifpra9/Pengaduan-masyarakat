<x-app-layout>
    @php
        $statusNorm = strtolower(trim((string) $pengaduan->status));
        $pill = match ($statusNorm) {
            'selesai'  => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300 ring-1 ring-emerald-600/20',
            'ditinjau' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 ring-1 ring-amber-600/20',
            default    => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300 ring-1 ring-blue-600/20',
        };
    @endphp

    <x-slot name="header">
        <div class="rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700">
            <div class="relative px-5 py-5 sm:px-6 bg-gradient-to-r from-blue-600 via-indigo-600 to-amber-500">
                <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_20%_20%,white,transparent_40%),radial-gradient(circle_at_80%_20%,white,transparent_40%)]"></div>
                <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="min-w-0">
                        <nav class="text-xs text-white/80" aria-label="Breadcrumb">
                            <ol class="flex items-center gap-2">
                                <li>
                                    <a href="{{ route('pengaduans.index') }}" class="hover:text-white/95 underline underline-offset-4">Pengaduan</a>
                                </li>
                                <li aria-hidden="true" class="opacity-70">/</li>
                                <li class="truncate">Detail #{{ $pengaduan->id }}</li>
                            </ol>
                        </nav>
                        <h1 class="mt-1 text-xl sm:text-2xl font-semibold text-white truncate">
                            {{ $pengaduan->judul_aduan }}
                        </h1>
                        <p class="mt-1 text-[11px] sm:text-xs text-white/80">
                            Dibuat {{ $pengaduan->created_at?->format('d M Y H:i') }}
                        </p>
                    </div>

                    <span class="shrink-0 inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[11px] font-medium
                                 bg-white/90 text-slate-800 ring-2 ring-white/40 backdrop-blur">
                        <span class="inline-block h-2 w-2 rounded-full
                            @if($statusNorm==='selesai') bg-emerald-500 @elseif($statusNorm==='ditinjau') bg-amber-500 @else bg-blue-500 @endif"></span>
                        Status: {{ ucfirst($statusNorm) }}
                    </span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-lg px-4 py-3 bg-emerald-50 text-emerald-800 border border-emerald-200
                            dark:bg-emerald-900/30 dark:text-emerald-200 dark:border-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm">
                {{-- Action bar (atas) --}}
                <div class="flex flex-wrap items-center justify-between gap-3 p-4 sm:p-5 bg-slate-50/60 dark:bg-slate-900/30 border-b border-slate-200 dark:border-slate-700">
                    <div class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-300 text-xs">
                        <svg class="w-4 h-4 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7h18M3 12h18M3 17h18"/>
                        </svg>
                        Detail Aduan
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ url()->previous() }}"
                           class="inline-flex items-center gap-2 px-3 py-2 rounded-md border border-slate-300 dark:border-slate-600
                                  text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-700 text-sm">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19l-7-7 7-7"/>
                            </svg>
                            Kembali
                        </a>

                        @if (in_array($statusNorm, ['ditinjau','selesai']))
                            <a href="{{ route('pengaduans.pdf', $pengaduan) }}"
                               class="inline-flex items-center gap-2 px-3 py-2 rounded-md
                                      bg-gradient-to-r from-emerald-500 to-green-600 text-white hover:opacity-90 text-sm">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/>
                                </svg>
                                Unduh PDF
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Body --}}
                <div class="p-4 sm:p-6 text-slate-900 dark:text-slate-100 space-y-8">
                    {{-- Info utama --}}
                    <div class="grid lg:grid-cols-2 gap-8">
                        {{-- Metadata --}}
                        <div class="rounded-xl border border-slate-200 dark:border-slate-700 p-5 bg-slate-50/40 dark:bg-slate-900/30">
                            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                                <div class="sm:col-span-2">
                                    <dt class="text-[11px] uppercase tracking-wide text-slate-500 dark:text-slate-400">Pelapor</dt>
                                    <dd class="mt-1 font-semibold">{{ $pengaduan->nama_pelapor }}</dd>
                                </div>

                                <div>
                                    <dt class="text-[11px] uppercase tracking-wide text-slate-500 dark:text-slate-400">No. Telepon</dt>
                                    <dd class="mt-1 font-medium">
                                        <a href="tel:{{ preg_replace('/\s+/', '', $pengaduan->no_telp_pelapor) }}"
                                           class="underline underline-offset-4 decoration-dotted hover:decoration-solid">
                                            {{ $pengaduan->no_telp_pelapor }}
                                        </a>
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-[11px] uppercase tracking-wide text-slate-500 dark:text-slate-400">Tanggal Kejadian</dt>
                                    <dd class="mt-1 font-medium">{{ \Carbon\Carbon::parse($pengaduan->tanggal_kejadian)->format('d M Y') }}</dd>
                                </div>

                                <div class="sm:col-span-2">
                                    <dt class="text-[11px] uppercase tracking-wide text-slate-500 dark:text-slate-400">Lokasi Kejadian</dt>
                                    <dd class="mt-1 font-medium leading-relaxed">{{ $pengaduan->lokasi_kejadian }}</dd>
                                </div>
                            </dl>
                        </div>

                        {{-- Bukti Aduan --}}
                        <div>
                            <p class="text-[11px] uppercase tracking-wide text-slate-500 dark:text-slate-400 mb-2">Bukti Aduan</p>
                            <div class="relative rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-900">
                                @if (!empty($pengaduan->bukti_aduan))
                                    <img src="{{ asset('storage/'.$pengaduan->bukti_aduan) }}"
                                         alt="Bukti Aduan #{{ $pengaduan->id }}"
                                         class="w-full h-80 object-cover">
                                    <div class="absolute top-3 left-3 inline-flex items-center gap-2 px-2.5 py-1 rounded-md
                                                bg-black/50 text-white text-[11px] backdrop-blur">
                                        Lampiran Foto
                                    </div>
                                @else
                                    <div class="h-80 flex items-center justify-center text-slate-400">
                                        Tidak ada bukti terlampir
                                    </div>
                                @endif
                            </div>
                            @if (!empty($pengaduan->bukti_aduan))
                                <div class="mt-2">
                                    <a href="{{ asset('storage/'.$pengaduan->bukti_aduan) }}" target="_blank"
                                       class="text-sm text-blue-700 hover:underline underline-offset-4">
                                        Lihat ukuran penuh
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Isi Aduan --}}
                    <div class="rounded-xl border border-slate-200 dark:border-slate-700 p-5">
                        <p class="text-[11px] uppercase tracking-wide text-slate-500 dark:text-slate-400 mb-2">Isi Aduan</p>
                        <div class="prose prose-sm dark:prose-invert max-w-none leading-relaxed">
                            {!! nl2br(e($pengaduan->isi_aduan)) !!}
                        </div>
                    </div>
                </div>

                {{-- Footer aksi --}}
                <div x-data="{ openConfirm:false }"
                     class="flex flex-wrap items-center justify-between gap-3 p-4 sm:p-5 border-t border-slate-200 dark:border-slate-700
                            bg-gradient-to-r from-amber-50 via-yellow-50 to-blue-50 dark:from-slate-900/40 dark:via-slate-900/30 dark:to-slate-900/20">

                    @if ($statusNorm === 'belum ditinjau')
                        <button type="button"
                                @click="openConfirm = true"
                                class="inline-flex items-center gap-2 px-3 py-2 rounded-md
                                       bg-amber-500 hover:bg-amber-600 text-black text-sm font-medium
                                       shadow-sm ring-1 ring-amber-600/20">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M9 12l2 2 4-4M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Konfirmasi & Unduh PDF
                        </button>

                        {{-- form submit --}}
                        <form x-ref="confirmForm" method="POST" action="{{ route('pengaduans.confirm', $pengaduan) }}" class="hidden">
                            @csrf
                            @method('PATCH')
                        </form>

                        {{-- Modal --}}
                        <div x-show="openConfirm" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4">
                            <div class="absolute inset-0 bg-black/50" @click="openConfirm=false"></div>
                            <div class="relative w-full max-w-sm rounded-xl bg-white dark:bg-slate-800 shadow-xl border border-slate-200 dark:border-slate-700">
                                <div class="p-4">
                                    <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                        Ubah status jadi <span class="text-amber-700 dark:text-amber-300">ditinjau</span>?
                                    </h3>
                                    <p class="mt-2 text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                                        Tindakan ini akan mengonfirmasi aduan dan menyiapkan file PDF laporan.
                                    </p>
                                </div>
                                <div class="px-4 pb-4 flex justify-end gap-2">
                                    <button type="button"
                                            @click="openConfirm=false"
                                            class="inline-flex items-center px-3 py-2 rounded-md border border-slate-300 dark:border-slate-600
                                                   text-sm text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-700">
                                        Batal
                                    </button>
                                    <button type="button"
                                            @click="$refs.confirmForm.submit()"
                                            class="inline-flex items-center px-3 py-2 rounded-md
                                                   bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium">
                                        Ya, Konfirmasi
                                    </button>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-xs text-slate-600 dark:text-slate-300">
                            Status saat ini: <span class="font-medium capitalize">{{ $statusNorm }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('pengaduans.pdf', $pengaduan) }}"
                               class="inline-flex items-center gap-2 px-3 py-2 rounded-md
                                      bg-emerald-600 hover:bg-emerald-700 text-white text-sm">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/>
                                </svg>
                                Unduh PDF
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- toast download (opsional) --}}
            @if (session('download_url'))
                <div class="rounded-lg px-4 py-3 bg-blue-50 text-blue-800 border border-blue-200">
                    PDF sedang disiapkan. Jika tidak otomatis, 
                    <a href="{{ session('download_url') }}" class="underline font-medium" target="_blank" download>klik untuk unduh</a>.
                </div>

                <script>
                    window.addEventListener('load', function () {
                        const url = @json(session('download_url'));
                        try {
                            const a = document.createElement('a');
                            a.href = url; a.target = '_blank'; a.rel = 'noopener'; a.download = '';
                            document.body.appendChild(a); a.click(); a.remove();
                        } catch { window.open(url, '_blank'); }
                    });
                </script>
            @endif
        </div>
    </div>

    {{-- pastikan x-cloak tersedia --}}
    @once
        <style>[x-cloak]{display:none!important}</style>
    @endonce
</x-app-layout>
