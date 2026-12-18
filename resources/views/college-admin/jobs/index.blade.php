@extends('layouts.college-admin')

@section('page-title', 'Job approvals')

@section('content')
    <div class="page-bar">
        <p class="page-sub">Review jobs posted by companies targeting your college. Students only see listings you approve.</p>
    </div>

    @include('layouts.partials.alerts')

    <section class="card">
        <div class="card__head">
            <div>
                <h3 class="card__title">Company job postings</h3>
                <p class="card__sub">{{ $jobs->count() }} listing{{ $jobs->count() === 1 ? '' : 's' }} targeted at your campus</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Company &amp; job</th>
                        <th>Package</th>
                        <th>Deadline</th>
                        <th>Approval status</th>
                        <th class="num">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jobs as $job)
                        @php $pivot = $job->colleges->where('id', $collegeId)->first()->pivot; @endphp
                        <tr>
                            <td>
                                <div class="cell-title">{{ $job->title }}</div>
                                <div class="cell-sub">{{ $job->company->name }}</div>
                            </td>
                            <td><strong>₹{{ number_format($job->package_max) }}</strong></td>
                            <td>{{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}</td>
                            <td>
                                @if ($pivot->approval_status === 'approved')
                                    <span class="badge badge--success"><span class="dot"></span> Approved</span>
                                @elseif ($pivot->approval_status === 'pending')
                                    <span class="badge badge--warning"><span class="dot"></span> Pending</span>
                                @else
                                    <span class="badge badge--danger"><span class="dot"></span> Rejected</span>
                                @endif
                            </td>
                            <td>
                                @if ($pivot->approval_status === 'pending')
                                    <div class="table-actions">
                                        <form action="{{ route('college.jobs.status', $job) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="btn btn--sm btn--success">
                                                <x-icon name="check" /> Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('college.jobs.status', $job) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn btn--sm btn--danger">
                                                <x-icon name="x" /> Reject
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="table-actions">
                                        <span class="muted small">No actions available</span>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="table-empty">
                                <div class="empty">
                                    <span class="empty__icon"><x-icon name="briefcase" /></span>
                                    <p class="empty__title">No jobs posted for your college yet</p>
                                    <p class="empty__text">When a company targets your campus, the listing will appear here for approval.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
