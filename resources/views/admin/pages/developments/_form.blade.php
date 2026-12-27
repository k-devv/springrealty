@php
    $editing = $development->exists;
    $activeChecked = $editing ? (bool) old('is_active', $development->is_active) : (bool) old('is_active', true);
@endphp

<form id="development-form" method="POST" action="{{ $editing ? route('admin.developments.update', $development) : route('admin.developments.store') }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    <section class="adm-card">
        <div class="adm-card-header">
            <div>
                <h2 class="adm-card-title">Identity</h2>
                <p class="adm-card-note">The public name and the words used around the site.</p>
            </div>
        </div>
        <div class="adm-card-body space-y-5">
            <div class="adm-form-grid adm-form-grid-2">
                <div>
                    <label for="name" class="adm-label">Development name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $development->name) }}" required maxlength="140" class="adm-input" placeholder="e.g. Unity Parkside">
                </div>
                <div>
                    <label for="developer" class="adm-label">Developer</label>
                    <input id="developer" type="text" name="developer" value="{{ old('developer', $development->developer) }}" maxlength="120" class="adm-input" placeholder="e.g. Unity Homes">
                </div>
            </div>

            <div>
                <label for="tagline" class="adm-label">Card tagline</label>
                <input id="tagline" type="text" name="tagline" value="{{ old('tagline', $development->tagline) }}" maxlength="255" class="adm-input" placeholder="2 & 3 Bed Apartments | Central Park Living | From KES 10.8M">
                <p class="adm-help">Shown under the development name on the homepage development cards.</p>
            </div>

            <div>
                <label for="hero_description" class="adm-label">Listing banner description</label>
                <textarea id="hero_description" name="hero_description" rows="2" maxlength="500" class="adm-textarea" placeholder="2 & 3 bedroom apartments around a central park, next to the wildlife sanctuary in Tatu City.">{{ old('hero_description', $development->hero_description) }}</textarea>
            </div>

            <div>
                <label for="nav_description" class="adm-label">Menu description</label>
                <input id="nav_description" type="text" name="nav_description" value="{{ old('nav_description', $development->nav_description) }}" maxlength="120" class="adm-input" placeholder="2 & 3 Bed Apartments by Unity Homes">
                <p class="adm-help">The quiet second line in the public Developments dropdown.</p>
            </div>
        </div>
    </section>

    <section class="adm-card">
        <div class="adm-card-header">
            <div>
                <h2 class="adm-card-title">Visibility &amp; order</h2>
                <p class="adm-card-note">Hidden developments stay editable here but disappear from public navigation and filters.</p>
            </div>
        </div>
        <div class="adm-card-body">
            <div class="adm-form-grid adm-form-grid-2 items-end">
                <div>
                    <label for="position" class="adm-label">Menu order</label>
                    <input id="position" type="number" name="position" value="{{ old('position', $development->position) }}" min="1" max="999" class="adm-input" placeholder="{{ $editing ? $development->position : 'Next' }}">
                    <p class="adm-help">Lower numbers appear first. Leave blank on a new development to append it.</p>
                </div>
                <label class="adm-check rounded-xl border p-3.5" style="border-color: var(--adm-line); background: var(--adm-raised)">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ $activeChecked ? 'checked' : '' }}>
                    <span>
                        <span class="block font-medium" style="color: var(--adm-ink)">Visible on the public website</span>
                        <span class="mt-0.5 block text-[11px]" style="color: var(--adm-faint)">Controls navigation, homepage cards and public filters.</span>
                    </span>
                </label>
            </div>
        </div>
    </section>

    <section class="adm-card">
        <div class="adm-card-header">
            <div>
                <h2 class="adm-card-title">Signature images</h2>
                <p class="adm-card-note">Card image is for the homepage grid. Hero image is for the listing banner. Uploads replace the current image when you save.</p>
            </div>
        </div>
        <div class="adm-card-body space-y-6">
            <div class="adm-form-grid adm-form-grid-2">
                @foreach([
                    ['field' => 'card', 'label' => 'Card image', 'url' => $development->cardImageUrl(), 'remove' => 'remove_card'],
                    ['field' => 'hero', 'label' => 'Hero image', 'url' => $development->heroImageUrl(), 'remove' => 'remove_hero'],
                ] as $media)
                    <div class="space-y-3">
                        <p class="adm-label">{{ $media['label'] }}</p>
                        <div class="adm-media-card">
                            <div class="adm-media-preview">
                                @if($media['url'])
                                    <img src="{{ $media['url'] }}" alt="{{ $development->name }} {{ $media['label'] }}" loading="lazy">
                                @else
                                    <div class="flex h-full items-center justify-center text-xs" style="color: var(--adm-faint)">No image yet</div>
                                @endif
                            </div>
                        </div>
                        <input id="{{ $media['field'] }}-file" type="file" name="{{ $media['field'] }}_file" accept="image/jpeg,image/png,image/webp,image/avif,image/gif" class="adm-file" data-preview-target="{{ $media['field'] }}-file-list">
                        <div id="{{ $media['field'] }}-file-list" class="adm-file-list"></div>
                        @if($editing && $development->{$media['field'].'_image'})
                            <label class="adm-check" style="color: var(--adm-danger)">
                                <input type="checkbox" name="{{ $media['remove'] }}" value="1">
                                Remove current {{ strtolower($media['label']) }} when saving
                            </label>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="adm-card" id="gallery">
        <div class="adm-card-header">
            <div>
                <h2 class="adm-card-title">Fallback gallery</h2>
                <p class="adm-card-note">Used on listings that do not have their own uploaded photography yet. The first image is also the card cover when no signature card image exists.</p>
            </div>
            @if($editing)
                <span class="adm-badge adm-badge-neutral">{{ $development->images->count() }} {{ \Illuminate\Support\Str::plural('image', $development->images->count()) }}</span>
            @endif
        </div>
        <div class="adm-card-body space-y-6">
            @if($editing && $development->images->isNotEmpty())
                <div>
                    <p class="adm-label">Current gallery</p>
                    <div class="adm-media-grid">
                        @foreach($development->images as $image)
                            <div class="adm-media-card">
                                <div class="adm-media-preview">
                                    <img src="{{ $image->url() }}" alt="{{ $development->name }} gallery image {{ $loop->iteration }}" loading="lazy">
                                    @if($loop->first)
                                        <span class="adm-badge adm-badge-accent absolute left-2.5 top-2.5">First</span>
                                    @endif
                                </div>
                                <div class="adm-media-tools justify-end">
                                    <label class="adm-check !gap-1.5 !text-[11px]" style="color: var(--adm-danger)">
                                        <input type="checkbox" name="remove_images[]" value="{{ $image->id }}">
                                        Remove
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <label for="development-gallery" class="adm-label">Add gallery images</label>
                <input id="development-gallery" type="file" name="gallery_files[]" multiple accept="image/jpeg,image/png,image/webp,image/avif,image/gif" class="adm-file" data-preview-target="development-gallery-files">
                <div id="development-gallery-files" class="adm-file-list"></div>
                <p class="adm-help">JPG, PNG, WebP, AVIF or GIF. Maximum 5 MB each. New images are appended to the gallery.</p>
            </div>
        </div>
    </section>

    <div class="adm-save-bar">
        <span class="adm-save-copy">Saving updates every public card, banner, menu link and filter that uses this development.</span>
        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('admin.developments.index') }}" class="adm-btn adm-btn-ghost">Cancel</a>
            <button type="submit" class="adm-btn adm-btn-primary">{{ $editing ? 'Save Development' : 'Create Development' }}</button>
        </div>
    </div>
</form>
