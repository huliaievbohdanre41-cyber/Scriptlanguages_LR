@extends('layouts.app')
@section('title', 'Редагування мітки')
@section('content')
    <h1>Редагувати мітку</h1>
    <form method="POST" action="{{ route('filters.update', $filter) }}">
        @csrf
        @method('PUT')
        @include('filters._form')
        <button type="submit" style="margin-top: 14px;">Оновити</button>
    </form>
@endsection
