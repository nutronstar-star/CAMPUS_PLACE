@extends('layouts.super-admin')

@section('page-title', 'Companies')

@section('content')
    <div class="page-bar">
        <p class="page-sub">Review global company registrations. Approved companies can post jobs to verified colleges.</p>
    </div>

    @include('layouts.partials.alerts')

    <section class="card">
        <div class="card__head">
            <div>
                <h3 class="card__title">Company registrations</h3>
                <p class="card__sub">{{ $companies->total() }} compan{{ $companies->total() === 1 ? 'y' : 'ies' }} registered</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Industry</th>
                        <th>HR contact</th>
                        <th>Status</th>
                        <th class="num">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($companies as $company)
                        <tr>
                            <td>
                                <div class="cell-title">{{ $company->name }}</div>
                                <div class="cell-sub">{{ $company->website ?? 'No website provided' }}</div>
                            </td>
                            <td>{{ $company->industry ?? 'N/A' }}</td>
                            <td>
                                <div>{{ $company->hr_name ?? 'N/A' }}</div>
                                <div class="cell-sub">{{ $company->hr_email ?? 'N/A' }}</div>
                            </td>
                            <td>
                                @if ($company->status === 'approved')
                                    <span class="badge badge--success"><span class="dot"></span> Approved</span>
                                @elseif ($company->status === 'pending')
                                    <span class="badge badge--warning"><span class="dot"></span> Pending</span>
                                @elseif ($company->status === 'rejected')
                                    <span class="badge badge--danger"><span class="dot"></span> Rejected</span>
                                @else
                                    <span class="badge badge--neutral">{{ ucfirst($company->status) }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($company->status === 'pending')
                                    <div class="table-actions">
                                        <form action="{{ route('super.companies.approve', $company) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn--sm btn--success">
                                                <x-icon name="check" /> Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('super.companies.reject', $company) }}" method="POST">
                                            @csrf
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
                                    <p class="empty__title">No companies found</p>
                                    <p class="empty__text">New company registrations will appear here for approval.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{ $companies->links() }}
@endsection
