@extends('layouts.college-admin')

@section('page-title', 'Placement reports')

@section('content')
    <div class="page-bar">
        <p class="page-sub">Department-wise, company-wise and package analytics for your college.</p>
        <div class="page-actions">
            <form method="GET" class="inline-form">
                <label class="label" for="year">Year</label>
                <select id="year" name="year" onchange="this.form.submit()" class="select select--auto">
                    <option value="">All years</option>
                    @foreach ($years as $y)
                        <option value="{{ $y }}" @selected($year == $y)>{{ $y }}</option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <div class="stat-grid">
        <article class="stat">
            <span class="stat__icon stat__icon--sky"><x-icon name="users" /></span>
            <p class="stat__label">Total students</p>
            <p class="stat__value">{{ $stats['total_students'] }}</p>
            <p class="stat__meta">Eligible strength</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--emerald"><x-icon name="award" /></span>
            <p class="stat__label">Placed students</p>
            <p class="stat__value">{{ $stats['placed_students'] }}</p>
            <p class="stat__meta stat__meta--success">{{ $stats['placement_rate'] }}% placement rate</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--amber"><x-icon name="wallet" /></span>
            <p class="stat__label">Highest package</p>
            <p class="stat__value">₹{{ number_format($stats['highest_package']) }}</p>
            <p class="stat__meta">Per annum</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--indigo"><x-icon name="chart" /></span>
            <p class="stat__label">Average / median</p>
            <p class="stat__value">₹{{ number_format($stats['average_package']) }}</p>
            <p class="stat__meta">Median ₹{{ number_format($stats['median_package']) }}</p>
        </article>
    </div>

    <section class="card mb-6">
        <div class="card__body export-bar">
            <div>
                <h3 class="card__title">Export reports</h3>
                <p class="card__sub">Download CSV files. Open directly in Excel, Google Sheets or LibreOffice.</p>
            </div>
            <div class="page-actions">
                <a href="{{ route('college.reports.export', ['year' => $year]) }}" class="btn btn--primary">
                    <x-icon name="download" /> Placement records CSV
                </a>
                <a href="{{ route('college.reports.export-departments', ['year' => $year]) }}" class="btn">
                    <x-icon name="download" /> Department summary CSV
                </a>
            </div>
        </div>
    </section>

    <div class="grid grid-2 mb-6">
        <section class="card">
            <div class="card__head">
                <div>
                    <h3 class="card__title">Department-wise placement</h3>
                    <p class="card__sub">Placed vs total students per department</p>
                </div>
            </div>
            <div class="table-wrap">
                <table class="data-table data-table--compact">
                    <thead>
                        <tr>
                            <th>Department</th>
                            <th class="num">Students</th>
                            <th class="num">Placed</th>
                            <th class="num">Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($deptStats as $d)
                            <tr>
                                <td>
                                    <div class="cell-title">{{ $d['name'] }}</div>
                                    <div class="cell-sub">{{ $d['code'] }}</div>
                                </td>
                                <td class="num">{{ $d['total'] }}</td>
                                <td class="num"><strong>{{ $d['placed'] }}</strong></td>
                                <td class="num">
                                    <span class="badge {{ $d['rate'] >= 50 ? 'badge--success' : ($d['rate'] > 0 ? 'badge--warning' : 'badge--neutral') }}">
                                        {{ $d['rate'] }}%
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="table-empty">No departments found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <div class="card__head">
                <div>
                    <h3 class="card__title">Company-wise hiring</h3>
                    <p class="card__sub">Top recruiters at your campus</p>
                </div>
            </div>
            <div class="table-wrap">
                <table class="data-table data-table--compact">
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th class="num">Hires</th>
                            <th class="num">Avg package</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($companyStats as $c)
                            <tr>
                                <td><div class="cell-title">{{ $c['name'] }}</div></td>
                                <td class="num"><strong>{{ $c['hires'] }}</strong></td>
                                <td class="num">₹{{ number_format($c['avg_package']) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="table-empty">No hiring recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <section class="card">
        <div class="card__head">
            <div>
                <h3 class="card__title">Placement records</h3>
                <p class="card__sub">{{ $placements->count() }} record{{ $placements->count() === 1 ? '' : 's' }} · created automatically when a student accepts an offer</p>
            </div>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Dept</th>
                        <th>Company</th>
                        <th>Job</th>
                        <th class="num">Package</th>
                        <th class="num">Year</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($placements as $p)
                        <tr>
                            <td>
                                <div class="cell-title">{{ $p->student->user->name ?? '—' }}</div>
                                <div class="cell-sub mono">{{ $p->student->enrollment_no ?? '' }}</div>
                            </td>
                            <td>{{ $p->student->department->code ?? '—' }}</td>
                            <td>{{ $p->company->name ?? '—' }}</td>
                            <td>{{ $p->job->title ?? '—' }}</td>
                            <td class="num"><strong>₹{{ number_format($p->package) }}</strong></td>
                            <td class="num">{{ $p->placement_year }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">
                                <div class="empty">
                                    <span class="empty__icon"><x-icon name="award" /></span>
                                    <p class="empty__title">No placement records yet</p>
                                    <p class="empty__text">Records appear automatically when a student accepts an offer.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
