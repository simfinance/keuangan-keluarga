@extends('layouts.dashboard')

@section('title', 'Lainnya')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/other.css') }}">
<style>
    .other-menu-form {
        display: flex;
        min-width: 0;
        margin: 0;
    }

    .other-menu-logout {
        width: 100%;
        font: inherit;
        color: inherit;
        text-align: left;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
    }

    .other-menu-logout:focus-visible {
        outline: 2px solid #d6b25e;
        outline-offset: 3px;
    }

    .other-menu-logout .other-menu-content {
        min-width: 0;
    }
</style>
@endsection

@section('content')

<div class="other-page">

    <div class="other-header">
        <div>
            <span class="other-eyebrow">MENU</span>
            <h1>Lainnya</h1>
            <p>Kelola fitur tambahan keuangan keluarga.</p>
        </div>
    </div>

    <section class="other-menu-section">
        <div class="other-section-heading">
            <div>
                <h2>Menu Keuangan</h2>
                <span>Fitur pengelolaan keluarga</span>
            </div>
        </div>

        <div class="other-menu-grid">

            @foreach($menus as $menu)

                @if(($menu['key'] ?? '') === 'logout')

                    <form method="POST" action="{{ route('logout') }}" class="other-menu-form">
                        @csrf

                        <button type="submit" class="other-menu-card other-menu-logout">
                            <div class="other-menu-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M10 17l5-5-5-5"></path>
                                    <path d="M15 12H3"></path>
                                    <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"></path>
                                </svg>
                            </div>

                            <div class="other-menu-content">
                                <div class="other-menu-title-row">
                                    <h3>{{ $menu['title'] }}</h3>
                                </div>
                                <p>{{ $menu['description'] }}</p>
                            </div>

                            <div class="other-menu-arrow">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path d="M5 12h14"></path>
                                    <path d="M13 6l6 6-6 6"></path>
                                </svg>
                            </div>
                        </button>
                    </form>

                @elseif($menu['available'] && $menu['route'])

                    <a href="{{ route($menu['route']) }}" class="other-menu-card">

                        <div class="other-menu-icon">

                            @if($menu['icon'] === 'category')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <rect x="4" y="4" width="6" height="6" rx="1"></rect>
                                    <rect x="14" y="4" width="6" height="6" rx="1"></rect>
                                    <rect x="4" y="14" width="6" height="6" rx="1"></rect>
                                    <rect x="14" y="14" width="6" height="6" rx="1"></rect>
                                </svg>
                            @elseif($menu['icon'] === 'debt')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M7 7h10"></path>
                                    <path d="M7 12h7"></path>
                                    <path d="M7 17h5"></path>
                                    <path d="M17 15l3 3-3 3"></path>
                                    <path d="M20 18h-6"></path>
                                </svg>
                            @elseif($menu['icon'] === 'income')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M12 19V5"></path>
                                    <path d="M6 11l6-6 6 6"></path>
                                    <path d="M5 19h14"></path>
                                </svg>
                            @elseif($menu['icon'] === 'expense')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M12 5v14"></path>
                                    <path d="M6 13l6 6 6-6"></path>
                                    <path d="M5 5h14"></path>
                                </svg>
                            @elseif($menu['icon'] === 'saving')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <rect x="3" y="6" width="18" height="13" rx="2"></rect>
                                    <path d="M7 6V4h10v2"></path>
                                    <path d="M7 12h10"></path>
                                    <path d="M9 16h6"></path>
                                </svg>
                            @elseif($menu['icon'] === 'settings')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-1.8 1.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6v.1h-2.5V20a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1-1.8-1.8.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.6-1H4v-2.5h.1a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9l-.1-.1 1.8-1.8.1.1a1.7 1.7 0 0 0 1.9.3 1.7 1.7 0 0 0 1-1.6V4h2.5v.1a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1 1.8 1.8-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1h.1v2.5h-.1a1.7 1.7 0 0 0-1.6 1z"></path>
                                </svg>
                            @endif

                        </div>

                        <div class="other-menu-content">
                            <div class="other-menu-title-row">
                                <h3>{{ $menu['title'] }}</h3>
                                @if(!$menu['available'])
                                    <span class="other-menu-badge">Segera</span>
                                @endif
                            </div>
                            <p>{{ $menu['description'] }}</p>
                        </div>

                        <div class="other-menu-arrow">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path d="M5 12h14"></path>
                                <path d="M13 6l6 6-6 6"></path>
                            </svg>
                        </div>

                    </a>

                @else

                    <div class="other-menu-card is-disabled" data-menu-coming-soon>
                        <div class="other-menu-icon">
                            @if($menu['icon'] === 'category')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <rect x="4" y="4" width="6" height="6" rx="1"></rect>
                                    <rect x="14" y="4" width="6" height="6" rx="1"></rect>
                                    <rect x="4" y="14" width="6" height="6" rx="1"></rect>
                                    <rect x="14" y="14" width="6" height="6" rx="1"></rect>
                                </svg>
                            @elseif($menu['icon'] === 'settings')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-1.8 1.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6v.1h-2.5V20a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1-1.8-1.8.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.6-1H4v-2.5h.1a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9l-.1-.1 1.8-1.8.1.1a1.7 1.7 0 0 0 1.9.3 1.7 1.7 0 0 0 1-1.6V4h2.5v.1a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1 1.8 1.8-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1h.1v2.5h-.1a1.7 1.7 0 0 0-1.6 1z"></path>
                                </svg>
                            @endif
                        </div>

                        <div class="other-menu-content">
                            <div class="other-menu-title-row">
                                <h3>{{ $menu['title'] }}</h3>
                                <span class="other-menu-badge">Segera</span>
                            </div>
                            <p>{{ $menu['description'] }}</p>
                        </div>

                        <div class="other-menu-arrow"><span>•••</span></div>
                    </div>

                @endif

            @endforeach

        </div>
    </section>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-menu-coming-soon]').forEach(function (menu) {
        menu.addEventListener('click', function () {
            menu.classList.remove('is-clicked');
            void menu.offsetWidth;
            menu.classList.add('is-clicked');
        });
    });
});
</script>
@endsection
