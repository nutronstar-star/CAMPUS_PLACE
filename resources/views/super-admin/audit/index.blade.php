@extends('layouts.super-admin')

@section('page-title', 'Audit logs')

@section('content')
    <div class="page-bar">
        <p class="page-sub">Track critical actions and login attempts for security and compliance.</p>
    </div>

    <div class="stat-grid">
        <article class="stat">
            <span class="stat__icon stat__icon--slate"><x-icon name="activity" /></span>
            <p class="stat__label">Total attempts</p>
            <p class="stat__value">{{ number_format($attemptsTotal) }}</p>
            <p class="stat__meta">All time</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--emerald"><x-icon name="check-circle" /></span>
            <p class="stat__label">Successful</p>
            <p class="stat__value">{{ number_format($attemptsSuccess) }}</p>
            <p class="stat__meta stat__meta--success">
                {{ $attemptsTotal > 0 ? round(($attemptsSuccess / $attemptsTotal) * 100, 1) : 0 }}% success rate
            </p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--rose"><x-icon name="x" /></span>
            <p class="stat__label">Failed</p>
            <p class="stat__value">{{ number_format($attemptsFailed) }}</p>
            <p class="stat__meta stat__meta--danger">All time</p>
        </article>
        <article class="stat">
            <span class="stat__icon stat__icon--amber"><x-icon name="alert" /></span>
            <p class="stat__label">Failed (24h)</p>
            <p class="stat__value">{{ number_format($failed24h) }}</p>
            <p class="stat__meta stat__meta--warning">Watch for spikes</p>
        </article>
    </div>

    <section class="card mb-6">
        <div class="card__head">
            <div>
                <h3 class="card__title">Recent login attempts</h3>
                <p class="card__sub">{{ $loginAttempts->total() }} record{{ $loginAttempts->total() === 1 ? '' : 's' }}</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Email</th>
                        <th>IP address</th>
                        <th class="num">Result</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loginAttempts as $attempt)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($attempt->attempted_at)->format('d M Y, h:i A') }}</td>
                            <td><div class="cell-title">{{ $attempt->email ?? '—' }}</div></td>
                            <td><span class="mono">{{ $attempt->ip_address ?? '—' }}</span></td>
                            <td class="num">
                                @if ($attempt->success)
                                    <span class="badge badge--success"><span class="dot"></span> Success</span>
                                @else
                                    <span class="badge badge--danger"><span class="dot"></span> Failed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="table-empty">No login attempts recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{ $loginAttempts->links() }}

    <section class="card mt-8">
        <div class="card__head">
            <div>
                <h3 class="card__title">System actions</h3>
                <p class="card__sub">Every sensitive action is recorded with a lifetime audit trail</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Entity</th>
                        <th>IP address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d M Y, h:i A') }}</td>
                            <td><div class="cell-title">{{ $log->user->name ?? 'System' }}</div></td>
                            <td><span class="badge badge--accent">{{ $log->action }}</span></td>
                            <td>{{ $log->entity_type }} #{{ $log->entity_id }}</td>
                            <td><span class="mono">{{ $log->ip_address }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="table-empty">No audit logs found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{ $logs->links() }}
@endsection
