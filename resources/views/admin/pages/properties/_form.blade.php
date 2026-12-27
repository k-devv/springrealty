@php
    $editing = $property->exists;
    $selectedDevelopment = old('development_id', $property->development_id);
    $selectedUnit = old('unit_type', $property->unit_type);
    $selectedStatus = old('status', $property->status ?? 'for_sale');
    $featuresText = old('key_features', implode(', ', $property->key_features ?? []));
    $featuredChecked = (bool) old('featured', $property->featured);
    $featuredDevChecked = (bool) old('is_featured_development', $property->is_featured_development);
@endphp

<form id="property-form" method="POST" action="{{ $editing ? route('admin.properties.update', $property) : route('admin.properties.store') }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    <section class="adm-card adm-form-section">
        <div class="adm-card-header">
            <div>
                <h2 class="adm-card-title">The essentials</h2>
                <p class="adm-card-note">What the listing is called and where it belongs.</p>
            </div>
        </div>
        <div class="adm-card-body space-y-5">
            <div>
                <label for="title" class="adm-label">Listing title</label>
                <input id="title" type="text" name="title" value="{{ old('title', $property->title) }}" required maxlength="255" class="adm-input" placeholder="e.g. Unity Parkside — 2 Bedroom (Standard Balcony)">
                @if($editing && $property->slug)
                    <p class="adm-help">Public URL slug: <span style="color: var(--adm-muted)">{{ $property->slug }}</span> — it stays stable if the title changes.</p>
                @endif
            </div>

            <div>
                <label for="description" class="adm-label">Description</label>
                <textarea id="description" name="description" rows="5" class="adm-textarea" placeholder="Tell the buyer what makes this home worth viewing.">{{ old('description', $property->description) }}</textarea>
            </div>

            <div class="adm-form-grid adm-form-grid-3">
                <div>
                    <label for="development_id" class="adm-label">Development</label>
                    <select id="development_id" name="development_id" required class="adm-select">
                        <option value="">Select a development</option>
                        @foreach($developments as $development)
                            <option value="{{ $development->id }}" {{ (string) $selectedDevelopment === (string) $development->id ? 'selected' : '' }}>{{ $development->name }}</option>
                        @endforeach
                    </select>
                    <p class="adm-help">Developer: {{ $editing ? ($property->development?->developer ?: 'Not set') : 'set on the development' }}. <a href="{{ route('admin.developments.index') }}" class="underline" style="color: var(--adm-accent-strong)">Manage developments</a></p>
                </div>
                <div>
                    <label for="unit_type" class="adm-label">Unit type</label>
                    <select id="unit_type" name="unit_type" class="adm-select">
                        <option value="">Not specified</option>
                        @foreach($unitTypes as $value => $label)
                            <option value="{{ $value }}" {{ $selectedUnit === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="adm-label">Status</label>
                    <select id="status" name="status" required class="adm-select">
                        @foreach($statuses as $value => $label)
                            <option value="{{ $value }}" {{ $selectedStatus === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </section>

    <section class="adm-card adm-form-section">
        <div class="adm-card-header">
            <div>
                <h2 class="adm-card-title">Price &amp; location</h2>
                <p class="adm-card-note">The numbers and place buyers see first.</p>
            </div>
        </div>
        <div class="adm-card-body">
            <div class="adm-form-grid adm-form-grid-3">
                <div>
                    <label for="price" class="adm-label">Price (KES)</label>
                    <input id="price" type="number" name="price" value="{{ old('price', $property->price) }}" required min="0" step="0.01" class="adm-input" placeholder="10800000">
                </div>
                <div>
                    <label for="address" class="adm-label">Address / estate</label>
                    <input id="address" type="text" name="address" value="{{ old('address', $property->address) }}" maxlength="255" class="adm-input" placeholder="Tatu City, Kiambu County">
                </div>
                <div>
                    <label for="city" class="adm-label">City</label>
                    <input id="city" type="text" name="city" value="{{ old('city', $property->city) }}" maxlength="255" class="adm-input" placeholder="Tatu City">
                </div>
            </div>
        </div>
    </section>

    <section class="adm-card adm-form-section">
        <div class="adm-card-header">
            <div>
                <h2 class="adm-card-title">Space &amp; delivery</h2>
                <p class="adm-card-note">Leave anything unknown blank; the public page handles optional fields gracefully.</p>
            </div>
        </div>
        <div class="adm-card-body">
            <div class="adm-form-grid adm-form-grid-4">
                <div>
                    <label for="bedrooms" class="adm-label">Bedrooms</label>
                    <input id="bedrooms" type="number" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}" min="0" max="100" class="adm-input" placeholder="2">
                </div>
                <div>
                    <label for="bathrooms" class="adm-label">Bathrooms</label>
                    <input id="bathrooms" type="number" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" min="0" max="99" step="0.5" class="adm-input" placeholder="2">
                </div>
                <div>
                    <label for="size_sqm" class="adm-label">Size (sqm)</label>
                    <input id="size_sqm" type="number" name="size_sqm" value="{{ old('size_sqm', $property->size_sqm) }}" min="0" step="0.01" class="adm-input" placeholder="96">
                </div>
                <div>
                    <label for="square_feet" class="adm-label">Size (sq ft)</label>
                    <input id="square_feet" type="number" name="square_feet" value="{{ old('square_feet', $property->square_feet) }}" min="0" class="adm-input" placeholder="1033">
                </div>
                <div>
                    <label for="completion_date" class="adm-label">Completion</label>
                    <input id="completion_date" type="text" name="completion_date" value="{{ old('completion_date', $property->completion_date) }}" class="adm-input" placeholder="Q4 2028">
                </div>
                <div>
                    <label for="year_built" class="adm-label">Year built</label>
                    <input id="year_built" type="number" name="year_built" value="{{ old('year_built', $property->year_built) }}" min="1900" max="{{ date('Y') + 1 }}" class="adm-input" placeholder="2028">
                </div>
            </div>
        </div>
    </section>

    <section class="adm-card adm-form-section">
        <div class="adm-card-header">
            <div>
                <h2 class="adm-card-title">Payment, links &amp; features</h2>
                <p class="adm-card-note">Everything a buyer needs after they have seen the photographs.</p>
            </div>
        </div>
        <div class="adm-card-body space-y-5">
            <div class="adm-form-grid adm-form-grid-2">
                <div>
                    <label for="payment_plan" class="adm-label">Payment plan</label>
                    <input id="payment_plan" type="text" name="payment_plan" value="{{ old('payment_plan', $property->payment_plan) }}" class="adm-input" placeholder="10% deposit, balance over 36 months">
                </div>
                <div>
                    <label for="brochure_url" class="adm-label">Brochure URL</label>
                    <input id="brochure_url" type="url" name="brochure_url" value="{{ old('brochure_url', $property->brochure_url) }}" maxlength="2048" class="adm-input" placeholder="https://...">
                </div>
                <div class="sm:col-span-2">
                    <label for="video_url" class="adm-label">Walkthrough video URL or storage path</label>
                    <input id="video_url" type="text" name="video_url" value="{{ old('video_url', $property->video_url) }}" maxlength="2048" class="adm-input" placeholder="https://.../tour.mp4">
                    <p class="adm-help">An MP4 address or a relative path under the public storage directory.</p>
                </div>
            </div>

            <div>
                <label for="key_features" class="adm-label">Key features</label>
                <textarea id="key_features" name="key_features" rows="3" class="adm-textarea" placeholder="Central park access, Outdoor swimming pool, Gym, 24/7 security">{{ $featuresText }}</textarea>
                <p class="adm-help">Separate each feature with a comma or a new line. They are stored as a clean list, so legacy formatting can never break this page again.</p>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <label class="adm-check rounded-xl border p-3.5" style="border-color: var(--adm-line); background: var(--adm-raised)">
                    <input type="hidden" name="featured" value="0">
                    <input type="checkbox" name="featured" value="1" {{ $featuredChecked ? 'checked' : '' }}>
                    <span>
                        <span class="block font-medium" style="color: var(--adm-ink)">Featured listing</span>
                        <span class="mt-0.5 block text-[11px]" style="color: var(--adm-faint)">Eligible for the homepage featured grid.</span>
                    </span>
                </label>
                <label class="adm-check rounded-xl border p-3.5" style="border-color: var(--adm-line); background: var(--adm-raised)">
                    <input type="hidden" name="is_featured_development" value="0">
                    <input type="checkbox" name="is_featured_development" value="1" {{ $featuredDevChecked ? 'checked' : '' }}>
                    <span>
                        <span class="block font-medium" style="color: var(--adm-ink)">Featured badge on the listing</span>
                        <span class="mt-0.5 block text-[11px]" style="color: var(--adm-faint)">Shows the small Featured pill on the property page.</span>
                    </span>
                </label>
            </div>
        </div>
    </section>

    <section class="adm-card adm-form-section" id="images">
        <div class="adm-card-header">
            <div>
                <h2 class="adm-card-title">Photography</h2>
                <p class="adm-card-note">Order 1 is the cover image. If a listing has no images yet, its development gallery is used automatically.</p>
            </div>
            @if($editing && $property->images->isNotEmpty())
                <span class="adm-badge adm-badge-neutral">{{ $property->images->count() }} {{ \Illuminate\Support\Str::plural('image', $property->images->count()) }}</span>
            @endif
        </div>
        <div class="adm-card-body space-y-6">
            @if($editing && $property->images->isNotEmpty())
                <div>
                    <p class="adm-label">Current images</p>
                    <div class="adm-media-grid">
                        @foreach($property->images as $image)
                            <div class="adm-media-card">
                                <div class="adm-media-preview">
                                    <img src="{{ $image->url() }}" alt="{{ $image->alt_text ?: $property->title }}" loading="lazy">
                                    @if($loop->first)
                                        <span class="adm-badge adm-badge-accent absolute left-2.5 top-2.5">Cover</span>
                                    @endif
                                </div>
                                <div class="adm-media-tools">
                                    <label class="adm-check !text-[11px]">
                                        Order
                                        <input type="number" name="image_order[{{ $image->id }}]" value="{{ old('image_order.'.$image->id, $loop->iteration) }}" min="1" max="999" class="adm-order-input" aria-label="Display order for this image">
                                    </label>
                                    <label class="adm-check !gap-1.5 !text-[11px]" style="color: var(--adm-danger)">
                                        <input type="checkbox" name="remove_images[]" value="{{ $image->id }}">
                                        Remove
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p class="adm-help">Tick Remove to delete an image when you save. Orders save together with the property.</p>
                </div>
            @endif

            <div>
                <label for="property-images" class="adm-label">Add new images</label>
                <input id="property-images" type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp,image/avif,image/gif" class="adm-file" data-preview-target="property-image-files">
                <div id="property-image-files" class="adm-file-list"></div>
                <p class="adm-help">JPG, PNG, WebP, AVIF or GIF. Maximum 5 MB each, up to 20 images at once. New images are appended after the current gallery.</p>
            </div>
        </div>
    </section>

    <div class="adm-save-bar">
        <span class="adm-save-copy">Changes go live on the public site as soon as you save.</span>
        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('admin.properties.index') }}" class="adm-btn adm-btn-ghost">Cancel</a>
            <button type="submit" class="adm-btn adm-btn-primary">{{ $editing ? 'Save Property' : 'Create Property' }}</button>
        </div>
    </div>
</form>
