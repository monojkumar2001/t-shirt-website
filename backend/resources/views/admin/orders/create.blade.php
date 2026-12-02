@extends('layouts.admin')

@section('title', 'POS – Create order')
@section('heading', 'POS – Create order')
@section('subheading', 'Enter Facebook, WhatsApp, phone or walk-in orders. Orders appear in the Orders list.')

@section('content')
    @if ($errors->any())
        <div class="flash-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.orders.store') }}" id="pos-form">
        @csrf

        <div style="display:grid;grid-template-columns:minmax(0,1.15fr) minmax(320px,.85fr);gap:1rem;align-items:start;">
            <div style="display:grid;gap:1rem;">
                <section class="card form-section">
                    <h2 style="margin:0 0 1rem;font-size:1rem;">Products</h2>
                    <div class="pos-search">
                        <div class="field" style="margin:0;">
                            <input id="product-search" type="search" placeholder="Search product by name…" autocomplete="off">
                        </div>
                        <div id="product-results" class="pos-search-results" hidden></div>
                    </div>
                </section>

                <style>
                    .pos-search { position: relative; }
                    .pos-search-results {
                        position: absolute; top: calc(100% + .45rem); left: 0; right: 0; z-index: 30;
                        display: grid; gap: .15rem; padding: .4rem;
                        max-height: 348px; overflow-y: auto;
                        background: #ffffff; border: 1px solid var(--line); border-radius: 14px;
                        box-shadow: 0 20px 45px rgba(23,35,59,.14);
                    }
                    .pos-search-results[hidden] { display: none !important; }
                    .pos-product {
                        display: grid; grid-template-columns: 46px minmax(0, 1fr) auto;
                        align-items: center; gap: .75rem; width: 100%;
                        padding: .5rem; border: 0; border-radius: 10px;
                        background: transparent; color: var(--ink);
                        font: inherit; text-align: left; cursor: pointer;
                    }
                    .pos-product:hover, .pos-product:focus-visible { background: #f7faff; outline: none; }
                    .pos-product img, .pos-product-thumb {
                        width: 46px; height: 46px; border-radius: 10px;
                        object-fit: cover; background: #eef2f7; border: 1px solid var(--line);
                    }
                    .pos-product-thumb { display: grid; place-items: center; color: #94a3b8; font-weight: 800; }
                    .pos-product-main { min-width: 0; display: grid; gap: .12rem; }
                    .pos-product-title {
                        font-weight: 700; font-size: .9rem; line-height: 1.25;
                        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
                    }
                    .pos-product-price { color: var(--muted); font-size: .8rem; }
                    .pos-product-price .pos-in-cart { color: #15803d; font-weight: 700; }
                    .pos-product-add {
                        width: 30px; height: 30px; border-radius: 50%;
                        display: grid; place-items: center;
                        background: #eef2ff; color: #2456c8; font-size: 1rem; font-weight: 800;
                    }
                    .pos-product:hover .pos-product-add { background: #3273f6; color: #ffffff; }
                    .pos-no-results { padding: .85rem .6rem; color: var(--muted); font-size: .88rem; }

                    /* Cart table + quantity stepper */
                    .pos-cart-table { width: 100%; border-collapse: separate; border-spacing: 0; }
                    .pos-cart-table thead th {
                        padding: .45rem .5rem .65rem; text-align: left;
                        color: var(--muted); font-size: .68rem; font-weight: 800;
                        letter-spacing: .09em; text-transform: uppercase;
                        border-bottom: 1px solid var(--line);
                    }
                    .pos-cart-table tbody td {
                        padding: .8rem .5rem; vertical-align: middle;
                        border-bottom: 1px solid var(--line); font-size: .92rem;
                    }
                    .pos-cart-table tbody tr:last-child td { border-bottom: 0; }
                    .pos-cart-table tbody tr { transition: background .15s ease; }
                    .pos-cart-table tbody tr:hover { background: #f8fafc; }
                    .pos-cart-product { font-weight: 700; line-height: 1.3; }
                    .pos-cart-each { color: var(--muted); white-space: nowrap; }
                    .pos-cart-line { font-weight: 800; white-space: nowrap; }

                    .pos-qty {
                        display: inline-flex; align-items: center; gap: 2px;
                        padding: 3px; border: 1px solid #dbe3ee; border-radius: 999px;
                        background: #f1f5f9; transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
                    }
                    .pos-qty:focus-within {
                        background: #ffffff; border-color: #3273f6;
                        box-shadow: 0 0 0 3px rgba(50, 115, 246, .15);
                    }
                    .pos-qty button {
                        width: 30px; height: 30px; flex: 0 0 30px;
                        display: grid; place-items: center;
                        border: 0; border-radius: 50%; background: #ffffff;
                        color: #2456c8; font-size: 1.05rem; font-weight: 800; line-height: 1;
                        cursor: pointer; box-shadow: 0 1px 3px rgba(23, 35, 59, .14);
                        transition: background .15s ease, color .15s ease, transform .1s ease;
                    }
                    .pos-qty button:hover:not(:disabled) { background: #3273f6; color: #ffffff; }
                    .pos-qty button:active:not(:disabled) { transform: scale(.92); }
                    .pos-qty button:disabled { opacity: .35; cursor: not-allowed; box-shadow: none; }
                    .pos-qty input {
                        width: 40px; padding: 0; border: 0; background: transparent;
                        color: var(--ink); font: inherit; font-weight: 800; text-align: center;
                        outline: none; appearance: textfield; -moz-appearance: textfield;
                    }
                    .pos-qty input::-webkit-outer-spin-button,
                    .pos-qty input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
                </style>

                <section class="card form-section">
                    <h2 style="margin:0 0 1rem;font-size:1rem;">Cart</h2>
                    <div id="cart-empty" class="empty" style="padding:1.2rem;">
                        Search and add products. Size and color appear when the product has variants.
                    </div>
                    <table id="cart-table" class="pos-cart-table" hidden>
                        <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Each</th>
                            <th>Line</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody id="cart-body"></tbody>
                    </table>
                </section>
            </div>

            <div style="display:grid;gap:1rem;">
                <section class="card form-section">
                    <h2 style="margin:0 0 1rem;font-size:1rem;">Customer</h2>

                    <div class="field">
                        <input name="customer_name" value="{{ old('customer_name') }}" placeholder="Customer name *" required>
                        @error('customer_name')<div class="field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="field" style="margin-top:.8rem;">
                        <input name="phone" value="{{ old('phone') }}" placeholder="Phone *" required>
                        @error('phone')<div class="field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="field" style="margin-top:.8rem;">
                        <textarea name="address" placeholder="Full address *" required>{{ old('address') }}</textarea>
                        @error('address')<div class="field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="field" style="margin-top:.8rem;">
                        <input name="email" type="email" value="{{ old('email') }}" placeholder="Email (optional)">
                    </div>

                    <div class="field" style="margin-top:.8rem;">
                        <label for="channel">Order source</label>
                        <select id="channel" name="channel">
                            @foreach (['Facebook', 'WhatsApp', 'Phone', 'Walk-in', 'Website'] as $channel)
                                <option value="{{ $channel }}" @selected(old('channel', 'Facebook') === $channel)>{{ $channel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field" style="margin-top:.8rem;">
                        <label>Delivery area</label>
                        <input type="hidden" name="delivery_area" id="delivery_area" value="{{ old('delivery_area', 'inside') }}">
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.6rem;">
                            <button class="btn" type="button" data-delivery-area="inside">Inside (₹{{ number_format($insideCharge, 0) }})</button>
                            <button class="btn btn-ghost" type="button" data-delivery-area="outside" style="background:#fff;">Outside (₹{{ number_format($outsideCharge, 0) }})</button>
                        </div>
                        @if ($isFreeDelivery)
                            <div class="help" style="margin-top:.4rem;">Free delivery is enabled in Shop Setting — delivery charge will be ₹0.</div>
                        @endif
                    </div>

                    <div class="field" style="margin-top:.8rem;">
                        <label for="payment_method">Payment method</label>
                        <select id="payment_method" name="payment_method">
                            @foreach (['Cash on Delivery', 'UPI', 'Card', 'Bank Transfer'] as $method)
                                <option value="{{ $method }}" @selected(old('payment_method') === $method)>{{ $method }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field" style="margin-top:.8rem;">
                        <label for="discount">Special discount (₹)</label>
                        <input id="discount" name="discount" type="number" min="0" step="0.01" value="{{ old('discount', 0) }}">
                    </div>

                    <div class="field" style="margin-top:.8rem;">
                        <textarea name="internal_note" placeholder="Internal note (optional)">{{ old('internal_note') }}</textarea>
                    </div>
                </section>

                <section class="card form-section">
                    <h2 style="margin:0 0 1rem;font-size:1rem;">Summary</h2>
                    <div style="display:grid;gap:.55rem;font-size:.92rem;">
                        <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">Subtotal</span><strong id="summary-subtotal">₹0</strong></div>
                        <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">Discount</span><strong id="summary-discount" style="color:#dc2626;">−₹0</strong></div>
                        <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">Delivery</span><strong id="summary-delivery">₹0</strong></div>
                        <hr style="border:0;border-top:1px solid var(--line);width:100%;">
                        <div style="display:flex;justify-content:space-between;font-size:1.05rem;"><span>Total</span><strong id="summary-total">₹0</strong></div>
                    </div>
                    <button class="btn" type="submit" style="width:100%;justify-content:center;margin-top:1rem;">Create order</button>
                </section>
            </div>
        </div>
    </form>

    <script>
        (function () {
            var products = @json($products);
            var insideCharge = {{ number_format($insideCharge, 2, '.', '') }};
            var outsideCharge = {{ number_format($outsideCharge, 2, '.', '') }};

            var searchInput = document.getElementById('product-search');
            var results = document.getElementById('product-results');
            var cartBody = document.getElementById('cart-body');
            var cartTable = document.getElementById('cart-table');
            var cartEmpty = document.getElementById('cart-empty');
            var discountInput = document.getElementById('discount');
            var deliveryAreaInput = document.getElementById('delivery_area');
            var cart = new Map();

            function money(value) {
                return '₹' + Number(value || 0).toLocaleString('en-IN', { maximumFractionDigits: 2 });
            }

            function deliveryCharge() {
                return deliveryAreaInput.value === 'outside' ? outsideCharge : insideCharge;
            }

            function renderSummary() {
                var subtotal = 0;
                cart.forEach(function (item) { subtotal += item.price * item.qty; });
                var discount = Math.min(parseFloat(discountInput.value || 0), subtotal);
                var delivery = cart.size ? deliveryCharge() : deliveryCharge();
                document.getElementById('summary-subtotal').textContent = money(subtotal);
                document.getElementById('summary-discount').textContent = '−' + money(discount);
                document.getElementById('summary-delivery').textContent = money(delivery);
                document.getElementById('summary-total').textContent = money(subtotal - discount + delivery);
            }

            function renderCart() {
                cartBody.innerHTML = '';
                var index = 0;

                cart.forEach(function (item) {
                    var row = document.createElement('tr');
                    row.innerHTML =
                        '<td><strong class="pos-cart-product"></strong></td>' +
                        '<td><div class="pos-qty">' +
                        '<button type="button" data-qty-dec="' + item.id + '" aria-label="Decrease quantity"' + (item.qty <= 1 ? ' disabled' : '') + '>−</button>' +
                        '<input type="number" min="1" max="999" value="' + item.qty + '" data-qty="' + item.id + '" aria-label="Quantity">' +
                        '<button type="button" data-qty-inc="' + item.id + '" aria-label="Increase quantity">+</button>' +
                        '</div>' +
                        '<input type="hidden" name="items[' + index + '][product_id]" value="' + item.id + '">' +
                        '<input type="hidden" name="items[' + index + '][qty]" value="' + item.qty + '" data-qty-hidden="' + item.id + '"></td>' +
                        '<td class="pos-cart-each">' + money(item.price) + '</td>' +
                        '<td class="pos-cart-line">' + money(item.price * item.qty) + '</td>' +
                        '<td><button class="btn btn-danger btn-sm" type="button" data-remove="' + item.id + '">Remove</button></td>';
                    row.querySelector('strong').textContent = item.title;
                    cartBody.appendChild(row);
                    index++;
                });

                cartTable.hidden = cart.size === 0;
                cartEmpty.hidden = cart.size !== 0;
                renderSummary();
            }

            function renderResults(query) {
                results.innerHTML = '';
                var q = (query || '').trim().toLowerCase();
                if (!q) {
                    results.hidden = true;
                    return;
                }

                var matches = products
                    .filter(function (product) { return product.title.toLowerCase().indexOf(q) !== -1; })
                    .slice(0, 20);

                if (!matches.length) {
                    var empty = document.createElement('div');
                    empty.className = 'pos-no-results';
                    empty.textContent = 'No product found for "' + query.trim() + '"';
                    results.appendChild(empty);
                    results.hidden = false;
                    return;
                }

                matches.forEach(function (product) {
                    var inCart = cart.get(product.id);

                    var button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'pos-product';

                    if (product.image) {
                        var img = document.createElement('img');
                        img.src = product.image;
                        img.alt = '';
                        img.loading = 'lazy';
                        button.appendChild(img);
                    } else {
                        var thumb = document.createElement('span');
                        thumb.className = 'pos-product-thumb';
                        thumb.textContent = (product.title || 'P').charAt(0).toUpperCase();
                        button.appendChild(thumb);
                    }

                    var main = document.createElement('span');
                    main.className = 'pos-product-main';

                    var title = document.createElement('span');
                    title.className = 'pos-product-title';
                    title.textContent = product.title;
                    title.title = product.title;

                    var price = document.createElement('span');
                    price.className = 'pos-product-price';
                    price.textContent = money(product.price);
                    if (inCart) {
                        var badge = document.createElement('span');
                        badge.className = 'pos-in-cart';
                        badge.textContent = ' · In cart ×' + inCart.qty;
                        price.appendChild(badge);
                    }

                    main.append(title, price);

                    var add = document.createElement('span');
                    add.className = 'pos-product-add';
                    add.textContent = '+';
                    add.setAttribute('aria-hidden', 'true');

                    button.append(main, add);
                    button.setAttribute('aria-label', 'Add ' + product.title + ' to cart');

                    button.addEventListener('click', function (event) {
                        // Keep the dropdown open for adding more products —
                        // re-rendering detaches this button, so the document
                        // click handler would otherwise close the list.
                        event.stopPropagation();
                        var existing = cart.get(product.id);
                        if (existing) {
                            existing.qty++;
                        } else {
                            cart.set(product.id, { id: product.id, title: product.title, price: product.price, qty: 1 });
                        }
                        renderCart();
                        renderResults(searchInput.value);
                        searchInput.focus();
                    });

                    results.appendChild(button);
                });

                results.hidden = false;
            }

            searchInput.addEventListener('input', function () { renderResults(searchInput.value); });
            searchInput.addEventListener('focus', function () { renderResults(searchInput.value); });
            searchInput.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') results.hidden = true;
            });
            document.addEventListener('click', function (event) {
                if (!event.target.closest('.pos-search')) results.hidden = true;
            });

            cartBody.addEventListener('input', function (event) {
                var input = event.target.closest('[data-qty]');
                if (!input) return;
                var item = cart.get(Number(input.getAttribute('data-qty')));
                if (!item) return;
                item.qty = Math.max(1, parseInt(input.value || 1, 10) || 1);
                var hidden = cartBody.querySelector('[data-qty-hidden="' + item.id + '"]');
                if (hidden) hidden.value = item.qty;
                var row = input.closest('tr');
                if (row) row.children[3].textContent = money(item.price * item.qty);
                renderSummary();
            });

            cartBody.addEventListener('change', function (event) {
                var input = event.target.closest('[data-qty]');
                if (!input) return;
                var item = cart.get(Number(input.getAttribute('data-qty')));
                if (item) input.value = item.qty;
            });

            cartBody.addEventListener('click', function (event) {
                var stepButton = event.target.closest('[data-qty-inc], [data-qty-dec]');
                if (stepButton) {
                    var stepId = Number(stepButton.getAttribute('data-qty-inc') || stepButton.getAttribute('data-qty-dec'));
                    var stepItem = cart.get(stepId);
                    if (!stepItem) return;
                    stepItem.qty = stepButton.hasAttribute('data-qty-inc')
                        ? Math.min(999, stepItem.qty + 1)
                        : Math.max(1, stepItem.qty - 1);
                    renderCart();
                    if (!results.hidden) renderResults(searchInput.value);
                    return;
                }

                var button = event.target.closest('[data-remove]');
                if (!button) return;
                cart.delete(Number(button.getAttribute('data-remove')));
                renderCart();
                if (!results.hidden) renderResults(searchInput.value);
            });

            document.querySelectorAll('[data-delivery-area]').forEach(function (button) {
                button.addEventListener('click', function () {
                    deliveryAreaInput.value = button.getAttribute('data-delivery-area');
                    document.querySelectorAll('[data-delivery-area]').forEach(function (other) {
                        var active = other === button;
                        other.classList.toggle('btn-ghost', !active);
                        other.style.background = active ? '' : '#fff';
                    });
                    renderSummary();
                });
            });

            discountInput.addEventListener('input', renderSummary);
            renderCart();
        })();
    </script>
@endsection
