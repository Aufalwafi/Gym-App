@extends('layouts.app')

@section('title', 'Riwayat Sesi Latihan')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Riwayat Sesi Latihan</h1>
            <p class="text-slate-500 text-xs sm:text-sm">Seluruh catatan log latihan gym dan volume beban yang telah Anda selesaikan.</p>
        </div>

        <a href="{{ route('workouts.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-green-800 hover:bg-green-900 text-white font-semibold text-xs transition-colors shadow-xs">
            <i data-lucide="plus" class="w-4 h-4"></i> Catat Sesi Baru
        </a>
    </div>

    <!-- Summary Stats Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
            <span class="text-xs text-slate-500 font-medium">Total Sesi Tercatat</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalCompleted }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
            <span class="text-xs text-slate-500 font-medium">Total Volume Terangkat</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($totalVolumeSum, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-400">kg</span></p>
        </div>
        <div class="col-span-2 sm:col-span-1 bg-white border border-slate-200 rounded-2xl p-4 flex items-center justify-between shadow-xs">
            <form action="{{ route('workouts.index') }}" method="GET" class="w-full flex items-center gap-2">
                <input type="month" name="month" value="{{ request('month') }}" class="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:border-green-800">
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 border border-slate-200 text-xs font-semibold text-slate-700">
                    Filter
                </button>
            </form>
        </div>
    </div>

    <!-- Workout History List -->
    <div class="space-y-4">
        @forelse($sessions as $session)
            <div class="bg-white border border-slate-200 hover:border-slate-300 rounded-2xl p-5 transition-colors shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="space-y-2 flex-1">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="px-2.5 py-0.5 rounded bg-green-100/70 text-green-900 border border-green-300 font-semibold">
                                {{ \Carbon\Carbon::parse($session->started_at)->translatedFormat('l, d F Y') }}
                            </span>
                            <span class="text-slate-400">&bull;</span>
                            <span class="text-slate-500 flex items-center gap-1">
                                <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i> {{ $session->duration_minutes }} menit
                            </span>
                            @if($session->routine)
                                <span class="text-slate-400">&bull;</span>
                                <span class="text-slate-500">Program: {{ $session->routine->name }}</span>
                            @endif
                            @if($session->xp_earned > 0)
                                <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200 font-bold text-[11px]">
                                    +{{ $session->xp_earned }} XP
                                </span>
                            @endif
                        </div>

                        <h2 class="text-lg font-bold text-slate-900">
                            <a href="{{ route('workouts.show', $session->id) }}" class="hover:text-green-800 transition-colors">
                                {{ $session->title }}
                            </a>
                        </h2>

                        @if($session->notes)
                            <p class="text-xs text-slate-500 italic">"{{ $session->notes }}"</p>
                        @endif

                        <!-- Exercises Badge List -->
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @foreach($session->sets->groupBy('exercise_id') as $exId => $sets)
                                <span class="text-xs px-2.5 py-1 rounded-lg bg-slate-50 text-slate-700 border border-slate-200">
                                    <span class="font-semibold">{{ $sets->first()->exercise->name ?? 'Latihan' }}</span>
                                    <span class="text-slate-500 text-[11px]">({{ $sets->count() }} set &bull; max {{ $sets->max('weight_kg') }}kg)</span>
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Volume, Sets & Action Buttons -->
                    <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-start gap-3 shrink-0 pt-3 sm:pt-0 border-t sm:border-0 border-slate-200">
                        <div class="text-left sm:text-right">
                            <span class="text-[11px] text-slate-400 uppercase tracking-wider block">Total Volume</span>
                            <span class="text-xl font-extrabold text-slate-900">{{ number_format($session->total_volume_kg, 0, ',', '.') }} kg</span>
                            <span class="text-xs text-slate-500 block">{{ $session->total_sets }} set &bull; {{ $session->total_reps }} reps</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('workouts.show', $session->id) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-green-800 hover:text-white text-slate-700 text-xs font-semibold transition-colors">
                                Detail
                            </a>
                            <form action="{{ route('workouts.destroy', $session->id) }}" method="POST" onsubmit="return confirm('Hapus catatan sesi latihan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center space-y-3">
                <i data-lucide="calendar" class="w-8 h-8 text-slate-400 mx-auto"></i>
                <p class="text-slate-600 font-semibold text-sm">Belum ada catatan latihan pada filter ini</p>
                <a href="{{ route('workouts.create') }}" class="inline-block px-4 py-2 rounded-lg bg-green-800 hover:bg-green-900 text-white font-semibold text-xs mt-2 transition-colors">
                    Mulai Catat Sesi Latihan
                </a>
            </div>
        @endforelse

        <div class="mt-4">
            {{ $sessions->links() }}
        </div>
    </div>

</div>
@endsection
