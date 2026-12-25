@extends('layouts.app')

@section('title', 'Progres Fisik & Personal Records')

@section('content')
<div class="space-y-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Progres Fisik & Rekor Angkatan (PR)</h1>
            <p class="text-slate-500 text-xs sm:text-sm">Pantau perubahan berat badan, komposisi tubuh, serta catatan rekor angkatan terberat Anda.</p>
        </div>
    </div>

    <!-- Weight Trend Chart (Full width) -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-xs">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="trending-up" class="w-5 h-5 text-green-800"></i> Grafik Perkembangan Berat Badan
            </h2>
            <span class="text-xs text-slate-500">30 Catatan Terakhir</span>
        </div>

        @if(count($chartWeights) > 0)
            <div class="h-64 sm:h-80 w-full">
                <canvas id="mainProgressChart"></canvas>
            </div>
        @else
            <div class="h-48 flex items-center justify-center text-center text-slate-400 text-xs">
                Belum ada rekaman berat badan. Silakan input data berat badan pertama Anda di bawah.
            </div>
        @endif
    </div>

    <!-- Personal Records (PR) Hall of Fame -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-xs">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="award" class="w-5 h-5 text-amber-500"></i> Personal Records (PR) Hall of Fame
                </h2>
                <p class="text-xs text-slate-500">Rekor angkatan terberat dan estimasi 1-Rep Max tertinggi Anda</p>
            </div>
        </div>

        @if($personalRecords->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-2">
                @foreach($personalRecords as $pr)
                    <div class="bg-slate-50 border border-slate-200 hover:border-green-500 rounded-2xl p-4 transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-white text-green-900 border border-slate-200">
                                {{ $pr->exercise->category->name ?? 'Latihan' }}
                            </span>
                            <span class="text-[10px] text-amber-600 font-bold flex items-center gap-1">
                                <i data-lucide="trophy" class="w-3 h-3"></i> PR
                            </span>
                        </div>

                        <h3 class="font-bold text-slate-900 text-base">
                            <a href="{{ route('exercises.show', $pr->exercise->id) }}" class="hover:text-green-800 transition-colors">
                                {{ $pr->exercise->name }}
                            </a>
                        </h3>

                        <div class="mt-3 pt-3 border-t border-slate-200 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Est. 1RM</span>
                                <span class="text-xl font-black text-green-800 font-mono">{{ $pr->max_1rm }} kg</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Beban Terbaik</span>
                                <span class="text-sm font-extrabold text-slate-900">
                                    {{ $pr->best_set->weight_kg ?? $pr->max_weight }} kg &times; {{ $pr->best_set->reps ?? 1 }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-slate-400 text-xs italic py-4">Belum ada rekor angkatan yang tercatat dari sesi latihan.</p>
        @endif
    </div>

    <!-- Two Columns: Log Measurement Form & Measurement History -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Form: Log Measurement (1 Col) -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4 h-fit shadow-xs">
            <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-4 h-4 text-green-800"></i> Catat Ukuran Hari Ini
            </h2>

            <form action="{{ route('progress.store') }}" method="POST" class="space-y-3">
                @csrf

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Tanggal</label>
                    <input type="date" name="recorded_date" required value="{{ date('Y-m-d') }}"
                           class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs text-slate-900 focus:outline-none focus:border-green-800">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Berat Badan (kg) *</label>
                    <input type="number" step="0.1" name="weight_kg" required placeholder="Contoh: 68.5"
                           class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs text-slate-900 focus:outline-none focus:border-green-800 font-bold">
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[10px] uppercase text-slate-500 mb-1">Body Fat (%)</label>
                        <input type="number" step="0.1" name="body_fat_percentage" placeholder="15.0"
                               class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:border-green-800">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase text-slate-500 mb-1">Pinggang (cm)</label>
                        <input type="number" step="0.5" name="waist_cm" placeholder="78"
                               class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:border-green-800">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[10px] uppercase text-slate-500 mb-1">Lingkar Dada (cm)</label>
                        <input type="number" step="0.5" name="chest_cm" placeholder="96"
                               class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:border-green-800">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase text-slate-500 mb-1">Lingkar Lengan (cm)</label>
                        <input type="number" step="0.5" name="arms_cm" placeholder="34"
                               class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:border-green-800">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Catatan</label>
                    <input type="text" name="notes" placeholder="Catatan kondisi fisik / pola makan..."
                           class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs text-slate-900 focus:outline-none focus:border-green-800">
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-green-800 hover:bg-green-900 text-white font-semibold text-xs transition-colors mt-2 shadow-xs">
                    Simpan Catatan
                </button>
            </form>
        </div>

        <!-- Measurement History Table (2 Cols) -->
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-6 space-y-4 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="history" class="w-4 h-4 text-blue-600"></i> Riwayat Pengukuran Fisik
            </h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-500 border-b border-slate-200">
                            <th class="py-2.5 px-3">Tanggal</th>
                            <th class="py-2.5 px-3">Berat</th>
                            <th class="py-2.5 px-3">Body Fat</th>
                            <th class="py-2.5 px-3">Lengan</th>
                            <th class="py-2.5 px-3">Catatan</th>
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($measurements as $m)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2.5 px-3 font-semibold text-slate-700">{{ \Carbon\Carbon::parse($m->recorded_date)->format('d M Y') }}</td>
                                <td class="py-2.5 px-3 font-bold text-slate-900 text-sm">{{ $m->weight_kg }} kg</td>
                                <td class="py-2.5 px-3 text-slate-500">{{ $m->body_fat_percentage ? $m->body_fat_percentage . '%' : '-' }}</td>
                                <td class="py-2.5 px-3 text-slate-500">{{ $m->arms_cm ? $m->arms_cm . ' cm' : '-' }}</td>
                                <td class="py-2.5 px-3 text-slate-500 truncate max-w-[150px]">{{ $m->notes ?? '-' }}</td>
                                <td class="py-2.5 px-3 text-right">
                                    <form action="{{ route('progress.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus catatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-400 hover:text-rose-600 transition-colors">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-400 italic">Belum ada rekaman fisik</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $measurements->links() }}
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('mainProgressChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: [
                        {
                            label: 'Berat Badan (kg)',
                            data: {!! json_encode($chartWeights) !!},
                            borderColor: '#166534',
                            backgroundColor: 'rgba(22, 101, 52, 0.12)',
                            fill: true,
                            tension: 0.35,
                            pointRadius: 5,
                            pointBackgroundColor: '#166534',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            yAxisID: 'y'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: { color: 'rgba(15, 23, 42, 0.06)' },
                            ticks: { color: '#64748b' }
                        },
                        y: {
                            grid: { color: 'rgba(15, 23, 42, 0.06)' },
                            ticks: { color: '#64748b' }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
