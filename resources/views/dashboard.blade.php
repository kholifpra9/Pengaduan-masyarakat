<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-900 dark:text-slate-100 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium
                         bg-gradient-to-r from-blue-500/15 to-amber-400/15 text-blue-700 dark:text-amber-300
                         ring-1 ring-blue-500/20 dark:ring-amber-400/20">
                Selamat datang kembali!
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Kartu ringkasan (lebih berwarna) --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                {{-- Belum Ditinjau --}}
                <a href="{{ route('pengaduans.belum') }}"
                   class="block rounded-2xl overflow-hidden shadow-sm transition hover:shadow-lg focus:outline-none focus:ring-2
                          ring-offset-2 ring-blue-400 dark:ring-blue-500">
                    <div class="h-2 bg-gradient-to-r from-blue-500 via-sky-500 to-blue-400"></div>
                    <div class="border border-blue-200/60 dark:border-blue-900/50 bg-white dark:bg-slate-800 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-600 dark:text-slate-400">Total Aduan Belum Ditinjau</p>
                                <p class="mt-1 text-3xl font-bold text-slate-900 dark:text-white">
                                    {{ $totalReports }}
                                </p>
                            </div>
                            <div class="rounded-xl p-3 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-300
                                        group-hover:translate-x-0.5 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M3 7l9-4 9 4m-9 4v10M5 8v8a2 2 0 002 2h10a2 2 0 002-2V8"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4 h-2 w-full bg-blue-100/70 dark:bg-blue-900/40 rounded-full overflow-hidden">
                            <div class="h-full w-full bg-gradient-to-r from-blue-500 to-sky-400"></div>
                        </div>
                    </div>
                </a>

                {{-- Ditinjau --}}
                <a href="{{ route('pengaduans.ditinjau') }}"
                   class="block rounded-2xl overflow-hidden shadow-sm transition hover:shadow-lg focus:outline-none focus:ring-2
                          ring-offset-2 ring-amber-400 dark:ring-amber-500">
                    <div class="h-2 bg-gradient-to-r from-amber-400 via-yellow-400 to-amber-500"></div>
                    <div class="border border-amber-200/70 dark:border-amber-900/50 bg-white dark:bg-slate-800 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-600 dark:text-slate-400">Sedang Ditinjau</p>
                                <p class="mt-1 text-3xl font-bold text-slate-900 dark:text-white">
                                    {{ $inReviewCount }}
                                </p>
                            </div>
                            <div class="rounded-xl p-3 bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4 h-2 w-full bg-amber-100/70 dark:bg-amber-900/40 rounded-full overflow-hidden">
                            <div class="h-full rounded-r-full" style="width: {{ $inReviewPct }}%;
                                      background: linear-gradient(90deg, rgb(251 191 36), rgb(245 158 11));"></div>
                        </div>
                    </div>
                </a>

                {{-- Selesai --}}
                <a href="{{ route('pengaduans.selesai') }}"
                   class="block rounded-2xl overflow-hidden shadow-sm transition hover:shadow-lg focus:outline-none focus:ring-2
                          ring-offset-2 ring-emerald-400 dark:ring-emerald-500">
                    <div class="h-2 bg-gradient-to-r from-emerald-400 via-green-500 to-emerald-500"></div>
                    <div class="border border-emerald-200/70 dark:border-emerald-900/50 bg-white dark:bg-slate-800 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-600 dark:text-slate-400">Selesai</p>
                                <p class="mt-1 text-3xl font-bold text-slate-900 dark:text-white">
                                    {{ $resolvedCount }}
                                </p>
                            </div>
                            <div class="rounded-xl p-3 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4 h-2 w-full bg-emerald-100/70 dark:bg-emerald-900/40 rounded-full overflow-hidden">
                            <div class="h-full rounded-r-full"
                                 style="width: {{ $resolvedPct }}%;
                                        background: linear-gradient(90deg, rgb(16 185 129), rgb(5 150 105));"></div>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Aduan Terbaru (lebih kontras + zebra) --}}
            <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200/70 dark:border-slate-700/60">
                <div class="px-6 pt-6">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold text-slate-900 dark:text-white">Aduan Terbaru</h3>
                        <span class="text-xs px-2 py-1 rounded-md bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 ring-1 ring-blue-600/10">
                            5 item terakhir
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto mt-4">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-slate-500 dark:text-slate-400 border-y border-slate-100 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-900/40">
                                <th class="py-3 pr-4 pl-6 sm:pl-6">#</th>
                                <th class="py-3 px-4">Judul</th>
                                <th class="py-3 px-4">Pelapor</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Dibuat</th>
                                <th class="py-3 pl-4 pr-6 sm:pr-6">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="[&>tr:nth-child(odd)]:bg-slate-50/40 dark:[&>tr:nth-child(odd)]:bg-slate-900/20">
                            @php $no = 1; @endphp
                            @forelse ($latestReports as $r)
                                @php
                                    $pill = match($r->status){
                                        'selesai'  => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300 ring-1 ring-emerald-700/20',
                                        'ditinjau' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 ring-1 ring-amber-700/20',
                                        default    => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300 ring-1 ring-blue-700/20',
                                    };
                                @endphp
                                <tr class="border-b border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-900/30 transition">
                                    <td class="py-3 pr-4 pl-6 sm:pl-6 text-slate-500 dark:text-slate-400">#{{ $no++ }}</td>
                                    <td class="py-3 px-4 font-medium text-slate-800 dark:text-slate-100">
                                        {{ $r->judul_aduan ?? '—' }}
                                    </td>
                                    <td class="py-3 px-4 text-slate-700 dark:text-slate-200">{{ $r->nama_pelapor ?? '—' }}</td>
                                    <td class="py-3 px-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs {{ $pill }}">
                                            {{ ucfirst($r->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-slate-700 dark:text-slate-200">{{ optional($r->created_at)->format('d M Y H:i') }}</td>
                                    <td class="py-3 pl-4 pr-6 sm:pr-6">
                                        @php
                                            $detailUrl = Route::has('pengaduans.show')
                                                ? route('pengaduans.show', $r->id)
                                                : (Route::has('reports.show') ? route('reports.show', $r->id) : '#');
                                        @endphp
                                        <a href="{{ $detailUrl }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs
                                                  bg-gradient-to-r from-blue-500 to-indigo-500 text-white hover:opacity-90">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-500 dark:text-slate-400">
                                        Belum ada aduan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 pb-6 pt-3">
                    <div class="rounded-xl bg-gradient-to-r from-blue-50 to-amber-50 dark:from-slate-900 dark:to-slate-900/60
                                text-[13px] text-slate-700 dark:text-slate-300 p-3 ring-1 ring-slate-200/60 dark:ring-slate-700/60">
                        Tip: klik kartu di atas untuk langsung membuka daftar pengaduan per status.
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
