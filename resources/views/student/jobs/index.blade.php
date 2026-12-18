@extends('layouts.student')

@section('page-title', 'Browse jobs')

@section('content')
    <div class="page-bar">
        <p class="page-sub">
            Roles approved for <strong>{{ $student->college->name }}</strong>. Eligibility is checked automatically when you apply.
        </p>
        <span class="badge badge--accent"><span class="dot"></span> {{ $jobs->count() }} open</span>
    </div>

    @include('layouts.partials.alerts')

    @if ($jobs->count() > 0)
        <div class="grid grid-2">
            @foreach ($jobs as $job)
                <article class="card">
                    <div class="card__body">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="card__title">{{ $job->title }}</h3>
                                <p class="cell-sub">{{ $job->company->name }}</p>
                            </div>
                            <span class="badge badge--info">{{ ucfirst(str_replace('_', ' ', $job->job_type)) }}</span>
                        </div>

                        <dl class="profile-list mt-4">
                            <div class="profile-row">
                                <dt>Package</dt>
                                <dd>₹{{ number_format($job->package_max) }} / annum</dd>
                            </div>
                            <div class="profile-row">
                                <dt>Location</dt>
                                <dd>{{ $job->location ?: 'Not specified' }}</dd>
                            </div>
                            <div class="profile-row">
                                <dt>Apply before</dt>
                                <dd>{{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}</dd>
                            </div>
                        </dl>

                        <form action="{{ route('student.jobs.apply', $job) }}" method="POST" class="mt-6">
                            @csrf

                            @if ($resumes->count() > 0)
                                <div class="field">
                                    <label class="label" for="resume-{{ $job->id }}">Resume</label>
                                    <select name="resume_id" id="resume-{{ $job->id }}" class="select">
                                        @foreach ($resumes as $resume)
                                            <option value="{{ $resume->id }}" @selected($resume->is_default)>
                                                Resume v{{ $resume->version }}{{ $resume->is_default ? ' · Default' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @else
                                <div class="alert alert--warning">
                                    <x-icon name="alert" />
                                    <div>
                                        <a href="{{ route('student.profile.edit') }}" class="auth__link">Upload a resume</a>
                                        in your profile before applying.
                                    </div>
                                </div>
                            @endif

                            <button type="submit" class="btn btn--primary btn--block mt-4" @disabled($resumes->count() === 0)>
                                <x-icon name="send" /> Apply now
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="card">
            <div class="empty">
                <span class="empty__icon"><x-icon name="briefcase" /></span>
                <p class="empty__title">No jobs available right now</p>
                <p class="empty__text">When a company posts a role for {{ $student->college->name }} and your TPO approves it, it will appear here.</p>
                <a href="{{ route('student.dashboard') }}" class="btn">Back to dashboard</a>
            </div>
        </div>
    @endif
@endsection
