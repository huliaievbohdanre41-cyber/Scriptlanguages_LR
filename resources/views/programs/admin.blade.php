@extends('layouts.app')
@section('title', 'Адміністрування освітніх програм')
@section('content')
    @php
        $currentSort = request('sort');
        $nextCodeSort = $currentSort === 'code' ? '-code' : 'code';
        $nextCourseSort = $currentSort === 'courseTitle' ? '-courseTitle' : 'courseTitle';
    @endphp
    <style>
        .admin-programs-wrap {max-width: 1040px;margin: 0 auto;}
        .admin-programs-header {margin-bottom: 20px;}
        .admin-programs-subtitle {margin: 0 0 6px;font-size: 12px;font-weight: 700;text-transform: uppercase;letter-spacing: 0.05em;color: #2563eb;}
        .admin-programs-title {margin: 0;font-size: 24px;color: #0b1f3a;}
        .admin-filter-card {background: #ffffff;border: 1px solid #cbd5e1;border-radius: 12px;padding: 18px 22px;margin-bottom: 20px;box-shadow: 0 4px 14px rgba(11, 31, 58, 0.05);display: flex;flex-wrap: wrap;align-items: flex-end;gap: 16px;}
        .admin-filter-group {display: flex;flex-direction: column;gap: 6px;flex: 1 1 220px;}
        .admin-filter-label {font-size: 13px;font-weight: 700;color: #0b1f3a;}
        .admin-filter-input,
        .admin-filter-select {width: 100%;height: 38px;padding: 0 12px;border: 1px solid #94a3b8;border-radius: 7px;background: #f8fafc;color: #0f172a;font-size: 14px;box-sizing: border-box;}
        .admin-filter-input:focus,
        .admin-filter-select:focus {outline: none;border-color: #2563eb;background: #ffffff;box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);}
        .admin-filter-actions {display: flex;align-items: center;gap: 10px;}
        .btn-navy {height: 38px;padding: 0 18px;background: #0b1f3a;color: #ffffff;border: none;border-radius: 7px;font-size: 14px;font-weight: 700;cursor: pointer;transition: background-color 0.2s ease;}
        .btn-navy:hover {background: #1e3a8a;}
        .btn-reset {height: 38px;padding: 0 14px;display: inline-flex;align-items: center;text-decoration: none;background: #ffffff;color: #334155;border: 1px solid #cbd5e1;border-radius: 7px;font-size: 14px;font-weight: 600; transition: background-color 0.2s ease, color 0.2s ease;}
        .btn-reset:hover {background: #f1f5f9;color: #0b1f3a;}
        .admin-table-card {background: #ffffff;border: 1px solid #cbd5e1;border-radius: 12px;overflow: hidden;box-shadow: 0 4px 14px rgba(11, 31, 58, 0.05);}
        .admin-table {width: 100%;border-collapse: collapse;text-align: left;}
        .admin-table th,
        .admin-table td {padding: 13px 16px;border-bottom: 1px solid #e2e8f0;vertical-align: middle;}
        .admin-table thead th {background: #f8fafc;color: #0b1f3a;font-size: 13px;font-weight: 700;border-bottom: 1px solid #cbd5e1;white-space: nowrap;}
        .sort-link {color: #0b1f3a;text-decoration: none;display: inline-flex;align-items: center;gap: 4px;}
        .sort-link:hover {color: #2563eb;}
        .admin-table tbody tr:last-child td {border-bottom: none;}
        .admin-table tbody tr:hover {background: #f8fafc;}
        .code-pill {display: inline-block;padding: 3px 8px;border-radius: 6px;background: #eff6ff;border: 1px solid #bfdbfe;color: #1d4ed8;font-size: 12px;font-weight: 700;white-space: nowrap;}
        .program-name-text {font-weight: 600;color: #0f172a;}
        .course-chip {display: inline-block;margin: 2px 4px 2px 0;padding: 2px 8px;border-radius: 999px;background: #f1f5f9;border: 1px solid #cbd5e1;color: #334155;font-size: 12px;}
        .muted-dash {color: #94a3b8;}
        .btn-courses-link {display: inline-block;padding: 6px 12px;border-radius: 6px;background: #0b1f3a;color: #ffffff;text-decoration: none;font-size: 13px;font-weight: 600;white-space: nowrap;transition: background-color 0.2s ease;}
        .btn-courses-link:hover {background: #1e3a8a;}
        .admin-pagination {margin-top: 18px;}
    </style>
    <div class="admin-programs-wrap">
        <div class="admin-programs-header">
            <p class="admin-programs-subtitle">Управління навчальним планом</p>
            <h1 class="admin-programs-title">Адміністрування освітніх програм</h1>
        </div>
        <form method="GET" action="{{ route('programs.admin') }}" class="admin-filter-card">
            <div class="admin-filter-group">
                <label for="search" class="admin-filter-label">Пошук (код, назва програми або курс)</label>
                <input type="text" id="search" name="search" class="admin-filter-input" value="{{ request('search') }}" placeholder="Введіть запит...">
            </div>
            <div class="admin-filter-group">
                <label for="course_id" class="admin-filter-label">Дисципліна</label>
                <select id="course_id" name="course_id" class="admin-filter-select">
                    <option value="">Усі курси</option>
                    @foreach ($courses as $id => $courseTitle)
                        <option value="{{ $id }}" @selected(request('course_id') == $id)>
                            {{ $courseTitle }}
                        </option>
                    @endforeach
                </select>
            </div>
            <input type="hidden" name="sort" value="{{ $currentSort }}">
            <div class="admin-filter-actions">
                <button type="submit" class="btn-navy">Знайти</button>
                <a href="{{ route('programs.admin') }}" class="btn-reset">Скинути</a>
            </div>
        </form>
        <div class="admin-table-card">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>
                        <a href="{{ route('programs.admin', array_merge(request()->except('sort', 'page'), ['sort' => $nextCodeSort])) }}" class="sort-link">
                            Код
                            @if ($currentSort === 'code') ↑ @elseif ($currentSort === '-code') ↓ @endif
                        </a>
                    </th>
                    <th>Назва програми</th>
                    <th>
                        <a href="{{ route('programs.admin', array_merge(request()->except('sort', 'page'), ['sort' => $nextCourseSort])) }}" class="sort-link">
                            Пов'язані курси
                            @if ($currentSort === 'courseTitle') ↑ @elseif ($currentSort === '-courseTitle') ↓ @endif
                        </a>
                    </th>
                    <th>Дії</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($programs as $program)
                    @php
                        $tr = $program->translations->firstWhere('locale', 'uk')
                            ?? $program->translationFor('uk', 'uk');
                    @endphp
                    <tr>
                        <td><span class="code-pill">{{ $program->code }}</span></td>
                        <td><span class="program-name-text">{{ $tr?->title ?? '—' }}</span></td>
                        <td>
                            @forelse ($program->courses as $course)
                                <span class="course-chip">{{ $course->title }}</span>
                            @empty
                                <span class="muted-dash">—</span>
                            @endforelse
                        </td>
                        <td>
                            <a href="{{ route('programs.courses.edit', $program) }}" class="btn-courses-link">Курси</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="muted-dash" style="text-align: center; padding: 24px;">
                            Записів не знайдено.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-pagination">
            {{ $programs->links() }}
        </div>
    </div>
@endsection
