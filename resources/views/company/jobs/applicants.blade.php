@extends('layouts.company')

@section('page-title', 'Applicants')

@section('content')
    <div class="page-bar">
        <div>
            <p class="eyebrow"><x-icon name="users" /> {{ $job->title }}</p>
            <p class="page-sub mt-2">Review candidates, shortlist, schedule interviews and release offers.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('company.jobs.index') }}" class="btn btn--ghost">
                <x-icon name="arrow-left" /> Back to jobs
            </a>
        </div>
    </div>

    @include('layouts.partials.alerts')

    <section class="card">
        <div class="card__head">
            <div>
                <h3 class="card__title">Candidates</h3>
                <p class="card__sub">{{ $applications->count() }} application{{ $applications->count() === 1 ? '' : 's' }} received</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>College / Dept</th>
                        <th>CGPA</th>
                        <th>Resume</th>
                        <th>Status</th>
                        <th class="num">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $app)
                        <tr>
                            <td>
                                <div class="cell-title">{{ $app->student->user->name }}</div>
                                <div class="cell-sub mono">{{ $app->student->enrollment_no }}</div>
                            </td>
                            <td>
                                <div>{{ $app->student->college->name }}</div>
                                <div class="cell-sub">{{ $app->student->department->name }}</div>
                            </td>
                            <td><strong>{{ $app->student->cgpa }}</strong></td>
                            <td>
                                @if ($app->resume)
                                    <a href="{{ asset('storage/' . $app->resume->resume_url) }}" target="_blank" rel="noopener" class="btn btn--sm">
                                        <x-icon name="file-text" /> View PDF
                                    </a>
                                @else
                                    <span class="muted small">Not uploaded</span>
                                @endif
                            </td>
                            <td>
                                @switch($app->status)
                                    @case('applied')
                                        <span class="badge badge--info"><span class="dot"></span> Applied</span>
                                        @break
                                    @case('shortlisted')
                                        <span class="badge badge--accent"><span class="dot"></span> Shortlisted</span>
                                        @break
                                    @case('interview')
                                        <span class="badge badge--warning"><span class="dot"></span> Interview scheduled</span>
                                        @break
                                    @case('selected')
                                        <span class="badge badge--success"><span class="dot"></span> Selected / offered</span>
                                        @break
                                    @case('rejected')
                                        <span class="badge badge--danger"><span class="dot"></span> Rejected</span>
                                        @break
                                    @default
                                        <span class="badge badge--neutral">{{ ucfirst($app->status) }}</span>
                                @endswitch
                            </td>
                            <td>
                                <div class="table-actions">
                                    @if ($app->status === 'applied')
                                        <form action="{{ route('company.applications.status', $app) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="shortlisted">
                                            <button type="submit" class="btn btn--sm btn--primary">Shortlist</button>
                                        </form>
                                    @endif

                                    @if ($app->status === 'shortlisted')
                                        <a href="{{ route('company.interviews.create', $app) }}" class="btn btn--sm btn--warning">
                                            <x-icon name="calendar" /> Schedule interview
                                        </a>
                                    @endif

                                    @if ($app->status === 'interview')
                                        <form action="{{ route('company.offers.release', $app) }}" method="POST" enctype="multipart/form-data" class="table-actions">
                                            @csrf
                                            <input type="file" name="offer_letter" accept=".pdf" title="Offer letter PDF (optional)" class="file-input table-file">
                                            <button type="submit" class="btn btn--sm btn--success">Release offer</button>
                                        </form>
                                    @endif

                                    @if (in_array($app->status, ['applied', 'shortlisted', 'interview']))
                                        <form action="{{ route('company.applications.status', $app) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn btn--sm btn--danger">Reject</button>
                                        </form>
                                    @endif

                                    <button type="button" class="btn btn--sm btn--dark"
                                            onclick="blacklistStudent('{{ $app->id }}', '{{ route('company.students.blacklist', $app) }}')">
                                        <x-icon name="ban" /> Blacklist
                                    </button>

                                    @if ($app->status === 'selected')
                                        <span class="badge badge--success"><x-icon name="check" class="ic--sm" /> Hired</span>
                                    @endif
                                </div>

                                <form id="blacklist-form-{{ $app->id }}" action="{{ route('company.students.blacklist', $app) }}" method="POST" class="hidden">
                                    @csrf
                                    <input type="hidden" name="reason" id="reason-{{ $app->id }}">
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">
                                <div class="empty">
                                    <span class="empty__icon"><x-icon name="users" /></span>
                                    <p class="empty__title">No applications yet</p>
                                    <p class="empty__text">Share the listing with colleges — candidates will show up here as soon as they apply.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <script>
        function blacklistStudent(id, url) {
            let reason = prompt("Enter the reason for blacklisting this student (min 10 characters):");
            if (reason === null) return;
            if (reason.trim().length < 10) {
                alert("Reason must be at least 10 characters long.");
                return;
            }
            document.getElementById('reason-' + id).value = reason;
            document.getElementById('blacklist-form-' + id).submit();
        }
    </script>
@endsection
