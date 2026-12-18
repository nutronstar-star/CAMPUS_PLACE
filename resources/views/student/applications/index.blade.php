@extends('layouts.student')

@section('page-title', 'My applications')

@section('content')
    <div class="page-bar">
        <p class="page-sub">Track every application, interview and offer in one place.</p>
        <a href="{{ route('student.jobs.index') }}" class="btn btn--primary">
            <x-icon name="search" /> Browse jobs
        </a>
    </div>

    @include('layouts.partials.alerts')

    @if ($offers->count() > 0)
        <section class="mb-8">
            <div class="page-bar">
                <div>
                    <p class="eyebrow"><span class="dot"></span> Action required</p>
                    <h2 class="page-title mt-2">Offers waiting for you</h2>
                </div>
            </div>

            <div class="grid grid-2">
                @foreach ($offers as $offer)
                    <article class="card">
                        <div class="card__head">
                            <div>
                                <h3 class="card__title">{{ $offer->job->title }}</h3>
                                <p class="card__sub">{{ $offer->company->name }}</p>
                            </div>
                            <span class="badge badge--success"><span class="dot"></span> Offer released</span>
                        </div>
                        <div class="card__body">
                            <dl class="profile-list">
                                <div class="profile-row">
                                    <dt>Package</dt>
                                    <dd>₹{{ number_format($offer->package) }} / annum</dd>
                                </div>
                                <div class="profile-row">
                                    <dt>Accept before</dt>
                                    <dd>{{ \Carbon\Carbon::parse($offer->acceptance_deadline)->format('d M Y') }}</dd>
                                </div>
                            </dl>

                            @if ($offer->offer_letter_url)
                                <a href="{{ asset('storage/' . $offer->offer_letter_url) }}" target="_blank" rel="noopener" class="btn btn--sm mt-4">
                                    <x-icon name="file-text" /> View offer letter
                                </a>
                            @endif

                            <div class="flex gap-3 mt-6">
                                <form action="{{ route('student.offers.respond', $offer) }}" method="POST" class="w-full">
                                    @csrf
                                    <input type="hidden" name="action" value="accept">
                                    <button type="submit" class="btn btn--success btn--block">
                                        <x-icon name="check" /> Accept
                                    </button>
                                </form>
                                <form action="{{ route('student.offers.respond', $offer) }}" method="POST" class="w-full">
                                    @csrf
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" class="btn btn--block">Decline</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <section class="card card--table">
        <div class="card__head">
            <div>
                <h3 class="card__title">Application history</h3>
                <p class="card__sub">{{ $applications->total() }} application{{ $applications->total() === 1 ? '' : 's' }} submitted</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Company &amp; role</th>
                        <th>Applied on</th>
                        <th>Status</th>
                        <th>Interview details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $app)
                        <tr>
                            <td>
                                <div class="cell-title">{{ $app->job->title }}</div>
                                <div class="cell-sub">{{ $app->job->company->name }}</div>
                            </td>
                            <td>{{ $app->created_at->format('d M Y') }}</td>
                            <td>
                                @switch($app->status)
                                    @case('applied')
                                        <span class="badge badge--info"><span class="dot"></span> Applied</span>
                                        @break
                                    @case('shortlisted')
                                        <span class="badge badge--accent"><span class="dot"></span> Shortlisted</span>
                                        @break
                                    @case('interview')
                                        <span class="badge badge--warning"><span class="dot"></span> Interview</span>
                                        @break
                                    @case('selected')
                                        <span class="badge badge--success"><span class="dot"></span> Selected</span>
                                        @break
                                    @case('rejected')
                                        <span class="badge badge--danger"><span class="dot"></span> Rejected</span>
                                        @break
                                    @default
                                        <span class="badge badge--neutral">{{ ucfirst($app->status) }}</span>
                                @endswitch
                            </td>
                            <td>
                                @if ($app->interviews->count() > 0)
                                    <div class="stack stack--sm">
                                        @foreach ($app->interviews as $interview)
                                            <div class="cell-sub">
                                                <strong>{{ $interview->mode === 'online' ? 'Online' : 'Offline' }}</strong> ·
                                                {{ \Carbon\Carbon::parse($interview->scheduled_at)->format('d M Y, h:i A') }}
                                                @if ($interview->meeting_link)
                                                    <br><a href="{{ $interview->meeting_link }}" target="_blank" rel="noopener" class="auth__link">Join link</a>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="muted">—</span>
                                @endif

                                @if (!in_array($app->status, ['withdrawn', 'selected', 'rejected']) && !\Carbon\Carbon::parse($app->job->deadline)->isPast())
                                    <form action="{{ route('student.applications.withdraw', $app) }}" method="POST" class="mt-2">
                                        @csrf
                                        <button type="submit" class="auth__link" onclick="return confirm('Withdraw this application?')">
                                            Withdraw
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="table-empty">
                                You haven't applied to any jobs yet.
                                <a href="{{ route('student.jobs.index') }}" class="auth__link">Browse open roles →</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{ $applications->links() }}
@endsection
