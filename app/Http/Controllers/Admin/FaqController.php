<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $page = $request->query('page_filter', 'all');
        $query = Faq::orderBy('page')->orderBy('sort_order')->latest();
        if (in_array($page, ['home', 'service'], true)) {
            $query->where('page', $page);
        }

        return view('admin.faqs.index', [
            'items' => $query->paginate(20)->withQueryString(),
            'pageFilter' => $page,
        ]);
    }

    public function create()
    {
        return view('admin.faqs.form', ['item' => new Faq(['page' => 'home', 'category' => 'General Queries'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        Faq::create($data);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ created.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.form', ['item' => $faq]);
    }

    public function update(Request $request, Faq $faq)
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $faq->update($data);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ updated.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return back()->with('success', 'FAQ deleted.');
    }

    public function toggle(Request $request, Faq $faq)
    {
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        $faq->update(['is_active' => $data['is_active']]);

        return back()->with('success', 'FAQ status updated.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'page' => ['required', 'in:home,service'],
            'category' => ['required', 'string', 'max:100'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:3000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
