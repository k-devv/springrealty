<?php

namespace App\Admin\Http\Controllers;

use App\Admin\Http\Requests\PropertyRequest;
use App\Admin\Services\PropertyService;
use App\Http\Controllers\Controller;
use App\Models\Development;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function __construct(private readonly PropertyService $properties) {}

    public function index(Request $request): View
    {
        if ($request->query('view') === 'log') {
            return view('admin.pages.properties.logs', [
                'properties' => Property::query()
                    ->with(['development', 'images'])
                    ->orderByDesc('updated_at')
                    ->orderByDesc('id')
                    ->paginate(15)
                    ->withQueryString(),
            ]);
        }

        $query = Property::query()->with(['development', 'images']);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($builder) use ($search): void {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhereHas('development', function ($development) use ($search): void {
                        $development->where('name', 'like', "%{$search}%")
                            ->orWhere('developer', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('development')) {
            $query->where('development_id', $request->integer('development'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('unit_type')) {
            $query->where('unit_type', $request->input('unit_type'));
        }

        return view('admin.pages.properties.index', [
            'properties' => $query->orderByDesc('updated_at')->orderByDesc('id')->paginate(12)->withQueryString(),
            'developments' => Development::query()->orderBy('position')->orderBy('id')->get(),
            'unitTypes' => config('properties.unit_types'),
            'statuses' => config('properties.statuses'),
        ]);
    }

    public function create(Request $request): View
    {
        $defaults = [
            'status' => 'for_sale',
            'featured' => false,
            'is_featured_development' => false,
        ];

        $developmentId = $request->integer('development');
        if ($developmentId && Development::query()->whereKey($developmentId)->exists()) {
            $defaults['development_id'] = $developmentId;
        }

        return view('admin.pages.properties.create', [
            'property' => new Property($defaults),
            ...$this->formData(),
        ]);
    }

    public function store(PropertyRequest $request): RedirectResponse
    {
        $property = $this->properties->create(
            $this->propertyData($request),
            array_values($request->file('images', [])),
        );

        return redirect()
            ->route('admin.properties.edit', $property)
            ->with('success', 'Property created. You can add or adjust images below.');
    }

    public function edit(Property $property): View
    {
        $property->load(['development', 'images']);

        return view('admin.pages.properties.edit', [
            'property' => $property,
            ...$this->formData(),
        ]);
    }

    public function update(PropertyRequest $request, Property $property): RedirectResponse
    {
        $this->properties->update(
            $property,
            $this->propertyData($request),
            array_values($request->file('images', [])),
            $request->input('remove_images', []),
            $request->input('image_order', []),
        );

        return redirect()
            ->route('admin.properties.edit', $property)
            ->with('success', 'Property saved.');
    }

    public function destroy(Property $property): RedirectResponse
    {
        $this->properties->delete($property);

        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Property deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(): array
    {
        return [
            'developments' => Development::query()->orderBy('position')->orderBy('id')->get(),
            'unitTypes' => config('properties.unit_types'),
            'statuses' => config('properties.statuses'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function propertyData(PropertyRequest $request): array
    {
        $data = $request->validated();
        unset($data['images'], $data['remove_images'], $data['image_order']);
        $data['featured'] = $request->boolean('featured');
        $data['is_featured_development'] = $request->boolean('is_featured_development');

        return $data;
    }
}
