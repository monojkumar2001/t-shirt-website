@extends('layouts.admin')

@section('title', 'Theme colors')
@section('heading', 'Theme colors')
@section('subheading', 'Change Vitrine room colors from admin')

@section('content')
    <div class="card">
        <form method="POST" action="{{ route('admin.theme.update') }}" id="theme-form">
            @csrf
            @method('PUT')

            <div class="color-grid">
                @foreach ($labels as $key => $label)
                    @php $value = old($key, $theme[$key] ?? '#000000'); @endphp
                    <div class="color-card">
                        <div style="display:flex;justify-content:space-between;gap:.5rem;">
                            <strong>{{ $label }}</strong>
                            <span class="help">--vs-{{ str_replace('_', '-', $key) }}</span>
                        </div>
                        <input
                            type="color"
                            value="{{ $value }}"
                            data-target="{{ $key }}"
                            aria-label="{{ $label }} picker"
                        >
                        <div class="color-row">
                            <input
                                type="text"
                                id="{{ $key }}"
                                name="{{ $key }}"
                                value="{{ $value }}"
                                pattern="^#[0-9A-Fa-f]{6}$"
                                required
                                style="background:#0b0e14;color:#ffffff;border:1px solid rgba(255,255,255,.22);font-weight:700;font-family:ui-monospace,Consolas,monospace;letter-spacing:.04em;"
                            >
                        </div>
                        @error($key)<div class="help" style="color:#9b2c2c;">{{ $message }}</div>@enderror
                    </div>
                @endforeach
            </div>

            <div class="actions" style="margin-top:1.2rem;">
                <button class="btn" type="submit">Save theme</button>
                <a class="btn btn-ghost" href="{{ url('/api/theme') }}" target="_blank" rel="noreferrer">Preview API</a>
            </div>
        </form>
    </div>

    <script>
        document.querySelectorAll('input[type="color"][data-target]').forEach((picker) => {
            const input = document.getElementById(picker.dataset.target);
            picker.addEventListener('input', () => { input.value = picker.value.toUpperCase(); });
            input.addEventListener('input', () => {
                if (/^#[0-9A-Fa-f]{6}$/.test(input.value)) picker.value = input.value;
            });
        });
    </script>
@endsection
