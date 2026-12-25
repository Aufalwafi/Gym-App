@extends('layouts.app')

@section('title', $routine->name)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Back & Actions -->
    <div class="flex items-center justify-between">
        <a href="{{ route('routines.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-slate-900 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar Program
        </a>

        <div class="flex items-center gap-2">
            @if(!$routine->is_system_template)
                <a href="{{ route('routines.edit', $routine->id) }}" class="px-3.5 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold flex items-center gap-1.5 border border-slate-200 transition-colors shadow-2xs">
                    <i data-lucide="edit-3" class="w-4 h-4"></i> Edit
                </a>
                <form action="{{ route('routines.destroy', $routine->id) }}" method="POST" onsubmit="return confirm('Hapus program latihan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-1.5 transition-colors">
                        <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Header Card -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-xs font-semibold uppercase tracking-wider px-2.5 py-0.5 rounded bg-green-100/70 text-green-900 border border-green-300">
                        {{ $routine->target_split ?? 'Program Latihan' }}
                    </span>
                    @if($routine->day_schedule)
                        <span class="text-xs text-slate-500">&bull; {{ $routine->day_schedule }}</span>
                    @endif
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $routine->name }}</h1>
                <p class="text-slate-500 text-sm mt-1 max-w-xl">{{ $routine->description ?? 'Program terstruktur untuk progres latihan konsisten.' }}</p>
            </div>

            <a href="{{ route('workouts.create', ['routine_id' => $routine->id]) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-green-800 hover:bg-green-900 text-white font-semibold text-sm transition-colors shrink-0 shadow-xs">
                <i data-lucide="play" class="w-4 h-4 fill-current"></i> Mulai Sesi Sekarang
            </a>
        </div>
    </div>

    <!-- Exercises List -->
    <div class="space-y-3">
        <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
            <i data-lucide="list-checks" class="w-5 h-5 text-green-800"></i> Susunan Gerakan ({{ $routine->routineExercises->count() }} Latihan)
        </h2>

        @foreach($routine->routineExercises as $index => $re)
            <div class="bg-white border border-slate-200 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
                <div class="flex items-center gap-4">
                    <span class="w-9 h-9 rounded-lg bg-green-100/70 border border-green-300 text-green-900 font-bold text-sm flex items-center justify-center shrink-0">
                        {{ $index + 1 }}
                    </span>
                    <div>
                        <h3 class="font-bold text-slate-900 text-base">
                            <a href="{{ route('exercises.show', $re->exercise->id) }}" class="hover:text-green-800 transition-colors">
                                {{ $re->exercise->name }}
                            </a>
                        </h3>
                        <p class="text-xs text-slate-500">
                            Kelompok: <span class="text-slate-700 font-medium">{{ $re->exercise->category->name ?? '-' }}</span> &bull;
                            Alat: <span class="capitalize text-slate-700 font-medium">{{ $re->exercise->equipment }}</span>
                            @if($re->notes)
                                &bull; <span class="text-amber-600 italic">"{{ $re->notes }}"</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-6 bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 shrink-0">
                    <div class="text-center">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Target Set</span>
                        <span class="text-sm font-extrabold text-slate-900">{{ $re->target_sets }} Set</span>
                    </div>
                    <div class="w-px h-6 bg-slate-200"></div>
                    <div class="text-center">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Target Reps</span>
                        <span class="text-sm font-extrabold text-green-800">{{ $re->target_reps }}</span>
                    </div>
                    <div class="w-px h-6 bg-slate-200"></div>
                    <div class="text-center">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Rest</span>
                        <span class="text-sm font-extrabold text-slate-900">{{ $re->rest_seconds }}s</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
