<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesPublicStorage;
use App\Http\Controllers\Controller;
use App\Models\Slider;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    use HandlesPublicStorage;

    public function index(Request $request)
    {
        $status = $request->query('status', 'all');
        $today = CarbonImmutable::now(config('app.timezone'))->toDateString();
        $query = Slider::orderBy('sort_order')->latest();

        if ($status === 'inactive') {
            $query->where('is_active', false);
        } elseif ($status === 'upcoming') {
            $query->where('is_active', true)->whereDate('starts_at', '>', $today);
        } elseif ($status === 'expired') {
            $query->where('is_active', true)->whereDate('ends_at', '<', $today);
        } elseif ($status === 'active') {
            $query->scheduledActive();
        }

        return view('admin.sliders.index', [
            'items' => $query->paginate(12)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function create()
    {
        return view('admin.sliders.form', ['item' => new Slider]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, false);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storePublicImage($request->file('image'), 'sliders');
        }
        if ($request->hasFile('mobile_image')) {
            $data['mobile_image'] = $this->storePublicImage($request->file('mobile_image'), 'sliders');
        }

        Slider::create($data);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider created successfully.');
    }

    public function edit(Slider $slider)
    {
        return view('admin.sliders.form', ['item' => $slider]);
    }

    public function update(Request $request, Slider $slider)
    {
        $data = $this->validated($request, true);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        if ($request->hasFile('image')) {
            $this->deletePublicImage($slider->image);
            $data['image'] = $this->storePublicImage($request->file('image'), 'sliders');
        } else {
            unset($data['image']);
        }

        if ($request->hasFile('mobile_image')) {
            $this->deletePublicImage($slider->mobile_image);
            $data['mobile_image'] = $this->storePublicImage($request->file('mobile_image'), 'sliders');
        } else {
            unset($data['mobile_image']);
        }

        $slider->update($data);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider updated successfully.');
    }

    public function destroy(Slider $slider)
    {
        $this->deletePublicImage($slider->image);
        $this->deletePublicImage($slider->mobile_image);
        $slider->delete();

        return back()->with('success', 'Slider deleted successfully.');
    }

    public function toggle(Request $request, Slider $slider)
    {
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        $slider->update(['is_active' => $data['is_active']]);

        return redirect()->route('admin.sliders.index', $request->query())->with('success', 'Slider status updated.');
    }

    private function validated(Request $request, bool $isUpdate): array
    {
        return $request->validate([
            'title' => ['nullable', 'string', 'max:150'],
            'badge' => ['nullable', 'string', 'max:50'],
            'link' => ['nullable', 'string', 'max:255'],
            'image' => [$isUpdate ? 'nullable' : 'required', 'file', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
            'mobile_image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
