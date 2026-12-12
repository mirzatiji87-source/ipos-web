@extends('layouts.app')

@section('title', $module['title'] . ' | iPos Web')
@section('breadcrumb', $module['title'])
@section('page_heading', $module['title'])

@section('content')

    <style>
        .master-data-groups {
            display: grid;
            gap: 20px;
            margin-top: 22px;
        }

        .master-data-section {
            background: #fff;
            border: 1px solid #e1e7ef;
            border-radius: 10px;
            padding: 20px;
            min-width: 0;
        }

        .master-data-section-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid #e8edf3;
            padding-bottom: 13px;
            margin-bottom: 15px;
        }

        .master-data-section-heading h2 {
            font-size: 16px;
            font-weight: 700;
            color: #263b53;
            margin: 0;
        }

        .group-marker {
            width: 5px;
            height: 24px;
            border-radius: 5px;
            background: #3b82f6;
            flex-shrink: 0;
        }

        .master-data-section:nth-child(2) .group-marker {
            background: #16a34a;
        }

        .master-data-section:nth-child(3) .group-marker {
            background: #d97706;
        }

        .master-data-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr));
            gap: 12px;
        }

        .feature-link {
            display: block;
            color: inherit;
            text-decoration: none;
            transition: .2s ease;
        }

        .feature-link:hover {
            background: #f1f5f9;
            border-color: #76a8e7;
            transform: translateY(-2px);
        }

        .feature-item {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .feature-item small {
            line-height: 1.5;
        }

        @media (max-width: 680px) {
            .master-data-section {
                padding: 14px;
            }

            .master-data-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <p class="page-description">
        {{ $module['description'] }}
    </p>

    @php
        $slug = request()->route('slug');

        $groups = $slug === 'master-data'
            ? ($module['groups'] ?? ['Daftar Menu' => $module['items']])
            : ['Daftar Menu' => $module['items']];
    @endphp

    @if($slug !== 'master-data')
        <h2 class="section-title">Daftar Menu</h2>
    @endif

    <div class="{{ $slug === 'master-data' ? 'master-data-groups' : 'feature-list' }}">

        @foreach($groups as $groupTitle => $items)

            @php
                $groupIndex = $loop->index;
            @endphp

            @if($slug === 'master-data')
                <section class="master-data-section">

                    <div class="master-data-section-heading">
                        <span class="group-marker"></span>
                        <h2>{{ $groupTitle }}</h2>
                    </div>

                    <div class="master-data-grid">
            @endif

                    @foreach($items as $index => $item)

                        @php
                            $link = (config('ipos_links', []))[$slug . '|' . $item] ?? null;

                            $action = $link['action'] ?? 'view';

                            $featureId = $slug === 'master-data'
                                ? 'feature-' . $groupIndex . '-' . $index
                                : 'feature-' . $index;
                        @endphp

                        @if($link && auth()->user()->hasPermission($link['permission'], $action))

                            <a href="{{ route($link['route']) }}" class="feature-item feature-link" id="{{ $featureId }}">

                                {{ $item }}

                                <small>
                                    Buka halaman {{ $item }}
                                </small>
                            </a>

                        @else

                            <div class="feature-item" id="{{ $featureId }}">
                                {{ $item }}

                                <small>
                                    Antarmuka dalam tahap pengembangan
                                </small>
                            </div>

                        @endif

                    @endforeach

                    @if($slug === 'master-data')
                            </div>
                        </section>
                    @endif

        @endforeach

    </div>

    <div class="notice">
        Halaman ini merupakan kerangka antarmuka.
        Fungsi masing-masing menu akan direplikasi secara bertahap
        berdasarkan aplikasi desktop iPos.
    </div>

@endsection