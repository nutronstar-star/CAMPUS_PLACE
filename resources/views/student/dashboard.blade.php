@extends('layouts.student')

@section('page-title', 'Dashboard')

@section('content')
    @php
        $firstName = explode(' ', trim($student->user->name))[0];
        $total = max(1, $stats['total_applications']);
        $resumeCount = $student->resumes->count();
        $pipeline = [
            ['Applied', $stats['total_applications'], 'blue'],
            ['Shortlisted', $stats['shortlisted'], 'indigo'],
            ['Interviews', $stats['interviews'], 'amber'],
            ['Offers', $stats['offers'], 'emerald'],
        ];
    @endphp

    @if ($stats['offers'] > 0)
        <div class="alert alert--success" role="status">
            <x-icon name="award" />
            <div>
                <strong>You have {{ $stats['offers'] }} offer{{ $stats['offers'] === 1 ? '' : 's' }} waiting.</strong>
                Review and respond before the acceptance deadline.
                <a href="{{ route('student.applications.index') }}" class="auth__link">View offers →</a>
            </div>
        </div>
    @endif

    <section class="hero-card">
        <div class="hero-card__content">
            <p class="hero-card__eyebrow"><span class="dot"></span> Student workspace</p>
            <h2 class="hero-card__title">Welcome back, {{ $firstName }}.</h2>
            <p class="hero-card__sub">
                {{ $student->college->name }}@if ($student->department) · {{ $student->department->name }}@endif
                · CGPA {{ $student->cgpa }} · {{ $student->backlogs }} backlog{{ $student->backlogs == 1 ? '' : 's' }}
            </p>
            <div class="hero-card__actions">
                <a href="{{ route('student.jobs.index') }}" class="btn btn--white">
                    <x-icon name="search" /> Browse open jobs
                </a>
                <a href="{{ route('student.profile.edit') }}" class="btn btn--ghost-light">
                    <x-icon name="user" /> Update profile
                </a>
            </div>
        </div>
        <div class="hero-card__art" aria-hidden="true">
            <span class="hero-orbit"></span>
            <span class="hero-orb"><x-icon name="graduation" /></span>
        </div>
    </section>

    <div class="stat-grid">
        <article class="stat">
            <span class="stat__icon stat__icon--blue"><x-icon name="send" /></span>
            <p class="stat__label">Applications</p>
            <p class="stat__value">{{ $stats['total_applications'] }}</p>
            <p class="stat__meta">Total submitted</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--indigo"><x-icon name="check-circle" /></span>
            <p class="stat__label">Shortlisted</p>
            <p class="stat__value">{{ $stats['shortlisted'] }}</p>
            <p class="stat__meta">Moving forward</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--amber"><x-icon name="calendar" /></span>
            <p class="stat__label">Interviews</p>
            <p class="stat__value">{{ $stats['interviews'] }}</p>
            <p class="stat__meta">Scheduled rounds</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--emerald"><x-icon name="award" /></span>
            <p class="stat__label">Offers</p>
            <p class="stat__value">{{ $stats['offers'] }}</p>
            <p class="stat__meta {{ $stats['offers'] > 0 ? 'stat__meta--success' : '' }}">
                {{ $stats['offers'] > 0 ? 'Action required' : 'None yet' }}
            </p>
        </article>
    </div>

    <div class="grid grid-main">
        <section class="card">
            <div class="card__head">
                <div>
                    <h3 class="card__title">Application pipeline</h3>
                    <p class="card__sub">How your applications are progressing</p>
                </div>
                <a href="{{ route('student.applications.index') }}" class="link-arrow">
                    View all <x-icon name="arrow-right" />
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
                    <p class="hint mt-6">Shortlisting and interviews are a subset of your total applications.</p>
                @else
                    <div class="empty">
                        <span class="empty__icon"><x-icon name="briefcase" /></span>
                        <p class="empty__title">No applications yet</p>
                        <p class="empty__text">Jobs approved for {{ $student->college->name }} will appear in your job board. Apply to start your pipeline.</p>
                        <a href="{{ route('student.jobs.index') }}" class="btn btn--primary">
                            <x-icon name="search" /> Find your first role
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <div class="stack">
            <section class="card">
                <div class="card__head">
                    <div>
                        <h3 class="card__title">Profile snapshot</h3>
                        <p class="card__sub">What recruiters see</p>
                    </div>
                    <a href="{{ route('student.profile.edit') }}" class="link-arrow">Edit</a>
                </div>
                <div class="card__body">
                    <dl class="profile-list">
                        <div class="profile-row">
                            <dt>College</dt>
                            <dd>{{ $student->college->name }}</dd>
                        </div>
                        <div class="profile-row">
                            <dt>Department</dt>
                            <dd>{{ $student->department->name ?? '—' }}</dd>
                        </div>
                        <div class="profile-row">
                            <dt>CGPA</dt>
                            <dd>{{ $student->cgpa }}</dd>
                        </div>
                        <div class="profile-row">
                            <dt>Backlogs</dt>
                            <dd>{{ $student->backlogs }}</dd>
                        </div>
                        <div class="profile-row">
                            <dt>Resume</dt>
                            <dd>
                                @if ($resumeCount > 0)
                                    <span class="badge badge--success"><span class="dot"></span> {{ $resumeCount }} uploaded</span>
                                @else
                                    <span class="badge badge--warning"><span class="dot"></span> Not uploaded</span>
                                @endif
                            </dd>
                        </div>
                    </dl>

                    @if ($resumeCount === 0)
                        <a href="{{ route('student.profile.edit') }}" class="btn btn--primary btn--sm mt-6">
                            <x-icon name="upload" /> Upload a resume
                        </a>
                    @endif
                </div>
            </section>

            <section class="card">
                <div class="card__head">
                    <h3 class="card__title">Quick actions</h3>
                </div>
                <div class="card__body">
                    <div class="quick-grid">
                        <a href="{{ route('student.jobs.index') }}" class="quick">
                            <span class="quick__icon"><x-icon name="search" /></span>
                            <span>
                                <span class="quick__title">Browse jobs</span>
                                <span class="quick__text">Approved for your college</span>
                            </span>
                        </a>
                        <a href="{{ route('student.applications.index') }}" class="quick">
                            <span class="quick__icon"><x-icon name="file-text" /></span>
                            <span>
                                <span class="quick__title">Applications</span>
                                <span class="quick__text">Track every status</span>
                            </span>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div class="ad-slot">
        <div>
            <p class="ad-slot__label">Sponsored</p>
            <p class="ad-slot__text">Reserved space for campus partners and AdSense.</p>
        </div>
        <span class="badge badge--neutral">Student dashboard</span>
    </div>
@endsection
