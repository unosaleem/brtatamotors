<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesPublicStorage;
use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CarController extends Controller
{
    use HandlesPublicStorage;

    public function index()
    {
        return view('admin.cars.index', [
            'items' => Car::orderBy('sort_order')->latest()->paginate(12)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.cars.form', ['item' => new Car(['category' => 'SUV'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['category'] = ($data['category'] ?? '') ?: 'SUV';
        $data['slug'] = Str::slug(($data['slug'] ?? '') ?: $data['name']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');
        $data['image'] = $request->hasFile('image') ? $this->storePublicImage($request->file('image'), 'cars') : null;

        Car::create($data);

        return redirect()->route('admin.cars.index')->with('success', 'Tata car model created.');
    }

    public function edit(Car $car)
    {
        return view('admin.cars.form', ['item' => $car]);
    }

    public function update(Request $request, Car $car)
    {
        $data = $this->validated($request, $car);
        $data['slug'] = Str::slug(($data['slug'] ?? '') ?: $data['name']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $this->deletePublicImage($car->image);
            $data['image'] = $this->storePublicImage($request->file('image'), 'cars');
        } else {
            unset($data['image']);
        }

        $car->update($data);

        return redirect()->route('admin.cars.index')->with('success', 'Tata car model updated.');
    }

    public function destroy(Car $car)
    {
        $this->deletePublicImage($car->image);
        $car->delete();

        return back()->with('success', 'Tata car model deleted.');
    }

    public function toggle(Request $request, Car $car)
    {
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        $car->update(['is_active' => $data['is_active']]);

        return redirect()->route('admin.cars.index', $request->query())->with('success', 'Car status updated.');
    }

    private function validated(Request $request, ?Car $car = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120', Rule::unique('cars', 'slug')->ignore($car?->id)],
            'category' => ['nullable', 'string', 'max:50'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'engine_details' => ['nullable', 'string', 'max:120'],
            'power_details' => ['nullable', 'string', 'max:120'],
            'transmission' => ['nullable', 'string', 'max:120'],
            'variants_info' => ['nullable', 'string', 'max:120'],
            'price' => ['nullable', 'string', 'max:50'],
            'ex_showroom_price' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
        ]);
    }
}
