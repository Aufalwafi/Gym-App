@extends('layouts.app')

@section('title', $session->title)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Top Navigation & Action -->
    <div class="flex items-center justify-between no-print">
        <a href="{{ route('workouts.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-slate-900 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Riwayat
        </a>

        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()" class="px-3.5 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold flex items-center gap-1.5 border border-slate-200 transition-colors shadow-2xs">
                <i data-lucide="printer" class="w-4 h-4"></i> Cetak / Ekspor PDF
            </button>
            <form action="{{ route('workouts.destroy', $session->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan latihan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-1.5 transition-colors">
                    <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- Session Header Card -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-green-800 mb-1">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                    <span>{{ \Carbon\Carbon::parse($session->started_at)->translatedFormat('l, d F Y &bull; H:i') }} WIB</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $session->title }}</h1>
                @if($session->routine)
                    <p class="text-xs text-slate-500 mt-1">Dibuat dari template program: <span class="text-slate-800 font-semibold">{{ $session->routine->name }}</span></p>
                @endif
            </div>

            <div class="flex items-center gap-4 bg-slate-50 border border-slate-200 rounded-xl p-4 shrink-0">
                <div class="text-center px-2">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Durasi</span>
                    <span class="text-lg font-extrabold text-slate-900">{{ $session->duration_minutes }} <span class="text-xs font-normal text-slate-500">m</span></span>
                </div>
                <div class="w-px h-8 bg-slate-200"></div>
                <div class="text-center px-2">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Total Volume</span>
                    <span class="text-lg font-extrabold text-green-800">{{ number_format($session->total_volume_kg, 0, ',', '.') }} <span class="text-xs font-normal text-slate-500">kg</span></span>
                </div>
                <div class="w-px h-8 bg-slate-200"></div>
                <div class="text-center px-2">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Set / Reps</span>
                    <span class="text-lg font-extrabold text-slate-900">{{ $session->total_sets }} / {{ $session->total_reps }}</span>
                </div>
                @if($session->xp_earned > 0)
                    <div class="w-px h-8 bg-slate-200"></div>
                    <div class="text-center px-2">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">XP Diperoleh</span>
                        <span class="text-lg font-extrabold text-amber-600">+{{ $session->xp_earned }}</span>
                    </div>
                @endif
            </div>
        </div>

        @if($session->notes)
            <div class="pt-3 border-t border-slate-100 text-xs text-slate-700 bg-slate-50 p-3 rounded-lg">
                <span class="font-bold text-slate-600">Catatan:</span> {{ $session->notes }}
            </div>
        @endif
    </div>

    <!-- Exercises & Sets Breakdown -->
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
            <i data-lucide="dumbbell" class="w-5 h-5 text-green-800"></i> Rincian Gerakan & Angkatan
        </h2>

        @foreach($groupedSets as $exerciseId => $sets)
            @php $firstSet = $sets->first(); $exercise = $firstSet->exercise; @endphp
            <div class="bg-white border border-slate-200 rounded-2xl p-5 space-y-3 shadow-xs">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-green-100/70 flex items-center justify-center text-green-800 font-bold text-xs">
                            <i data-lucide="activity" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">
                                <a href="{{ route('exercises.show', $exercise->id) }}" class="hover:text-green-800 transition-colors">
                                    {{ $exercise->name }}
                                </a>
                            </h3>
                            <p class="text-[11px] text-slate-500">
                                Otot: <span class="text-slate-700 font-medium">{{ $exercise->category->name ?? '-' }}</span> &bull;
                                Alat: <span class="capitalize text-slate-700 font-medium">{{ $exercise->equipment }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="text-right">
                        <span class="text-[11px] text-slate-400 block">Subtotal Volume</span>
                        <span class="text-sm font-bold text-slate-900">
                            {{ number_format($sets->sum(fn($s) => $s->weight_kg * $s->reps), 0, ',', '.') }} kg
                        </span>
                    </div>
                </div>

                <!-- Sets Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="text-slate-500 border-b border-slate-200">
                                <th class="py-2 px-3 w-16">Set</th>
                                <th class="py-2 px-3">Beban</th>
                                <th class="py-2 px-3">Repetisi</th>
                                <th class="py-2 px-3">RPE</th>
                                <th class="py-2 px-3">Estimated 1RM</th>
                                <th class="py-2 px-3 text-right">Volume Set</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($sets as $set)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-2.5 px-3 font-bold text-slate-700">Set {{ $set->set_number }}</td>
                                    <td class="py-2.5 px-3 font-semibold text-slate-900">{{ $set->weight_kg }} kg</td>
                                    <td class="py-2.5 px-3 font-semibold text-slate-900">{{ $set->reps }} reps</td>
                                    <td class="py-2.5 px-3 text-slate-600">
                                        @if($set->rpe)
                                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200 font-medium">RPE {{ $set->rpe }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-3 font-mono font-bold text-green-800">
                                        {{ $set->estimated_1rm ? $set->estimated_1rm . ' kg' : '-' }}
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-medium text-slate-700">
                                        {{ number_format($set->weight_kg * $set->reps, 0, ',', '.') }} kg
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
