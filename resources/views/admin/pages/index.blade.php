@extends('layouts.portal')
@section('page_title', 'Dynamic Pages')
@section('subtitle', 'Create public pages and preview how they appear on Google.')

@section('content')
<div class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Dynamic Pages</h3>
        <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">New Page</a>
    </div>

    <table class="table table-bordered bg-white">
        <thead>
            <tr><th>Title</th><th>Slug</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
        @forelse ($pages as $page)
            <tr>
                <td>{{ $page->title }}</td>
                <td>{{ $page->slug }}</td>
                <td>{{ ucfirst($page->status) }}</td>
                <td>
                    <a href="{{ route('admin.pages.edit', $page) }}">Edit</a>
                    @if ($page->status === 'published')
                        | <a href="{{ route('pages.show', $page->slug) }}" target="_blank">View</a>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center">No pages yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
