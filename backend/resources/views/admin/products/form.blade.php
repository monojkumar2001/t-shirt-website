@extends('layouts.admin')

@section('title', $product->exists ? 'Edit product' : 'Add product')
@section('heading', $product->exists ? 'Edit product' : 'Add product')
@section('subheading', $product->exists ? $product->title : 'Fill in the details below — your product will appear in the store right away')

@section('content')
    <form class="product-form" method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif

        {{-- 1 · Basic information --}}
        <section class="card form-section">
            <div class="section-head">
                <div class="section-num">1</div>
                <div>
                    <h2>Basic information</h2>
                    <p>Name, category and brand of your product.</p>
                </div>
            </div>

            <div class="grid-3">
                <div class="field">
                    <label for="title">Product title <span class="req">*</span></label>
                    <input id="title" name="title" value="{{ old('title', $product->title) }}" placeholder="e.g. Classic Cotton T-Shirt" required>
                    @error('title')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="slug">Slug</label>
                    <input id="slug" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="auto from title">
                    @error('slug')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="product_code">Product code</label>
                    <input id="product_code" name="product_code" value="{{ old('product_code', $product->product_code) }}" placeholder="e.g. TEE-001">
                    @error('product_code')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="category_id">Category <span class="req">*</span></label>
                    <select id="category_id" name="category_id" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="brand_id">Brand</label>
                    <select id="brand_id" name="brand_id">
                        <option value="">— No brand —</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}" @selected((string) old('brand_id', $product->brand_id) === (string) $brand->id)>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('brand_id')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="kind">Kind / subtitle</label>
                    <input id="kind" name="kind" value="{{ old('kind', $product->kind) }}" placeholder="e.g. Washed olive twill">
                </div>
            </div>

            <div class="field" style="margin-top:1rem;">
                <label for="description">Description</label>
                <div class="rich-editor" data-rich-editor>
                    <div class="rich-toolbar">
                        <button class="rich-btn" type="button" data-cmd="bold" title="Bold" style="font-weight:800;">B</button>
                        <button class="rich-btn" type="button" data-cmd="italic" title="Italic" style="font-style:italic;">I</button>
                        <button class="rich-btn" type="button" data-cmd="underline" title="Underline" style="text-decoration:underline;">U</button>
                        <span class="rich-sep"></span>
                        <button class="rich-btn" type="button" data-format="h3" title="Heading">H</button>
                        <button class="rich-btn" type="button" data-format="p" title="Normal text">¶</button>
                        <span class="rich-sep"></span>
                        <button class="rich-btn" type="button" data-cmd="insertUnorderedList" title="Bullet list">• List</button>
                        <button class="rich-btn" type="button" data-cmd="insertOrderedList" title="Numbered list">1. List</button>
                        <span class="rich-sep"></span>
                        <button class="rich-btn" type="button" data-cmd="createLink" title="Add link">Link</button>
                        <button class="rich-btn" type="button" data-cmd="removeFormat" title="Clear formatting">Clear</button>
                    </div>
                    <div class="rich-body" contenteditable="true" data-placeholder="Tell customers what makes this product special…">{!! old('description', $product->description) !!}</div>
                    <textarea id="description" name="description" hidden>{{ old('description', $product->description) }}</textarea>
                </div>
            </div>
        </section>

        {{-- 2 · Pricing & stock --}}
        <section class="card form-section">
            <div class="section-head">
                <div class="section-num">2</div>
                <div>
                    <h2>Pricing &amp; stock</h2>
                    <p>How much it costs and how many pieces you have.</p>
                </div>
            </div>

            <div class="grid-4">
                <div class="field">
                    <label for="buy_price">Buy price</label>
                    <input id="buy_price" name="buy_price" type="number" min="0" step="0.01" placeholder="0.00"
                           value="{{ old('buy_price', $product->buy_price_cents !== null ? number_format($product->buy_price_cents / 100, 2, '.', '') : '') }}">
                </div>
                <div class="field">
                    <label for="old_price">Old price</label>
                    <input id="old_price" name="old_price" type="number" min="0" step="0.01" placeholder="0.00"
                           value="{{ old('old_price', $product->old_price_cents !== null ? number_format($product->old_price_cents / 100, 2, '.', '') : '') }}">
                </div>
                <div class="field">
                    <label for="price">Selling price <span class="req">*</span></label>
                    <input id="price" name="price" type="number" min="0" step="0.01" placeholder="0.00"
                           value="{{ old('price', $product->exists ? number_format($product->price_cents / 100, 2, '.', '') : '48.00') }}" required>
                </div>
                <div class="field">
                    <label for="currency">Currency <span class="req">*</span></label>
                    <input id="currency" name="currency" value="{{ old('currency', $product->currency ?: 'INR') }}" maxlength="3" required>
                </div>
                <div class="field">
                    <label for="stock_quantity">Stock quantity</label>
                    <input id="stock_quantity" name="stock_quantity" type="number" min="0" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}">
                </div>
                <div class="field">
                    <label for="sold_count">Sold count</label>
                    <input id="sold_count" name="sold_count" type="number" min="0" value="{{ old('sold_count', $product->sold_count ?? 0) }}">
                </div>
                <div class="field">
                    <label for="warranty">Warranty</label>
                    <input id="warranty" name="warranty" value="{{ old('warranty', $product->warranty) }}" placeholder="e.g. 7 days replacement">
                </div>
                <div class="field">
                    <label for="sort_order">Sort order <span class="req">*</span></label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $product->sort_order ?: 0) }}" required>
                </div>
            </div>
        </section>

        {{-- 3 · Colors & sizes --}}
        @php
            $selectedColorIds = collect(old('colors', $product->exists ? $product->colors->pluck('id')->all() : []))->map(fn ($id) => (int) $id);
            $selectedSizeIds = collect(old('sizes', $product->exists ? $product->sizes->pluck('id')->all() : []))->map(fn ($id) => (int) $id);
        @endphp
        <section class="card form-section" id="colors-sizes">
            <div class="section-head">
                <div class="section-num">3</div>
                <div>
                    <h2>Colors &amp; sizes</h2>
                    <p>Pick every color and size this product comes in.</p>
                </div>
            </div>

            <div class="grid-2">
                <div class="option-panel">
                    <div class="option-head">
                        <label>Colors</label>
                        <span class="selected-count" data-count-for="colors[]">0 selected</span>
                    </div>
                    @if ($colors->isEmpty())
                        <div class="help">No colors available yet.</div>
                    @else
                        <div class="pill-group">
                            @foreach ($colors as $color)
                                <label class="color-chip" title="Select {{ $color->name }}">
                                    <input type="checkbox" name="colors[]" value="{{ $color->id }}" @checked($selectedColorIds->contains($color->id))>
                                    @if ($color->hex_code)
                                        <span class="pill-dot" style="background:{{ $color->hex_code }};"></span>
                                    @endif
                                    {{ $color->name }}
                                    <span class="chip-check">✓</span>
                                </label>
                            @endforeach
                        </div>
                        <div class="option-actions">
                            <button class="option-action" type="button" data-select-all="colors[]">Select all</button>
                            <button class="option-action" type="button" data-clear-all="colors[]">Clear</button>
                        </div>
                    @endif
                    @error('colors')<div class="field-error">{{ $message }}</div>@enderror
                    @error('colors.*')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="option-panel">
                    <div class="option-head">
                        <label>Sizes</label>
                        <span class="selected-count" data-count-for="sizes[]">0 selected</span>
                    </div>
                    @if ($sizes->isEmpty())
                        <div class="help">No sizes available yet.</div>
                    @else
                        <div class="size-tiles">
                            @foreach ($sizes as $size)
                                <label class="size-chip" title="Select size {{ $size->name }}">
                                    <input type="checkbox" name="sizes[]" value="{{ $size->id }}" @checked($selectedSizeIds->contains($size->id))>
                                    {{ $size->name }}
                                </label>
                            @endforeach
                        </div>
                        <div class="option-actions">
                            <button class="option-action" type="button" data-select-all="sizes[]">Select all</button>
                            <button class="option-action" type="button" data-clear-all="sizes[]">Clear</button>
                        </div>
                    @endif
                    @error('sizes')<div class="field-error">{{ $message }}</div>@enderror
                    @error('sizes.*')<div class="field-error">{{ $message }}</div>@enderror
                </div>
            </div>
        </section>

        {{-- 4 · Product image --}}
        <section class="card form-section" id="product-image">
            <div class="section-head">
                <div class="section-num">4</div>
                <div>
                    <h2>Product image (cutout)</h2>
                    <p>The main transparent image used in the store and 3D room.</p>
                </div>
            </div>

            <div class="upload-wrap">
                <img class="upload-preview" id="cutout-preview" src="{{ url(old('cutout_path', $product->cutout_path ?: '/cutouts/vs-tee-g1.webp')) }}" alt="Product cutout preview">
                <label class="upload-box" for="cutout_image">
                    <strong>Click to upload product image</strong>
                    <span>JPG, PNG or WebP — it will be converted to WebP automatically (max 5 MB)</span>
                    <span class="upload-file-name" data-upload-name>{{ $product->exists ? 'Current image will stay if you choose nothing' : 'No file chosen' }}</span>
                </label>
                <input id="cutout_image" name="cutout_image" type="file" accept="image/jpeg,image/png,image/webp" hidden>
            </div>
            @error('cutout_image')<div class="field-error" style="margin-top:.5rem;">{{ $message }}</div>@enderror

            <div class="field" style="margin-top:1rem;">
                <label for="cutout_path">Image path (auto)</label>
                <input id="cutout_path" name="cutout_path" value="{{ old('cutout_path', $product->cutout_path ?: '/cutouts/vs-tee-g1.webp') }}" readonly required>
                <div class="help">You don't need to type anything here — uploading an image fills this in for you.</div>
            </div>
            <div class="grid-2" style="margin-top:1rem;">
                <div class="field">
                    <label for="cutout_width">Cutout width <span class="req">*</span></label>
                    <input id="cutout_width" name="cutout_width" type="number" min="1" value="{{ old('cutout_width', $product->cutout_width ?: 600) }}" required>
                </div>
                <div class="field">
                    <label for="cutout_height">Cutout height <span class="req">*</span></label>
                    <input id="cutout_height" name="cutout_height" type="number" min="1" value="{{ old('cutout_height', $product->cutout_height ?: 900) }}" required>
                </div>
            </div>
        </section>

        @php
            $detailRows = collect(old('details', $product->details->sortBy('sort_order')->map(fn ($d) => [
                'detail_type' => $d->detail_type,
                'description' => $d->description,
            ])->values()->all()));
            if ($detailRows->isEmpty()) {
                $detailRows->push(['detail_type' => '', 'description' => '']);
            }
        @endphp

        {{-- 5 · Additional details --}}
        <section class="card form-section">
            <div class="section-head">
                <div class="section-num">5</div>
                <div>
                    <h2>Additional product details</h2>
                    <p>Material, fabric, care — anything customers ask about.</p>
                </div>
            </div>

            <div id="detail-rows">
                @foreach ($detailRows as $row)
                    <div class="grid-2" style="margin-bottom:1rem;">
                        <div class="field">
                            <label>Detail Type</label>
                            <input name="details[{{ $loop->index }}][detail_type]" value="{{ $row['detail_type'] ?? '' }}" placeholder="e.g. Material">
                            @error('details.'.$loop->index.'.detail_type')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="field">
                            <label>Description</label>
                            <input name="details[{{ $loop->index }}][description]" value="{{ $row['description'] ?? '' }}" placeholder="e.g. 100% cotton">
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="help" style="margin-bottom:.6rem;">Clear both fields in a row to remove it.</div>
            <button class="btn btn-ghost btn-sm" type="button" data-add-row="detail">+ Add detail</button>
            <template id="detail-row-template">
                <div class="grid-2" style="margin-bottom:1rem;">
                    <div class="field">
                        <label>Detail Type</label>
                        <input name="details[__INDEX__][detail_type]" placeholder="e.g. Material">
                    </div>
                    <div class="field">
                        <label>Description</label>
                        <input name="details[__INDEX__][description]" placeholder="e.g. 100% cotton">
                    </div>
                </div>
            </template>
        </section>

        {{-- 6 · Delivery & return --}}
        <section class="card form-section">
            <div class="section-head">
                <div class="section-num">6</div>
                <div>
                    <h2>Delivery &amp; return policy</h2>
                    <p>How customers order and send items back.</p>
                </div>
            </div>

            <div class="grid-2">
                <div class="field">
                    <label for="whatsapp_number">WhatsApp Order</label>
                    <input id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $product->whatsapp_number) }}" placeholder="e.g. +8801XXXXXXXXX">
                </div>
                <div class="field">
                    <label for="delivery_time">Delivery Time</label>
                    <input id="delivery_time" name="delivery_time" value="{{ old('delivery_time', $product->delivery_time) }}" placeholder="e.g. 2–3 working days">
                </div>
            </div>
            <div class="field" style="margin-top:1rem;">
                <label for="return_policy">Return Policy</label>
                <textarea id="return_policy" name="return_policy" rows="3" placeholder="e.g. Easy 7-day return if the tag is intact…">{{ old('return_policy', $product->return_policy) }}</textarea>
            </div>
        </section>

        {{-- 7 · SEO --}}
        <section class="card form-section">
            <div class="section-head">
                <div class="section-num">7</div>
                <div>
                    <h2>SEO (storefront)</h2>
                    <p>Optional. Shown as title, description, and keywords on your public product page.</p>
                </div>
            </div>

            <div class="grid-2">
                <div class="field">
                    <label for="seo_title">SEO title</label>
                    <input id="seo_title" name="seo_title" value="{{ old('seo_title', $product->seo_title) }}" placeholder="Best cotton t-shirt online">
                </div>
                <div class="field">
                    <label for="seo_keywords">SEO keywords</label>
                    <input id="seo_keywords" name="seo_keywords" value="{{ old('seo_keywords', $product->seo_keywords) }}" placeholder="t-shirt, cotton, summer">
                </div>
            </div>
            <div class="field" style="margin-top:1rem;">
                <label for="seo_description">SEO description</label>
                <textarea id="seo_description" name="seo_description" rows="3" placeholder="A short, clear summary for Google…">{{ old('seo_description', $product->seo_description) }}</textarea>
            </div>
        </section>

        {{-- 8 · Visibility --}}
        <section class="card form-section">
            <div class="section-head">
                <div class="section-num">8</div>
                <div>
                    <h2>Visibility</h2>
                    <p>Decide where this product will be seen.</p>
                </div>
            </div>

            <div style="display:flex;flex-wrap:wrap;gap:.75rem;">
                <label class="toggle-check">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
                    Active — show in store
                </label>
                <label class="toggle-check">
                    <input type="checkbox" name="show_in_vitrine" value="1" @checked(old('show_in_vitrine', $product->show_in_vitrine ?? true))>
                    Show in VibesVeste — show in 3D room
                </label>
            </div>
        </section>

        <div class="form-actions-bar">
            <div class="bar-text">
                <strong>{{ $product->exists ? 'Ready to save your changes?' : 'Ready to publish this product?' }}</strong>
                <span>Fields marked <span class="req">*</span> are required.</span>
            </div>
            <div class="actions">
                <a class="btn btn-ghost" href="{{ route('admin.products.index') }}">Cancel</a>
                <button class="btn" type="submit">{{ $product->exists ? 'Save changes' : 'Create product' }}</button>
            </div>
        </div>
    </form>

    <script>
        document.querySelectorAll('[data-rich-editor]').forEach(function (editor) {
            var body = editor.querySelector('.rich-body');
            var target = editor.querySelector('textarea');

            function sync() {
                target.value = body.innerHTML.trim() === '<br>' ? '' : body.innerHTML;
            }

            body.addEventListener('input', sync);
            body.addEventListener('blur', sync);
            editor.closest('form').addEventListener('submit', sync);
            sync();

            editor.querySelectorAll('[data-cmd]').forEach(function (button) {
                button.addEventListener('click', function () {
                    body.focus();
                    var cmd = button.getAttribute('data-cmd');
                    if (cmd === 'createLink') {
                        var url = window.prompt('Link URL', 'https://');
                        if (url) {
                            document.execCommand('createLink', false, url);
                        }
                    } else {
                        document.execCommand(cmd, false, null);
                    }
                    sync();
                });
            });

            editor.querySelectorAll('[data-format]').forEach(function (button) {
                button.addEventListener('click', function () {
                    body.focus();
                    document.execCommand('formatBlock', false, button.getAttribute('data-format'));
                    sync();
                });
            });
        });

        var cutoutInput = document.getElementById('cutout_image');
        if (cutoutInput) {
            cutoutInput.addEventListener('change', function () {
                var file = cutoutInput.files[0];
                if (!file) {
                    return;
                }
                document.querySelector('[data-upload-name]').textContent = file.name + ' — will be converted to WebP';
                var preview = document.getElementById('cutout-preview');
                var reader = new FileReader();
                reader.onload = function (event) {
                    preview.src = event.target.result;
                };
                reader.readAsDataURL(file);
            });
        }

        function updateSelectedCounts() {
            document.querySelectorAll('[data-count-for]').forEach(function (badge) {
                var name = badge.getAttribute('data-count-for');
                var checked = document.querySelectorAll('input[name="' + name + '"]:checked').length;
                badge.textContent = checked + ' selected';
                badge.classList.toggle('has-selection', checked > 0);
            });
        }

        document.querySelectorAll('input[name="colors[]"], input[name="sizes[]"]').forEach(function (checkbox) {
            checkbox.addEventListener('change', updateSelectedCounts);
        });
        updateSelectedCounts();

        document.querySelectorAll('[data-select-all]').forEach(function (button) {
            button.addEventListener('click', function () {
                document.querySelectorAll('input[name="' + button.getAttribute('data-select-all') + '"]').forEach(function (checkbox) {
                    checkbox.checked = true;
                });
                updateSelectedCounts();
            });
        });

        document.querySelectorAll('[data-clear-all]').forEach(function (button) {
            button.addEventListener('click', function () {
                document.querySelectorAll('input[name="' + button.getAttribute('data-clear-all') + '"]').forEach(function (checkbox) {
                    checkbox.checked = false;
                });
                updateSelectedCounts();
            });
        });

        document.querySelectorAll('[data-add-row]').forEach(function (button) {
            button.addEventListener('click', function () {
                var kind = button.getAttribute('data-add-row');
                var template = document.getElementById(kind + '-row-template');
                var rows = document.getElementById(kind + '-rows');
                var index = rows.querySelectorAll('.grid-2').length;
                var html = template.innerHTML.replaceAll('__INDEX__', index);
                var wrapper = document.createElement('div');
                wrapper.innerHTML = html.trim();
                rows.appendChild(wrapper.firstElementChild);
            });
        });
    </script>
@endsection
