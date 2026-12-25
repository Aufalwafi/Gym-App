@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Top Hero Banner / Greeting & Level Progress -->
    <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 shadow-xs space-y-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-green-100/70 border border-green-300 text-green-900 text-xs font-semibold">
                        Target: {{ ucfirst($user->fitness_goal ?? 'Maintenance') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-amber-50 border border-amber-200 text-amber-700 text-xs font-semibold">
                        <i data-lucide="trophy" class="w-3.5 h-3.5"></i> Level {{ $xpData['level'] }} &bull; {{ $xpData['rank_title'] }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md {{ $xpData['current_streak'] > 0 ? 'bg-orange-50 border-orange-200 text-orange-700' : 'bg-slate-100 border-slate-200 text-slate-600' }} border text-xs font-semibold">
                        <i data-lucide="flame" class="w-3.5 h-3.5"></i> {{ $xpData['current_streak'] }} Hari Beruntun
                    </span>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                    Halo, <span class="text-green-800">{{ $user->name }}</span>
                </h1>
                <p class="text-slate-500 text-sm mt-1">
                    Total latihan minggu ini: <span class="font-semibold text-slate-800">{{ $thisWeekCount }} sesi</span>
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('workouts.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-green-800 hover:bg-green-900 text-white font-semibold text-sm transition-colors shadow-xs">
                    <i data-lucide="plus" class="w-4 h-4"></i> Mulai Latihan
                </a>
            </div>
        </div>

        <!-- XP Progress Bar & Daily Routine Status -->
        <div class="pt-4 border-t border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                    <span>Progres Level {{ $xpData['level'] }} ke Level {{ $xpData['level'] + 1 }}</span>
                    <span class="text-slate-400">&bull;</span>
                    <span class="text-green-800 font-bold">{{ number_format($xpData['total_xp'], 0, ',', '.') }} Total XP</span>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    @if($xpData['worked_out_today'])
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-green-100/70 text-green-900 border border-green-300 font-semibold">
                            <i data-lucide="check-circle" class="w-3.5 h-3.5"></i> Target Harian Selesai
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-slate-100 text-slate-600 border border-slate-200 font-medium">
                            <i data-lucide="clock" class="w-3.5 h-3.5"></i> Latihan hari ini untuk +150 XP
                        </span>
                    @endif
                    <span class="font-mono font-semibold text-slate-500">
                        {{ $xpData['current_level_xp'] }} / {{ $xpData['next_level_xp'] }} XP
                    </span>
                </div>
            </div>
            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden border border-slate-200">
                <div class="h-full bg-green-800 rounded-full transition-all duration-500" style="width: {{ $xpData['progress_percent'] }}%"></div>
            </div>
        </div>
    </div>

    <!-- 4 Stats Cards Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- 1. Sesi Selesai -->
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-xs">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Sesi Latihan</span>
                <div class="w-8 h-8 rounded-lg bg-green-100/70 text-green-800 flex items-center justify-center">
                    <i data-lucide="flame" class="w-4 h-4"></i>
                </div>
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $totalWorkouts }}</p>
                <p class="text-xs text-slate-500 mt-1"><span class="text-green-800 font-semibold">+{{ $thisMonthWorkouts }}</span> bulan ini</p>
            </div>
        </div>

        <!-- 2. Total Volume -->
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-xs">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Total Beban</span>
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="dumbbell" class="w-4 h-4"></i>
                </div>
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ number_format($totalVolume, 0, ',', '.') }} <span class="text-sm font-semibold text-slate-400">kg</span></p>
                <p class="text-xs text-slate-500 mt-1">Volume angkatan kumulatif</p>
            </div>
        </div>

        <!-- 3. Berat Badan & BMI -->
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-xs">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Berat Badan</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="scale" class="w-4 h-4"></i>
                </div>
            </div>
            <div>
                <div class="flex items-baseline gap-2 flex-wrap">
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $bmiData['weight'] ?? ($user->target_weight_kg ?? '-') }} <span class="text-sm font-semibold text-slate-400">kg</span></p>
                    @if($bmiData)
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200">
                            BMI {{ $bmiData['score'] }} ({{ $bmiData['category'] }})
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1">Tinggi: {{ $user->height_cm ?? '-' }} cm</p>
            </div>
        </div>

        <!-- 4. Target Kalori & Protein -->
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-xs">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Target Nutrisi</span>
                <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                    <i data-lucide="utensils" class="w-4 h-4"></i>
                </div>
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $user->daily_calorie_target ?? ($tdeeData['target_calories'] ?? 2400) }} <span class="text-sm font-semibold text-slate-400">kcal</span></p>
                <p class="text-xs text-slate-500 mt-1">Protein: <span class="text-purple-600 font-semibold">{{ $user->daily_protein_target ?? ($tdeeData['protein_grams'] ?? 140) }}g</span> / hari</p>
            </div>
        </div>
    </div>

    <!-- Quick Start Workout Template Cards -->
    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="zap" class="w-5 h-5 text-amber-500"></i> Mulai Cepat dari Program
                </h2>
                <p class="text-xs text-slate-500">Pilih template latihan untuk otomatis mengisi daftar gerakan</p>
            </div>
            <a href="{{ route('routines.index') }}" class="text-xs font-semibold text-green-800 hover:text-green-900 flex items-center gap-1">
                Lihat Semua <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @forelse($quickRoutines as $routine)
                <div class="bg-slate-50 border border-slate-200 hover:border-green-500 rounded-xl p-4 transition-colors group flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-white text-slate-700 border border-slate-200">
                                {{ $routine->target_split ?? 'Program' }}
                            </span>
                            <span class="text-xs text-slate-500 flex items-center gap-1">
                                <i data-lucide="list" class="w-3.5 h-3.5"></i> {{ $routine->routine_exercises_count }} Gerakan
                            </span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base group-hover:text-green-800 transition-colors">
                            {{ $routine->name }}
                        </h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">
                            {{ $routine->description ?? 'Jadwal latihan terstruktur.' }}
                        </p>
                    </div>

                    <a href="{{ route('workouts.create', ['routine_id' => $routine->id]) }}" class="mt-4 w-full py-2 px-3 rounded-lg bg-white border border-slate-200 hover:bg-green-800 hover:border-green-800 hover:text-white text-slate-700 font-semibold text-xs flex items-center justify-center gap-1.5 transition-colors shadow-2xs">
                        <i data-lucide="play" class="w-3.5 h-3.5 fill-current"></i> Mulai Sesi Ini
                    </a>
                </div>
            @empty
                <div class="col-span-3 text-center py-6 text-slate-500 text-sm">
                    Belum ada program latihan. <a href="{{ route('routines.create') }}" class="text-green-800 font-semibold underline">Buat program pertama Anda</a>.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Two Columns: Weight Trend Chart & Recent Workouts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Weight Trend Chart (1 Col) -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 flex flex-col justify-between shadow-xs">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <i data-lucide="trending-up" class="w-5 h-5 text-green-800"></i> Tren Berat Badan
                    </h2>
                    <a href="{{ route('progress.index') }}" class="text-xs font-semibold text-green-800 hover:text-green-900">
                        Detail
                    </a>
                </div>

                @if(count($chartWeights) > 0)
                    <div class="h-48 w-full">
                        <canvas id="weightMiniChart"></canvas>
                    </div>
                @else
                    <div class="h-48 flex items-center justify-center text-center text-slate-400 text-xs">
                        Belum ada rekaman berat badan.<br>
                        <a href="{{ route('progress.index') }}" class="text-green-800 font-semibold underline mt-1 block">Catat berat badan sekarang</a>
                    </div>
                @endif
            </div>

            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">Target Berat:</span>
                <span class="font-bold text-slate-900">{{ $user->target_weight_kg ?? '-' }} kg</span>
            </div>
        </div>

        <!-- Recent Workout Logs (2 Cols) -->
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="history" class="w-5 h-5 text-blue-600"></i> Riwayat Latihan Terakhir
                </h2>
                <a href="{{ route('workouts.index') }}" class="text-xs font-semibold text-green-800 hover:text-green-900">
                    Lihat Riwayat Lengkap
                </a>
            </div>

            <div class="space-y-3">
                @forelse($recentWorkouts as $session)
                    <div class="bg-slate-50 border border-slate-200 hover:border-slate-300 rounded-xl p-4 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold text-green-800">
                                    {{ \Carbon\Carbon::parse($session->started_at)->translatedFormat('l, d M Y') }}
                                </span>
                                <span class="text-xs text-slate-400">&bull;</span>
                                <span class="text-xs text-slate-500 flex items-center gap-1">
                                    <i data-lucide="clock" class="w-3 h-3"></i> {{ $session->duration_minutes }} menit
                                </span>
                            </div>
                            <h3 class="font-bold text-slate-900 text-base">
                                <a href="{{ route('workouts.show', $session->id) }}" class="hover:text-green-800 transition-colors">
                                    {{ $session->title }}
                                </a>
                            </h3>
                            <div class="flex flex-wrap gap-1.5 pt-1">
                                @foreach($session->sets->groupBy('exercise_id')->take(3) as $exId => $sets)
                                    <span class="text-[11px] px-2 py-0.5 rounded bg-white text-slate-700 border border-slate-200">
                                        {{ $sets->first()->exercise->name ?? 'Latihan' }} ({{ $sets->count() }} set)
                                    </span>
                                @endforeach
                                @if($session->sets->groupBy('exercise_id')->count() > 3)
                                    <span class="text-[11px] px-2 py-0.5 rounded bg-white text-slate-500 border border-slate-200">
                                        +{{ $session->sets->groupBy('exercise_id')->count() - 3 }} lainnya
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:flex-col sm:items-end gap-1 shrink-0 pt-2 sm:pt-0 border-t sm:border-0 border-slate-200">
                            <span class="text-xs text-slate-500">Volume</span>
                            <span class="text-base font-extrabold text-slate-900">{{ number_format($session->total_volume_kg, 0, ',', '.') }} kg</span>
                            <a href="{{ route('workouts.show', $session->id) }}" class="text-xs font-semibold text-green-800 hover:text-green-900 inline-flex items-center gap-0.5 mt-1">
                                Detail <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-slate-500 text-sm">
                        Belum ada riwayat sesi latihan.<br>
                        <a href="{{ route('workouts.create') }}" class="text-green-800 underline font-semibold mt-2 inline-block">Mulai catat sesi latihan pertama Anda</a>!
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('weightMiniChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: [{
                        label: 'Berat (kg)',
                        data: {!! json_encode($chartWeights) !!},
                        borderColor: '#166534',
                        backgroundColor: 'rgba(22, 101, 52, 0.12)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 4,
                        pointBackgroundColor: '#166534',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            grid: { color: 'rgba(15, 23, 42, 0.06)' },
                            ticks: { color: '#64748b', font: { size: 10 } }
                        },
                        y: {
                            grid: { color: 'rgba(15, 23, 42, 0.06)' },
                            ticks: { color: '#64748b', font: { size: 10 } }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
