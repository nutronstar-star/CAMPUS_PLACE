@extends('layouts.super-admin')

@section('page-title', 'Dashboard')

@section('content')
    @php
        $pendingTotal = $stats['pending_colleges'] + $stats['pending_companies'];
        $applicationReach = $stats['total_students'] > 0
            ? min(100, round($stats['total_applications'] / max(1, $stats['total_students']) * 10))
            : 0;
    @endphp

    <section class="hero-card">
        <div class="hero-card__content">
            <p class="hero-card__eyebrow"><span class="dot"></span> National oversight</p>
            <h2 class="hero-card__title">The whole network, in one view.</h2>
            <p class="hero-card__sub">
                {{ $stats['total_colleges'] }} colleges · {{ $stats['total_companies'] }} companies ·
                {{ $stats['total_students'] }} students · {{ $stats['total_jobs'] }} jobs
            </p>
            <div class="hero-card__actions">
                <a href="{{ route('super.colleges.index') }}" class="btn btn--white">
                    <x-icon name="graduation" /> Review colleges
                </a>
                <a href="{{ route('super.companies.index') }}" class="btn btn--ghost-light">
                    <x-icon name="briefcase" /> Review companies
                </a>
            </div>
        </div>
        <div class="hero-card__art" aria-hidden="true">
            <span class="hero-orbit"></span>
            <span class="hero-orb"><x-icon name="globe" /></span>
        </div>
    </section>

    <div class="stat-grid">
        <article class="stat">
            <span class="stat__icon stat__icon--indigo"><x-icon name="graduation" /></span>
            <p class="stat__label">Colleges</p>
            <p class="stat__value">{{ $stats['total_colleges'] }}</p>
            <p class="stat__meta {{ $stats['pending_colleges'] > 0 ? 'stat__meta--warning' : '' }}">
                {{ $stats['pending_colleges'] }} pending verification
            </p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--sky"><x-icon name="briefcase" /></span>
            <p class="stat__label">Companies</p>
            <p class="stat__value">{{ $stats['total_companies'] }}</p>
            <p class="stat__meta {{ $stats['pending_companies'] > 0 ? 'stat__meta--warning' : '' }}">
                {{ $stats['pending_companies'] }} pending approval
            </p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--blue"><x-icon name="users" /></span>
            <p class="stat__label">Students</p>
            <p class="stat__value">{{ $stats['total_students'] }}</p>
            <p class="stat__meta">Across all colleges</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--orange"><x-icon name="chart" /></span>
            <p class="stat__label">Jobs</p>
            <p class="stat__value">{{ $stats['total_jobs'] }}</p>
            <p class="stat__meta">{{ $stats['total_applications'] }} applications</p>
        </article>
    </div>

    <div class="grid grid-main">
        <section class="card">
            <div class="card__head">
                <div>
                    <h3 class="card__title">Needs your attention</h3>
                    <p class="card__sub">{{ $pendingTotal }} item{{ $pendingTotal === 1 ? '' : 's' }} waiting on verification</p>
                </div>
                @if ($pendingTotal > 0)
                    <span class="badge badge--warning"><span class="dot"></span> Action queue</span>
                @endif
            </div>
            <div class="card__body">
                @if ($pendingTotal > 0)
                    <div class="attention">
                        @if ($stats['pending_colleges'] > 0)
                            <div class="attention__item">
                                <span class="attention__icon stat__icon--indigo"><x-icon name="graduation" /></span>
                                <div class="attention__body">
                                    <p class="attention__title">{{ $stats['pending_colleges'] }} college{{ $stats['pending_colleges'] === 1 ? '' : 's' }} awaiting verification</p>
                                    <p class="attention__text">Check AICTE / UGC documents before activating the TPO account.</p>
                                </div>
                                <a href="{{ route('super.colleges.index') }}" class="btn btn--sm btn--primary">Review</a>
                            </div>
                        @endif

                        @if ($stats['pending_companies'] > 0)
                            <div class="attention__item">
                                <span class="attention__icon stat__icon--sky"><x-icon name="briefcase" /></span>
                                <div class="attention__body">
                                    <p class="attention__title">{{ $stats['pending_companies'] }} compan{{ $stats['pending_companies'] === 1 ? 'y' : 'ies' }} awaiting approval</p>
                                    <p class="attention__text">Verify HR contacts and company details before they can post jobs.</p>
                                </div>
                                <a href="{{ route('super.companies.index') }}" class="btn btn--sm btn--primary">Review</a>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="empty">
                        <span class="empty__icon"><x-icon name="check-circle" /></span>
                        <p class="empty__title">The queue is clear</p>
                        <p class="empty__text">Every college and company has been reviewed. New registrations will appear here.</p>
                    </div>
                @endif
            </div>
        </section>

        <div class="stack">
            <section class="card">
                <div class="card__head">
                    <div>
                        <h3 class="card__title">Platform pulse</h3>
                        <p class="card__sub">Adoption across the network</p>
                    </div>
                    <a href="{{ route('super.reports.index') }}" class="link-arrow">Reports</a>
                </div>
                <div class="card__body">
                    <dl class="profile-list">
                        <div class="profile-row">
                            <dt>Students registered</dt>
                            <dd>{{ number_format($stats['total_students']) }}</dd>
                        </div>
                        <div class="profile-row">
                            <dt>Active job listings</dt>
                            <dd>{{ number_format($stats['total_jobs']) }}</dd>
                        </div>
                        <div class="profile-row">
                            <dt>Applications submitted</dt>
                            <dd>{{ number_format($stats['total_applications']) }}</dd>
                        </div>
                        <div class="profile-row">
                            <dt>Applications per student</dt>
                            <dd>{{ $stats['total_students'] > 0 ? number_format($stats['total_applications'] / $stats['total_students'], 1) : '0.0' }}</dd>
                        </div>
                    </dl>
                    <div class="progress mt-6">
                        <span class="progress__bar" style="width: {{ $applicationReach }}%"></span>
                    </div>
                    <p class="hint mt-2">Engagement index based on applications per student.</p>
                </div>
            </section>

            <section class="card">
                <div class="card__head">
                    <h3 class="card__title">Quick actions</h3>
                </div>
                <div class="card__body">
                    <div class="quick-grid">
                        <a href="{{ route('super.reports.index') }}" class="quick">
                            <span class="quick__icon"><x-icon name="chart" /></span>
                            <span>
                                <span class="quick__title">National reports</span>
                                <span class="quick__text">State-wise analytics</span>
                            </span>
                        </a>
                        <a href="{{ route('super.audit.index') }}" class="quick">
                            <span class="quick__icon"><x-icon name="shield" /></span>
                            <span>
                                <span class="quick__title">Audit logs</span>
                                <span class="quick__text">Security trail</span>
                            </span>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
