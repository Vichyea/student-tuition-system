@extends('layouts.public')

@section('title', 'Student Semester & Tuition Fee System | Home')
@section('meta_description', 'Check semester results, tuition fees and next-semester registration in one place.')

@section('content')
<div class="container py-5 text-center">
    <h1 class="mb-3">Student Semester &amp; Tuition Fee System</h1>
    <p class="lead">Check results, tuition fees and next-semester registration in one place.</p>
    <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
    <a href="{{ route('register') }}" class="btn btn-outline-primary">Register</a>
</div>
@endsection
