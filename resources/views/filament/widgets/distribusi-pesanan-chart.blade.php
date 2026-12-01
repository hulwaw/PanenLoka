@php
    use Filament\Support\Facades\FilamentView;
@endphp

<x-filament-widgets::widget class="fi-wi-chart">
    <x-filament::section :description="$description" :heading="$heading">
        @if (!empty($filters))
            <x-slot name="headerEnd">
                <x-filament::input.wrapper
                    inline-prefix
                    wire:target="filter"
                    class="w-max sm:-my-2"
                >
                    <x-filament::input.select
                        inline-prefix
                        wire:model.live="filter"
                    >
                        @foreach ($filters as $value => $label)
                            <option value="{{ $value }}">
                                {{ $label }}
                            </option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </x-slot>
        @endif

        <div
            @if (!empty($pollingInterval))
                wire:poll.{{ $pollingInterval }}="updateChartData"
            @endif
        >
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center py-2">
                
                {{-- SISI KIRI: DIAGRAM BERBENTUK LINGKARAN (DOUGHNUT CHART) --}}
                <div class="lg:col-span-5 flex flex-col items-center justify-center">
                    <div class="relative w-full max-w-[240px] aspect-square flex items-center justify-center">
                        <div
                            @if (FilamentView::hasSpaMode())
                                x-load="visible"
                            @else
                                x-load
                            @endif
                            x-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('chart', 'filament/widgets') }}"
                            wire:ignore
                            x-data="chart({
                                cachedData: @js($cachedData),
                                options: @js($options),
                                type: @js($type),
                            })"
                            class="w-full h-full flex items-center justify-center"
                        >
                            <canvas
                                x-ref="canvas"
                                style="max-height: 240px; max-width: 240px;"
                            ></canvas>

                            <span x-ref="backgroundColorElement" class="hidden"></span>
                            <span x-ref="borderColorElement" class="hidden"></span>
                            <span x-ref="gridColorElement" class="hidden"></span>
                            <span x-ref="textColorElement" class="hidden"></span>
                        </div>

                        {{-- Teks Angka Total di Tengah Lingkaran --}}
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none select-none">
                            <span class="text-3xl font-extrabold tracking-tight text-gray-950 dark:text-white">
                                {{ $stats['total'] }}
                            </span>
                            <span class="text-[11px] font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                {{ $stats['unit_label'] }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-3 flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                        </svg>
                        <span>Sorot irisan diagram untuk rincian data</span>
                    </div>
                </div>

                {{-- SISI KANAN: PENJELASAN SINGKAT DENGAN WARNA YANG MENYESUAIKAN --}}
                <div class="lg:col-span-7 space-y-4">
                    <div class="border-b border-gray-100 dark:border-gray-800 pb-2.5">
                        <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                            {{ $stats['summary_title'] }}
                        </h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            {{ $stats['summary_description'] }}
                        </p>
                    </div>

                    {{-- List Penjelasan Setiap Status / Kategori --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach ($stats['items'] as $item)
                            <div class="p-3 rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/60 dark:bg-gray-900/40 hover:bg-gray-50 dark:hover:bg-gray-900/80 transition-all">
                                <div class="flex items-center justify-between mb-1.5">
                                    <div class="flex items-center gap-2">
                                        <span class="h-3 w-3 rounded-full flex-shrink-0 shadow-sm" style="background-color: {{ $item['color'] }};"></span>
                                        <span class="text-xs font-bold text-gray-900 dark:text-gray-100">
                                            {{ $item['label'] }}
                                        </span>
                                    </div>
                                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full" style="background-color: {{ $item['color'] }}20; color: {{ $item['color'] }};">
                                        {{ $item['count'] }} ({{ $item['percentage'] }}%)
                                    </span>
                                </div>
                                <p class="text-xs leading-relaxed text-gray-600 dark:text-gray-400 pl-5">
                                    {{ $item['keterangan'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    {{-- Kotak Info Perhatian (Jika ada aksi yang perlu ditangani admin) --}}
                    @if (!empty($stats['action_notice']))
                        <div class="flex items-start gap-2.5 p-3 rounded-xl bg-orange-500/10 border border-orange-500/25 text-orange-700 dark:text-orange-400 text-xs">
                            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                            <div>
                                <span class="font-bold">{{ $stats['action_notice']['title'] }}:</span>
                                <span>{{ $stats['action_notice']['text'] }}</span>
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
