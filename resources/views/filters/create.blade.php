@extends('layouts.app')
@section('title', 'Нова мітка')
@section('content')
    <h1>Нова мітка</h1>
    <form method="POST" action="{{ route('filters.store') }}">
        @csrf
        @include('filters._form')
        <button type="submit" style="margin-top: 14px;">Зберегти</button>
    </form>
@endsection
