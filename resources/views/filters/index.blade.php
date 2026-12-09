@extends('layouts.app')
@section('title', 'Довідник міток')
@section('content')
    <h1>Довідник міток</h1>
    <p><a href="{{ route('filters.create') }}">Додати мітку</a></p>
    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>Назва</th>
            <th>Опис</th>
            <th>Дії</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($filters as $index => $filter)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $filter->filter_name }}</td>
                <td>{{ $filter->filter_description ?? '—' }}</td>
                <td>
                    <a href="{{ route('filters.edit', $filter) }}">Редагувати</a>
                    <form method="POST" action="{{ route('filters.destroy', $filter) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Видалити</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Міток поки немає.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
