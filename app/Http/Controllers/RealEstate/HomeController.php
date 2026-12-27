<?php

namespace App\Http\Controllers\RealEstate;

use App\Http\Controllers\Controller;
use App\Models\Development;
use App\Models\Property;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get featured properties only
        $properties = Property::where('featured', true)
            ->with(['images', 'development.images'])
            ->orderBy('price', 'asc')
            ->take(6)
            ->get();

        $developments = Development::query()->active()->get();
        $propertyCount = Property::query()->count();
        $entryPrice = Property::query()->min('price');

        return view('realestate.pages.home', compact('properties', 'developments', 'propertyCount', 'entryPrice'));
    }
}
