@extends('layouts.app')
@section('title', 'Курси програми')
@section('content')
    @php
        $tr = $program->translationFor($locale ?? 'uk', 'uk');
        $title = $tr?->title ?? $program->code;
        $selectedIds = old('courses', $selected ?? []);
    @endphp
    <style>
        .courses-form-card {max-width: 720px;margin: 0 auto;background: #ffffff;border: 1px solid #cbd5e1;border-radius: 12px;padding: 28px 32px;box-shadow: 0 4px 14px rgba(11, 31, 58, 0.06);}
        .courses-form-subtitle {margin: 0 0 6px;font-size: 12px;font-weight: 700;text-transform: uppercase;letter-spacing: 0.05em;color: #2563eb;}
        .courses-form-title {margin: 0 0 20px;font-size: 22px;line-height: 1.3;color: #0b1f3a;padding-bottom: 14px;border-bottom: 1px solid #e2e8f0;}
        .courses-label {display: block;margin-bottom: 6px;font-weight: 700;font-size: 14px;color: #0b1f3a;}
        .courses-hint {margin: 0 0 10px;font-size: 12px;color: #64748b;}
        .courses-select {width: 100%;min-height: 190px;padding: 8px;border: 1px solid #94a3b8;border-radius: 8px;background-color: #f8fafc;color: #0f172a;font-size: 14px;line-height: 1.5;}
        .courses-select:focus {outline: none;border-color: #2563eb;background-color: #ffffff;box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);}
        .courses-select option {padding: 6px 10px;border-radius: 4px;margin-bottom: 2px;}
        .courses-select option:checked {background-color: #0b1f3a;color: #ffffff;}
        .courses-error {margin: 8px 0 0;font-size: 13px;color: #b91c1c;font-weight: 600;}
        .courses-actions {margin-top: 22px;padding-top: 18px;border-top: 1px solid #e2e8f0;display: flex;align-items: center;gap: 14px;flex-wrap: wrap;}
        .btn-primary-navy {background: #0b1f3a;color: #ffffff;border: none;border-radius: 6px;padding: 10px 20px;font-size: 14px;font-weight: 700;cursor: pointer;transition: background-color 0.2s ease, transform 0.15s ease;}
        .btn-primary-navy:hover {background: #1e3a8a;transform: translateY(-1px);}
        .btn-secondary-link {color: #334155;text-decoration: none;font-size: 14px;font-weight: 600;padding: 9px 14px;border: 1px solid #cbd5e1;border-radius: 6px;background: #ffffff;transition: background-color 0.2s ease, color 0.2s ease;}
        .btn-secondary-link:hover {background: #f1f5f9;color: #0b1f3a;}
    </style>
    <div class="courses-form-card">
        <p class="courses-form-subtitle">Керування навчальним планом</p>
        <h1 class="courses-form-title">Навчальні курси програми: {{ $title }}</h1>
        <form method="POST" action="{{ route('programs.courses.update', $program) }}">
            @csrf
            @method('PUT')
            <label for="program-courses" class="courses-label">Оберіть дисципліни</label>
            <p class="courses-hint">Утримуйте Ctrl (або Cmd на Mac), щоб обрати або зняти кілька курсів одночасно.</p>
            <select id="program-courses" name="courses[]" multiple class="courses-select">
                @foreach ($courses as $id => $courseTitle)
                    <option value="{{ $id }}"@selected(in_array($id, $selectedIds))>
                        {{ $courseTitle }}
                    </option>
                @endforeach
            </select>
            @error('courses')
            <p class="courses-error">{{ $message }}</p>
            @enderror
            @error('courses.*')
            <p class="courses-error">{{ $message }}</p>
            @enderror
            <div class="courses-actions">
                <button type="submit" class="btn-primary-navy">Зберегти курси</button>
                <a href="{{ route('programs.show', $program) }}" class="btn-secondary-link">Назад до програми</a>
            </div>
        </form>
    </div>
@endsection
