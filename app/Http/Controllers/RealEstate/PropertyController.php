<?php

namespace App\Http\Controllers\RealEstate;

use App\Http\Controllers\Controller;
use App\Models\Development;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['images', 'development.images']);
        $developments = Development::query()->active()->get();
        $activeDevelopment = null;

        $requestedDevelopment = $request->input('development', $request->input('type'));

        if (is_string($requestedDevelopment) && trim($requestedDevelopment) !== '') {
            $activeDevelopment = $developments->firstWhere('name', $requestedDevelopment);
            if ($activeDevelopment) {
                $query->where('development_id', $activeDevelopment->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('unit_type')) {
            $query->where('unit_type', $request->unit_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $properties = $query->latest()->paginate(9)->withQueryString();

        return view('realestate.pages.properties', compact('properties', 'developments', 'activeDevelopment'));
    }

    public function show($identifier)
    {
        // Keep every previously shared numeric URL working, but send it to the
        // single canonical slug URL instead of serving duplicate content.
        if (ctype_digit((string) $identifier)) {
            $property = Property::query()->find($identifier);
            abort_if(! $property, 404);

            return redirect()->route('properties.show', $property->slug, 301);
        }

        $property = Property::with(['images', 'development.images'])
            ->where('slug', $identifier)
            ->firstOrFail();

        $relatedProperties = Property::with(['images', 'development.images'])
            ->where('id', '!=', $property->id)
            ->where('development_id', $property->development_id)
            ->latest()
            ->take(3)
            ->get();

        return view('realestate.pages.property-show', compact('property', 'relatedProperties'));
    }
}
