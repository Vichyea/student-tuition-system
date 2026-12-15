@extends('layouts.public')

@section('title', 'Student Semester & Tuition Fee System | Home')
@section('meta_description', 'Check semester results, tuition fees and next-semester registration in one place.')

@section('content')
<div class="container py-5 text-center">
    <h1 class="mb-3">Student Semester &amp; Tuition Fee System</h1>
    <p class="lead">Check results, tuition fees and next-semester registration in one place.</p>
    @auth
        <a href="{{ route('dashboard') }}" class="btn btn-dark">Go to dashboard</a>
    @else
        <a href="{{ route('login') }}" class="btn btn-dark">Login</a>
    @endauth
</div>
@endsection
