<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::latest()->get();
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.form', ['page' => new Page()]);
    }

    public function store(Request $request)
    {
        $page = Page::create($this->validated($request));
        return redirect()->route('admin.pages.edit', $page)->with('success', 'Page saved.');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $page->update($this->validated($request, $page));
        return redirect()->route('admin.pages.edit', $page)->with('success', 'Page updated.');
    }

    private function validated(Request $request, ?Page $page = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'seo_title' => ['required', 'string', 'max:70'],
            'meta_description' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'alpha_dash', 'max:255', Rule::unique('pages', 'slug')->ignore($page?->id)],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);
    }
}
