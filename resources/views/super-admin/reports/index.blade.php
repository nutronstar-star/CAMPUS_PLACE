@extends('layouts.super-admin')

@section('page-title', 'National reports')

@section('content')
    <div class="page-bar">
        <p class="page-sub">Aggregated placement statistics across every verified college in India.</p>
    </div>

    <div class="stat-grid stat-grid--3">
        <article class="stat">
            <span class="stat__icon stat__icon--indigo"><x-icon name="award" /></span>
            <p class="stat__label">Total students placed</p>
            <p class="stat__value">{{ number_format($totalPlaced) }}</p>
            <p class="stat__meta">Across all colleges</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--emerald"><x-icon name="wallet" /></span>
            <p class="stat__label">Highest package</p>
            <p class="stat__value">₹{{ number_format($highestPackage) }}</p>
            <p class="stat__meta">Per annum</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--sky"><x-icon name="chart" /></span>
            <p class="stat__label">Average package</p>
            <p class="stat__value">₹{{ number_format($averagePackage) }}</p>
            <p class="stat__meta">Per annum</p>
        </article>
    </div>

    <section class="card mb-6">
        <div class="card__head">
            <div>
                <h3 class="card__title">State-wise breakdown</h3>
                <p class="card__sub">Placement performance by state</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>State</th>
                        <th class="num">Colleges</th>
                        <th class="num">Total students</th>
                        <th class="num">Placed</th>
                        <th class="num">Placement rate</th>
                        <th class="num">Avg package</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stateStats as $stat)
                        <tr>
                            <td><div class="cell-title">{{ $stat['state'] }}</div></td>
                            <td class="num">{{ $stat['total_colleges'] }}</td>
                            <td class="num">{{ $stat['total_students'] }}</td>
                            <td class="num"><strong>{{ $stat['placed_students'] }}</strong></td>
                            <td class="num">
                                <span class="badge {{ $stat['placement_rate'] >= 50 ? 'badge--success' : ($stat['placement_rate'] > 0 ? 'badge--warning' : 'badge--neutral') }}">
                                    {{ $stat['placement_rate'] }}%
                                </span>
                            </td>
                            <td class="num">₹{{ number_format($stat['avg_package']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="table-empty">No placement data available yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card">
        <div class="card__body export-bar">
            <div>
                <h3 class="card__title">Export data</h3>
                <p class="card__sub">Download CSV reports. Both open directly in Excel, Google Sheets or LibreOffice.</p>
            </div>
            <div class="page-actions">
                <a href="{{ route('super.reports.export.national') }}" class="btn btn--primary">
                    <x-icon name="download" /> State-wise CSV
                </a>
                <a href="{{ route('super.reports.export.placements') }}" class="btn">
                    <x-icon name="download" /> Placement records CSV
                </a>
            </div>
        </div>
    </section>
@endsection
