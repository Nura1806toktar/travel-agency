@extends('layouts.app')

@section('content')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --clr-bg: #0d0f1a;
            --clr-surface: #141624;
            --clr-card: #1a1e30;
            --clr-card-hover: #1f2438;
            --clr-border: rgba(255,255,255,0.07);
            --clr-border-glow: rgba(99, 179, 237, 0.25);
            --clr-accent: #63b3ed;
            --clr-accent2: #81e6d9;
            --clr-text: #e8eaf0;
            --clr-muted: #7a7f9a;
            --clr-danger: #fc8181;
            --clr-success: #68d391;
            --clr-warn: #f6ad55;
            --font-display: 'Syne', sans-serif;
            --font-body: 'DM Sans', sans-serif;
        }

        body {
            background: var(--clr-bg);
            font-family: var(--font-body);
            color: var(--clr-text);
            min-height: 100vh;
        }

        .countries-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem 4rem;
        }

        /* ── Header ── */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 2.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .header-left {
            position: relative;
        }

        .header-eyebrow {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--clr-accent);
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .header-eyebrow::before {
            content: '';
            width: 24px;
            height: 1px;
            background: var(--clr-accent);
            display: inline-block;
        }

        .page-title {
            font-family: var(--font-display);
            font-size: 2.4rem;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #e8eaf0 30%, var(--clr-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
        }

        .page-title span {
            font-weight: 400;
            opacity: 0.6;
        }

        /* ── Add button ── */
        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.65rem 1.4rem;
            background: var(--clr-accent);
            color: #0d0f1a;
            border-radius: 12px;
            font-family: var(--font-body);
            font-weight: 500;
            font-size: 0.9rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 20px rgba(99, 179, 237, 0.3);
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(99, 179, 237, 0.45);
            color: #0d0f1a;
            text-decoration: none;
        }

        .btn-add svg {
            width: 16px;
            height: 16px;
        }

        /* ── Toolbar ── */
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .count-badge {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--clr-muted);
            background: var(--clr-surface);
            border: 1px solid var(--clr-border);
            border-radius: 999px;
            padding: 4px 14px;
        }

        .count-badge strong {
            color: var(--clr-text);
            font-family: var(--font-display);
        }

        /* ── Search ── */
        .search-form {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-icon {
            position: absolute;
            left: 12px;
            color: var(--clr-muted);
            pointer-events: none;
            width: 16px;
            height: 16px;
        }

        .search-input {
            background: var(--clr-surface);
            border: 1px solid var(--clr-border);
            border-radius: 10px;
            color: var(--clr-text);
            font-family: var(--font-body);
            font-size: 0.875rem;
            padding: 0.55rem 1rem 0.55rem 2.25rem;
            width: 220px;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        .search-input::placeholder { color: var(--clr-muted); }

        .search-input:focus {
            border-color: var(--clr-accent);
            box-shadow: 0 0 0 3px rgba(99,179,237,0.12);
        }

        .search-btn {
            position: absolute;
            right: 6px;
            background: rgba(99,179,237,0.15);
            border: none;
            border-radius: 6px;
            color: var(--clr-accent);
            cursor: pointer;
            font-size: 0.75rem;
            padding: 4px 8px;
            font-weight: 500;
            transition: background 0.2s;
        }

        .search-btn:hover {
            background: rgba(99,179,237,0.25);
        }

        /* ── Alert ── */
        .alert-success {
            background: rgba(104, 211, 145, 0.1);
            border: 1px solid rgba(104, 211, 145, 0.3);
            border-radius: 10px;
            color: var(--clr-success);
            padding: 0.75rem 1.25rem;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
        }

        /* ── Grid ── */
        .countries-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1rem;
        }

        /* ── Card ── */
        .country-card {
            background: var(--clr-card);
            border: 1px solid var(--clr-border);
            border-radius: 16px;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
            animation: fadeUp 0.4s ease both;
            position: relative;
            overflow: hidden;
        }

        .country-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(99,179,237,0.04) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.25s;
            pointer-events: none;
        }

        .country-card:hover {
            transform: translateY(-3px);
            border-color: var(--clr-border-glow);
            box-shadow: 0 12px 32px rgba(0,0,0,0.3), 0 0 0 1px rgba(99,179,237,0.08);
        }

        .country-card:hover::before {
            opacity: 1;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* stagger */
        .country-card:nth-child(1)  { animation-delay: 0.05s; }
        .country-card:nth-child(2)  { animation-delay: 0.08s; }
        .country-card:nth-child(3)  { animation-delay: 0.11s; }
        .country-card:nth-child(4)  { animation-delay: 0.14s; }
        .country-card:nth-child(5)  { animation-delay: 0.17s; }
        .country-card:nth-child(6)  { animation-delay: 0.20s; }
        .country-card:nth-child(7)  { animation-delay: 0.23s; }
        .country-card:nth-child(8)  { animation-delay: 0.26s; }
        .country-card:nth-child(9)  { animation-delay: 0.29s; }

        /* ── Flag ── */
        .flag-wrap {
            flex-shrink: 0;
            width: 58px;
            height: 40px;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid var(--clr-border);
            background: var(--clr-surface);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .flag-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* ── Card body ── */
        .card-info {
            flex: 1;
            min-width: 0;
        }

        .card-name {
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 1rem;
            color: var(--clr-text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin: 0 0 3px;
        }

        .card-id {
            font-size: 0.72rem;
            color: var(--clr-muted);
            font-weight: 300;
            letter-spacing: 0.05em;
        }

        /* ── Actions ── */
        .card-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 9px;
            border: 1px solid var(--clr-border);
            background: transparent;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.18s, border-color 0.18s, transform 0.15s;
            color: var(--clr-muted);
        }

        .btn-icon svg { width: 15px; height: 15px; }

        .btn-icon:hover { transform: scale(1.08); }

        .btn-icon-edit:hover {
            background: rgba(246, 173, 85, 0.12);
            border-color: rgba(246, 173, 85, 0.4);
            color: var(--clr-warn);
        }

        .btn-icon-delete:hover {
            background: rgba(252, 129, 129, 0.12);
            border-color: rgba(252, 129, 129, 0.4);
            color: var(--clr-danger);
        }

        /* ── Empty ── */
        .empty-state {
            grid-column: 1/-1;
            text-align: center;
            padding: 5rem 2rem;
            color: var(--clr-muted);
        }

        .empty-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.4;
        }

        .empty-state p {
            font-size: 0.95rem;
        }

        /* ── Decorative dots ── */
        .page-decor {
            position: fixed;
            top: 0; right: 0;
            width: 600px; height: 600px;
            background: radial-gradient(circle at 80% 20%, rgba(99,179,237,0.05) 0%, transparent 60%);
            pointer-events: none;
            z-index: 0;
        }
    </style>

    <div class="page-decor"></div>

    <div class="countries-wrapper">

        {{-- Header --}}
        <div class="page-header">
            <div class="header-left">
                <div class="header-eyebrow">Геодеректер базасы</div>
                <h1 class="page-title">Елдер <span>тізімі</span></h1>
            </div>
            <a href="{{ route('countries.create') }}" class="btn-add">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Ел қосу
            </a>
        </div>

        {{-- Success alert --}}
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        {{-- Toolbar --}}
        <div class="toolbar">
        <span class="count-badge">
            Барлығы: <strong>{{ $countries->count() }}</strong> ел
        </span>

            <form action="{{ route('countries.index') }}" method="GET" class="search-form">
                <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
                </svg>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="search-input"
                    placeholder="Іздеу..."
                    autocomplete="off">
                <button type="submit" class="search-btn">↵</button>
            </form>
        </div>

        {{-- Grid --}}
        <div class="countries-grid">
            @if($countries->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">🌐</div>
                    <p>Елдер табылмады</p>
                </div>
            @else
                @foreach($countries as $country)
                    @php
                        $flag = strtolower(substr($country->name, 0, 2));
                    @endphp
                    <div class="country-card">
                        <div class="flag-wrap">
                            <img
                                src="https://flagcdn.com/w80/{{ $flag }}.png"
                                onerror="this.src='https://flagcdn.com/w80/un.png';"
                                alt="{{ $country->name }} туы"
                                loading="lazy">
                        </div>

                        <div class="card-info">
                            <div class="card-name">{{ $country->name }}</div>
                            <div class="card-id">#{{ str_pad($country->id, 4, '0', STR_PAD_LEFT) }}</div>
                        </div>

                        <div class="card-actions">
                            <a href="{{ route('countries.edit', $country) }}" class="btn-icon btn-icon-edit" title="Өңдеу">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                                </svg>
                            </a>

                            <form action="{{ route('countries.destroy', $country) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button
                                    type="submit"
                                    class="btn-icon btn-icon-delete"
                                    title="Жою"
                                    onclick="return confirm('{{ $country->name }} елін жоюға сенімдісіз бе?')">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

    </div>

@endsection
