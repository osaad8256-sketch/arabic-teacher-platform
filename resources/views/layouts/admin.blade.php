@extends('layouts.app')

@section('title', 'لوحة التحكم - ' . ($title ?? 'الرئيسية'))

@section('content')
    <div class="fade-in">
        @yield('admin-content')
    </div>
@endsection
