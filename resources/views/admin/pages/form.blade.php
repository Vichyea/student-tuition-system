@extends('layouts.portal')
@section('page_title', 'Dynamic Pages')
@section('subtitle', 'Create public pages and preview how they appear on Google.')

@section('content')
<div class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h3 class="mb-3">{{ $page->exists ? 'Edit Page' : 'New Page' }}</h3>

    <form method="POST" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}">
        @csrf
        @if ($page->exists) @method('PUT') @endif

        <div class="row">
            <div class="col-lg-7">
                <div class="card mb-3">
                    <div class="card-header">Page Information</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Page Title *</label>
                            <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $page->title) }}">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Page Content</label>
                            <textarea id="content" name="content" rows="8" class="form-control">{{ old('content', $page->content) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header">SEO Settings</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="seo_title" class="form-label">SEO Title *</label>
                            <input type="text" id="seo_title" name="seo_title" class="form-control @error('seo_title') is-invalid @enderror" value="{{ old('seo_title', $page->seo_title) }}">
                            <span id="seo_title_count" class="small text-muted">0/60</span>
                            @error('seo_title') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Meta Description *</label>
                            <textarea id="meta_description" name="meta_description" rows="3" class="form-control @error('meta_description') is-invalid @enderror">{{ old('meta_description', $page->meta_description) }}</textarea>
                            <span id="desc_count" class="small text-muted">0/160</span>
                            @error('meta_description') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="slug" class="form-label">URL Slug *</label>
                            <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $page->slug) }}">
                            @error('slug') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <button type="submit" name="status" value="draft" class="btn btn-outline-primary">Save Draft</button>
                <button type="submit" name="status" value="published" class="btn btn-primary">Publish Page</button>
                <a href="{{ route('admin.pages.index') }}" class="btn btn-link">Back to list</a>
            </div>

            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header">SEO Preview</div>
                    <div class="card-body">
                        <div style="font-family: Arial, sans-serif;">
                            <div style="font-size: 14px; color: #202124;">Student Portal</div>
                            <div id="pv-url" style="font-size: 12px; color: #4d5156;"></div>
                            <div id="pv-title" style="font-size: 20px; color: #1a0dab; margin: 4px 0;"></div>
                            <div id="pv-desc" style="font-size: 14px; color: #4d5156;"></div>
                        </div>
                        <p class="small text-muted mt-3 mb-0">Preview updates as you type. It is a sample and may differ from actual Google results.</p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
(function () {
    const el = function (id) { return document.getElementById(id); };
    const title = el('title');
    const seoTitle = el('seo_title');
    const desc = el('meta_description');
    const slug = el('slug');
    let slugTouched = slug.value.trim() !== '';

    function slugify(s) {
        return s.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    }
    function cut(s, max) {
        return s.length > max ? s.slice(0, max - 3) + '...' : s;
    }
    function counter(id, len, max) {
        const c = el(id);
        c.textContent = len + '/' + max;
        c.className = 'small ' + (len > max ? 'text-danger' : 'text-muted');
    }
    function update() {
        const t = seoTitle.value || title.value || 'Page title';
        const d = desc.value || 'Your meta description will appear here.';
        const s = slug.value || 'page-slug';
        el('pv-title').textContent = cut(t, 60);
        el('pv-desc').textContent = cut(d, 160);
        el('pv-url').textContent = location.host + ' \u203A pages \u203A ' + s;
        counter('seo_title_count', seoTitle.value.length, 60);
        counter('desc_count', desc.value.length, 160);
    }

    title.addEventListener('input', function () {
        if (!slugTouched) { slug.value = slugify(title.value); }
        update();
    });
    slug.addEventListener('input', function () { slugTouched = true; update(); });
    seoTitle.addEventListener('input', update);
    desc.addEventListener('input', update);
    update();
})();
</script>
@endsection
