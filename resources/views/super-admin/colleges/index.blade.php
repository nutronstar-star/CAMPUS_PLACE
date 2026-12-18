@extends('layouts.super-admin')

@section('page-title', 'Colleges')

@section('content')
    <div class="page-bar">
        <p class="page-sub">Review AICTE / UGC documents and activate college accounts across the network.</p>
    </div>

    @include('layouts.partials.alerts')

    <section class="card">
        <div class="card__head">
            <div>
                <h3 class="card__title">College registrations</h3>
                <p class="card__sub">{{ $colleges->total() }} college{{ $colleges->total() === 1 ? '' : 's' }} in the network</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>College</th>
                        <th>State</th>
                        <th>Status</th>
                        <th>AICTE document</th>
                        <th class="num">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($colleges as $college)
                        @php $doc = $college->aicteVerifications->first(); @endphp
                        <tr>
                            <td>
                                <div class="cell-title">{{ $college->name }}</div>
                                <div class="cell-sub">{{ $college->email }} · Code {{ $college->code }}</div>
                            </td>
                            <td>{{ $college->state->name ?? 'N/A' }}</td>
                            <td>
                                @if ($college->status === 'verified')
                                    <span class="badge badge--success"><span class="dot"></span> Verified</span>
                                @elseif ($college->status === 'pending')
                                    <span class="badge badge--warning"><span class="dot"></span> Pending</span>
                                @elseif ($college->status === 'rejected')
                                    <span class="badge badge--danger"><span class="dot"></span> Rejected</span>
                                @else
                                    <span class="badge badge--neutral">{{ ucfirst($college->status) }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($doc)
                                    <a href="{{ asset('storage/' . $doc->certificate_url) }}" target="_blank" rel="noopener" class="btn btn--sm">
                                        <x-icon name="file-text" /> View PDF
                                    </a>
                                @else
                                    <span class="muted small">No document</span>
                                @endif
                            </td>
                            <td>
                                @if ($college->status === 'pending')
                                    <div class="table-actions">
                                        <form action="{{ route('super.colleges.approve', $college) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn--sm btn--success">
                                                <x-icon name="check" /> Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('super.colleges.reject', $college) }}" method="POST">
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
                                    <span class="empty__icon"><x-icon name="graduation" /></span>
                                    <p class="empty__title">No colleges found</p>
                                    <p class="empty__text">New college registrations will appear here for verification.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{ $colleges->links() }}
@endsection
