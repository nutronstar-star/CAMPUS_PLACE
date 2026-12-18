@extends('layouts.company')

@section('page-title', 'My jobs')

@section('content')
    <div class="page-bar">
        <p class="page-sub">Every job you have posted and the colleges it was sent to.</p>
        <div class="page-actions">
            <a href="{{ route('company.jobs.create') }}" class="btn btn--primary">
                <x-icon name="plus" /> Post new job
            </a>
        </div>
    </div>

    @include('layouts.partials.alerts')

    <section class="card">
        <div class="card__head">
            <div>
                <h3 class="card__title">Job postings</h3>
                <p class="card__sub">{{ $jobs->total() }} job{{ $jobs->total() === 1 ? '' : 's' }} published</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Job title</th>
                        <th>Type</th>
                        <th>Package (max)</th>
                        <th>Deadline</th>
                        <th class="num">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jobs as $job)
                        <tr>
                            <td>
                                <div class="cell-title">{{ $job->title }}</div>
                                <div class="cell-sub">{{ $job->location ?: 'Location not specified' }}</div>
                            </td>
                            <td>
                                <span class="badge badge--info">{{ ucfirst(str_replace('_', ' ', $job->job_type)) }}</span>
                            </td>
                            <td><strong>₹{{ number_format($job->package_max) }}</strong></td>
                            <td>{{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}</td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('company.jobs.applicants', $job) }}" class="btn btn--sm btn--dark">
                                        <x-icon name="users" /> View applicants
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="table-empty">
                                <div class="empty">
                                    <span class="empty__icon"><x-icon name="briefcase" /></span>
                                    <p class="empty__title">You haven't posted any jobs yet</p>
                                    <p class="empty__text">Publish your first listing and choose which colleges can see it.</p>
                                    <a href="{{ route('company.jobs.create') }}" class="btn btn--primary">
                                        <x-icon name="plus" /> Post a job
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{ $jobs->links() }}
@endsection
