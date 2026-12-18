@extends('layouts.college-admin')

@section('page-title', 'Dashboard')

@section('content')
    @php
        $placementRate = $stats['total_students'] > 0
            ? round($stats['placed_students'] / $stats['total_students'] * 100)
            : 0;
    @endphp

    <section class="hero-card">
        <div class="hero-card__content">
            <p class="hero-card__eyebrow"><span class="dot"></span> Placement cell</p>
            <h2 class="hero-card__title">Your campus, placement-ready.</h2>
            <p class="hero-card__sub">
                {{ $admin->college->name }} · {{ $stats['total_students'] }} students ·
                {{ $stats['total_jobs'] }} company jobs
            </p>
            <div class="hero-card__actions">
                <a href="{{ route('college.jobs.index') }}" class="btn btn--white">
                    <x-icon name="check-circle" /> Review approvals
                    @if ($stats['pending_approvals'] > 0)
                        <span class="badge badge--warning">{{ $stats['pending_approvals'] }}</span>
                    @endif
                </a>
                <a href="{{ route('college.students.index') }}" class="btn btn--ghost-light">
                    <x-icon name="users" /> Manage students
                </a>
            </div>
        </div>
        <div class="hero-card__art" aria-hidden="true">
            <span class="hero-orbit"></span>
            <span class="hero-orb"><x-icon name="building" /></span>
        </div>
    </section>

    <div class="stat-grid">
        <article class="stat">
            <span class="stat__icon stat__icon--sky"><x-icon name="users" /></span>
            <p class="stat__label">Students</p>
            <p class="stat__value">{{ $stats['total_students'] }}</p>
            <p class="stat__meta">Registered at your college</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--emerald"><x-icon name="award" /></span>
            <p class="stat__label">Placed</p>
            <p class="stat__value">{{ $stats['placed_students'] }}</p>
            <p class="stat__meta stat__meta--success">{{ $placementRate }}% placement rate</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--indigo"><x-icon name="briefcase" /></span>
            <p class="stat__label">Company jobs</p>
            <p class="stat__value">{{ $stats['total_jobs'] }}</p>
            <p class="stat__meta">Targeting your campus</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--amber"><x-icon name="clock" /></span>
            <p class="stat__label">Pending approvals</p>
            <p class="stat__value">{{ $stats['pending_approvals'] }}</p>
            <p class="stat__meta {{ $stats['pending_approvals'] > 0 ? 'stat__meta--warning' : '' }}">
                {{ $stats['pending_approvals'] > 0 ? 'Waiting on you' : 'All caught up' }}
            </p>
        </article>
    </div>

    <div class="grid grid-main">
        <section class="card">
            <div class="card__head">
                <div>
                    <h3 class="card__title">Placement progress</h3>
                    <p class="card__sub">Students placed against total strength</p>
                </div>
                <span class="badge badge--accent">{{ $placementRate }}%</span>
            </div>
            <div class="card__body">
                <div class="progress">
                    <span class="progress__bar" style="width: {{ $placementRate }}%"></span>
                </div>
                <div class="profile-list mt-6">
                    <div class="profile-row">
                        <dt>Placed students</dt>
                        <dd>{{ $stats['placed_students'] }}</dd>
                    </div>
                    <div class="profile-row">
                        <dt>Yet to be placed</dt>
                        <dd>{{ max(0, $stats['total_students'] - $stats['placed_students']) }}</dd>
                    </div>
                    <div class="profile-row">
                        <dt>Total students</dt>
                        <dd>{{ $stats['total_students'] }}</dd>
                    </div>
                </div>
                <div class="page-actions mt-6">
                    <a href="{{ route('college.reports.index') }}" class="btn btn--sm">
                        <x-icon name="chart" /> Full placement report
                    </a>
                </div>
            </div>
        </section>

        <div class="stack">
            <section class="card">
                <div class="card__head">
                    <div>
                        <h3 class="card__title">Action queue</h3>
                        <p class="card__sub">Jobs waiting for your approval</p>
                    </div>
                    <a href="{{ route('college.jobs.index') }}" class="link-arrow">Open</a>
                </div>
                <div class="card__body">
                    @if ($stats['pending_approvals'] > 0)
                        <div class="attention">
                            <div class="attention__item">
                                <span class="attention__icon stat__icon--amber"><x-icon name="clock" /></span>
                                <div class="attention__body">
                                    <p class="attention__title">{{ $stats['pending_approvals'] }} job{{ $stats['pending_approvals'] === 1 ? '' : 's' }} pending</p>
                                    <p class="attention__text">Approve or reject company postings so students can see them.</p>
                                </div>
                                <a href="{{ route('college.jobs.index') }}" class="btn btn--sm btn--primary">Review</a>
                            </div>
                        </div>
                    @else
                        <div class="empty">
                            <span class="empty__icon"><x-icon name="check-circle" /></span>
                            <p class="empty__title">No pending approvals</p>
                            <p class="empty__text">Every job targeted at your college has been reviewed.</p>
                        </div>
                    @endif
                </div>
            </section>

            <section class="card">
                <div class="card__head">
                    <h3 class="card__title">Quick actions</h3>
                </div>
                <div class="card__body">
                    <div class="quick-grid">
                        <a href="{{ route('college.notifications.create') }}" class="quick">
                            <span class="quick__icon"><x-icon name="bell" /></span>
                            <span>
                                <span class="quick__title">Send announcement</span>
                                <span class="quick__text">Notify all students</span>
                            </span>
                        </a>
                        <a href="{{ route('college.blacklist.index') }}" class="quick">
                            <span class="quick__icon"><x-icon name="ban" /></span>
                            <span>
                                <span class="quick__title">Blacklist</span>
                                <span class="quick__text">Block a company</span>
                            </span>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
