@extends('layouts.company')

@section('page-title', 'Dashboard')

@section('content')
    @php
        $total = max(1, $stats['total_applications']);
        $pipeline = [
            ['Applications', $stats['total_applications'], 'orange'],
            ['Shortlisted', $stats['shortlisted'], 'amber'],
            ['Offers released', $stats['offers'], 'emerald'],
        ];
    @endphp

    <section class="hero-card">
        <div class="hero-card__content">
            <p class="hero-card__eyebrow"><span class="dot"></span> Recruiter portal</p>
            <h2 class="hero-card__title">Hire campus-ready talent.</h2>
            <p class="hero-card__sub">
                {{ $company->name }}@if ($company->industry) · {{ $company->industry }}@endif
                · {{ $stats['active_jobs'] }} active job{{ $stats['active_jobs'] === 1 ? '' : 's' }}
            </p>
            <div class="hero-card__actions">
                <a href="{{ route('company.jobs.create') }}" class="btn btn--white">
                    <x-icon name="plus" /> Post a job
                </a>
                <a href="{{ route('company.jobs.index') }}" class="btn btn--ghost-light">
                    <x-icon name="briefcase" /> Manage jobs
                </a>
            </div>
        </div>
        <div class="hero-card__art" aria-hidden="true">
            <span class="hero-orbit"></span>
            <span class="hero-orb"><x-icon name="target" /></span>
        </div>
    </section>

    <div class="stat-grid">
        <article class="stat">
            <span class="stat__icon stat__icon--orange"><x-icon name="briefcase" /></span>
            <p class="stat__label">Active jobs</p>
            <p class="stat__value">{{ $stats['active_jobs'] }}</p>
            <p class="stat__meta">Live listings</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--blue"><x-icon name="file-text" /></span>
            <p class="stat__label">Applications</p>
            <p class="stat__value">{{ $stats['total_applications'] }}</p>
            <p class="stat__meta">Across all jobs</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--indigo"><x-icon name="check-circle" /></span>
            <p class="stat__label">Shortlisted</p>
            <p class="stat__value">{{ $stats['shortlisted'] }}</p>
            <p class="stat__meta">Candidates in review</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--emerald"><x-icon name="award" /></span>
            <p class="stat__label">Offers released</p>
            <p class="stat__value">{{ $stats['offers'] }}</p>
            <p class="stat__meta">Pending acceptance</p>
        </article>
    </div>

    <div class="grid grid-main">
        <section class="card">
            <div class="card__head">
                <div>
                    <h3 class="card__title">Hiring pipeline</h3>
                    <p class="card__sub">From application to offer</p>
                </div>
                <a href="{{ route('company.jobs.index') }}" class="link-arrow">
                    Open jobs <x-icon name="arrow-right" />
                </a>
            </div>
            <div class="card__body">
                @if ($stats['total_applications'] > 0)
                    <div class="pipeline">
                        @foreach ($pipeline as [$label, $value, $color])
                            <div class="pipeline__row">
                                <span class="pipeline__label">{{ $label }}</span>
                                <span class="pipeline__bar">
                                    <span class="pipeline__fill pipeline__fill--{{ $color }}"
                                          style="width: {{ round($value / $total * 100) }}%"></span>
                                </span>
                                <span class="pipeline__count">{{ $value }}</span>
                            </div>
                        @endforeach
                    </div>
                    <p class="hint mt-6">Open a job to shortlist candidates, schedule interviews and release offers.</p>
                @else
                    <div class="empty">
                        <span class="empty__icon"><x-icon name="briefcase" /></span>
                        <p class="empty__title">No applications yet</p>
                        <p class="empty__text">Post a job to the colleges you target and candidate applications will land here.</p>
                        <a href="{{ route('company.jobs.create') }}" class="btn btn--primary">
                            <x-icon name="plus" /> Post your first job
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <div class="stack">
            <section class="card">
                <div class="card__head">
                    <h3 class="card__title">Quick actions</h3>
                </div>
                <div class="card__body">
                    <div class="quick-grid">
                        <a href="{{ route('company.jobs.create') }}" class="quick">
                            <span class="quick__icon"><x-icon name="plus" /></span>
                            <span>
                                <span class="quick__title">Post a job</span>
                                <span class="quick__text">Choose colleges & eligibility</span>
                            </span>
                        </a>
                        <a href="{{ route('company.jobs.index') }}" class="quick">
                            <span class="quick__icon"><x-icon name="briefcase" /></span>
                            <span>
                                <span class="quick__title">My jobs</span>
                                <span class="quick__text">Review applicants</span>
                            </span>
                        </a>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card__body">
                    <p class="eyebrow"><x-icon name="sparkles" /> Recruiter tip</p>
                    <p class="card__title mt-2">Specific listings convert better.</p>
                    <p class="card__sub mt-2">
                        Clear eligibility, a package range and a realistic deadline help the right students self-select —
                        and make shortlisting faster for your team.
                    </p>
                </div>
            </section>
        </div>
    </div>

    <div class="ad-slot">
        <div>
            <p class="ad-slot__label">Sponsored</p>
            <p class="ad-slot__text">Reserved space for recruitment partners and AdSense.</p>
        </div>
        <span class="badge badge--neutral">Company dashboard</span>
    </div>
@endsection
