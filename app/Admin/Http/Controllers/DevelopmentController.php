<?php

namespace App\Admin\Http\Controllers;

use App\Admin\Http\Requests\DevelopmentRequest;
use App\Admin\Services\DevelopmentService;
use App\Http\Controllers\Controller;
use App\Models\Development;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DevelopmentController extends Controller
{
    public function __construct(private readonly DevelopmentService $developments) {}

    public function index(): View
    {
        return view('admin.pages.developments.index', [
            'developments' => Development::query()
                ->withCount('properties')
                ->orderBy('position')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.developments.create', [
            'development' => new Development(['is_active' => true]),
        ]);
    }

    public function store(DevelopmentRequest $request): RedirectResponse
    {
        $development = $this->developments->create(
            $this->developmentData($request),
            $request->file('card_file'),
            $request->file('hero_file'),
            array_values($request->file('gallery_files', [])),
        );

        return redirect()
            ->route('admin.developments.edit', $development)
            ->with('success', 'Development created.');
    }

    public function edit(Development $development): View
    {
        $development->load('images')->loadCount('properties');

        return view('admin.pages.developments.edit', [
            'development' => $development,
        ]);
    }

    public function update(DevelopmentRequest $request, Development $development): RedirectResponse
    {
        $this->developments->update(
            $development,
            $this->developmentData($request),
            $request->file('card_file'),
            $request->file('hero_file'),
            array_values($request->file('gallery_files', [])),
            $request->input('remove_images', []),
            $request->boolean('remove_card'),
            $request->boolean('remove_hero'),
        );

        return redirect()
            ->route('admin.developments.edit', $development)
            ->with('success', 'Development saved.');
    }

    public function destroy(Development $development): RedirectResponse
    {
        if ($development->properties()->exists()) {
            return back()->with('error', 'Move or delete this development’s properties before deleting it.');
        }

        $this->developments->delete($development);

        return redirect()
            ->route('admin.developments.index')
            ->with('success', 'Development deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function developmentData(DevelopmentRequest $request): array
    {
        $data = $request->validated();
        unset(
            $data['card_file'],
            $data['hero_file'],
            $data['gallery_files'],
            $data['remove_images'],
            $data['remove_card'],
            $data['remove_hero'],
        );
        $data['is_active'] = $request->boolean('is_active');

        if (empty($data['position'])) {
            unset($data['position']);
        }

        return $data;
    }
}
