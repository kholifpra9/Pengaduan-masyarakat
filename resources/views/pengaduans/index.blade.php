<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-slate-900 dark:text-slate-100 leading-tight">
                    Pengaduan {{ $status ? '— ' . ucfirst($status) : '' }}
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Kelola dan pantau progres pengaduan masyarakat.</p>
            </div>

            {{-- Tabs status cepat --}}
            <div class="inline-flex rounded-lg overflow-hidden ring-1 ring-slate-200 dark:ring-slate-700">
                <a href="{{ route('pengaduans.index') }}"
                   class="px-3 py-1.5 text-xs sm:text-sm font-medium
                          {{ request()->routeIs('pengaduans.index') ? 'bg-blue-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700' }}">
                    Semua
                </a>
                <a href="{{ route('pengaduans.belum') }}"
                   class="px-3 py-1.5 text-xs sm:text-sm font-medium
                          {{ request()->routeIs('pengaduans.belum') ? 'bg-blue-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700' }}">
                    Belum Ditinjau
                </a>
                <a href="{{ route('pengaduans.ditinjau') }}"
                   class="px-3 py-1.5 text-xs sm:text-sm font-medium
                          {{ request()->routeIs('pengaduans.ditinjau') ? 'bg-amber-500 text-white' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700' }}">
                    Ditinjau
                </a>
                <a href="{{ route('pengaduans.selesai') }}"
                   class="px-3 py-1.5 text-xs sm:text-sm font-medium
                          {{ request()->routeIs('pengaduans.selesai') ? 'bg-emerald-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700' }}">
                    Selesai
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm">
                {{-- Header tabel berwarna --}}
                <div class="px-6 py-4 bg-gradient-to-r from-blue-50 via-indigo-50 to-amber-50 dark:from-slate-900 dark:via-slate-900/60 dark:to-slate-900/40
                            border-b border-slate-200/70 dark:border-slate-700/70">
                    <div class="flex items-center justify-between gap-3">
                        <div class="inline-flex items-center gap-2">
                            <span class="inline-flex h-2.5 w-2.5 rounded-full bg-blue-500 ring-4 ring-blue-500/10"></span>
                            <span class="text-sm font-medium text-slate-800 dark:text-slate-100">Daftar Pengaduan</span>
                        </div>
                        @isset($status)
                            <span class="text-xs px-2 py-1 rounded-md bg-white/70 dark:bg-slate-900/50 ring-1 ring-slate-200 dark:ring-slate-700 text-slate-600 dark:text-slate-300">
                                Status: <strong>{{ ucfirst($status) }}</strong>
                            </span>
                        @endisset
                    </div>
                </div>

                {{-- Filter bar --}}
                <form method="GET" action="{{ url()->current() }}" class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-white/60 dark:bg-slate-800/60">
                    <div class="grid md:grid-cols-5 gap-3">
                        {{-- Tanggal dari --}}
                        <div>
                            <label class="block text-xs text-slate-500 dark:text-slate-400 mb-1">Dari Tanggal</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}"
                                class="w-full rounded-md border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                        </div>

                        {{-- Tanggal sampai --}}
                        <div>
                            <label class="block text-xs text-slate-500 dark:text-slate-400 mb-1">Sampai Tanggal</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}"
                                class="w-full rounded-md border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                        </div>

                        {{-- Pencarian bebas --}}
                        <div class="md:col-span-2">
                            <label class="block text-xs text-slate-500 dark:text-slate-400 mb-1">Cari (judul / pelapor)</label>
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci…"
                                class="w-full rounded-md border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm">
                        </div>

                        {{-- Tombol --}}
                        <div class="flex items-end gap-2">
                            <button type="submit"
                                    class="inline-flex items-center justify-center px-3 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm w-full md:w-auto">
                                Terapkan
                            </button>

                            @if(request()->hasAny(['q','date_from','date_to']) && (request('q') || request('date_from') || request('date_to')))
                                <a href="{{ route(\Illuminate\Support\Facades\Route::currentRouteName(), array_filter([
                                        // pertahankan parameter "status" untuk route umum; untuk route khusus status tidak perlu
                                        'status' => $status ?? null,
                                    ])) }}"
                                class="inline-flex items-center justify-center px-3 py-2 rounded-md border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 text-sm w-full md:w-auto">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>

                <div class="p-0">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-slate-500 dark:text-slate-400 bg-slate-50/70 dark:bg-slate-900/30
                                           border-y border-slate-100 dark:border-slate-700">
                                    <th class="py-3 px-4">Judul</th>
                                    <th class="py-3 px-4">Pelapor</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4">Dibuat</th>
                                    <th class="py-3 px-4">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="[&>tr:nth-child(odd)]:bg-slate-50/40 dark:[&>tr:nth-child(odd)]:bg-slate-900/20">
                                @forelse ($pengaduans as $p)
                                    @php
                                        $pill = match($p->status){
                                            'selesai'  => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300 ring-1 ring-emerald-700/20',
                                            'ditinjau' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 ring-1 ring-amber-700/20',
                                            default    => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300 ring-1 ring-blue-700/20',
                                        };
                                    @endphp
                                    <tr class="border-b border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-900/40 transition">
                                        <td class="py-3 px-4 font-medium text-slate-800 dark:text-slate-100">
                                            <div class="flex items-center gap-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                          d="M3 7h18M3 12h18M3 17h18"/>
                                                </svg>
                                                <span class="line-clamp-1">{{ $p->judul_aduan }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4 text-slate-700 dark:text-slate-200">{{ $p->nama_pelapor }}</td>
                                        <td class="py-3 px-4">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] {{ $pill }}">
                                                {{ ucfirst($p->status) }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-slate-700 dark:text-slate-200">{{ $p->created_at?->format('d M Y H:i') }}</td>
                                        <td class="py-3 px-4">
                                            @if ($p->status === 'belum ditinjau')
                                                <a href="{{ route('pengaduans.show', $p) }}"
                                                   class="inline-flex items-center gap-2 px-3 py-1.5 text-xs rounded-md
                                                          bg-gradient-to-r from-blue-500 to-sky-500 text-white hover:opacity-90">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                    Tinjau
                                                </a>
                                            @else
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <a href="{{ route('pengaduans.show', $p) }}"
                                                       class="inline-flex items-center gap-2 px-3 py-1.5 text-xs rounded-md
                                                              border border-slate-300 text-slate-700 hover:bg-slate-50 dark:hover:bg-slate-900/30 dark:text-slate-200">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                        </svg>
                                                        Lihat
                                                    </a>
                                                    <a href="{{ route('pengaduans.pdf', $p) }}"
                                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs rounded-md
                                                              bg-gradient-to-r from-emerald-500 to-green-600 text-white hover:opacity-90">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                                  d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/>
                                                        </svg>
                                                        Unduh PDF
                                                    </a>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-slate-500 dark:text-slate-400">
                                            Belum ada data.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700">
                        {{ $pengaduans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
