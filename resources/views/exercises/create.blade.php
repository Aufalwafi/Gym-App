@extends('layouts.app')

@section('title', 'Tambah Gerakan Kustom')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div>
        <a href="{{ route('exercises.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-slate-900 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Katalog
        </a>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-1">Tambah Gerakan Latihan Kustom</h1>
        <p class="text-slate-500 text-xs">Tambahkan variasi gerakan gym baru yang belum ada di katalog.</p>
    </div>

    <form action="{{ route('exercises.store') }}" method="POST" class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4 shadow-xs">
        @csrf

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Nama Gerakan</label>
            <input type="text" name="name" required placeholder="Contoh: Smith Machine Incline Press" value="{{ old('name') }}"
                   class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-green-800 focus:ring-1 focus:ring-green-800">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Kelompok Otot Utama</label>
                <select name="exercise_category_id" required class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-green-800">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Peralatan / Alat</label>
                <select name="equipment" required class="w-full bg-white border border-slate-300 rounded-lg px-4 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-green-800">
                    <option value="barbell">Barbell</option>
                    <option value="dumbbell">Dumbbell</option>
                    <option value="cable">Cable / Katrol</option>
                    <option value="machine">Mesin Gym</option>
                    <option value="bodyweight">Bodyweight / Kalistenik</option>
                    <option value="other">Lainnya</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Tingkat Kesulitan</label>
                <select name="difficulty" required class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-green-800">
                    <option value="beginner">Beginner (Pemula)</option>
                    <option value="intermediate" selected>Intermediate (Menengah)</option>
                    <option value="advanced">Advanced (Lanjutan)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Otot Sekunder (Opsional)</label>
                <input type="text" name="secondary_muscles" placeholder="Contoh: Triceps, Bahu Depan" value="{{ old('secondary_muscles') }}"
                       class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-green-800">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Instruksi Eksekusi</label>
            <textarea name="instructions" rows="3" placeholder="Jelaskan langkah-langkah melakukan gerakan..."
                      class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-green-800">{{ old('instructions') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Tips Form & Keamanan</label>
            <textarea name="tips" rows="2" placeholder="Hal penting yang perlu diperhatikan agar tidak cedera..."
                      class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-green-800">{{ old('tips') }}</textarea>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="{{ route('exercises.index') }}" class="px-5 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs">
                Batal
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-green-800 hover:bg-green-900 text-white font-semibold text-xs transition-colors shadow-xs">
                Simpan Gerakan
            </button>
        </div>
    </form>

</div>
@endsection
