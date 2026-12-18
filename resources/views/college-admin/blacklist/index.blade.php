@extends('layouts.college-admin')

@section('page-title', 'Company blacklist')

@section('content')
    <div class="page-bar">
        <p class="page-sub">Block companies from recruiting on your campus. This only applies to your college.</p>
    </div>

    @include('layouts.partials.alerts')

    <div class="grid grid-main">
        <section class="card">
            <div class="card__head">
                <div>
                    <h3 class="card__title">Locally blacklisted companies</h3>
                    <p class="card__sub">{{ $blacklisted->count() }} compan{{ $blacklisted->count() === 1 ? 'y' : 'ies' }} blocked for your campus</p>
                </div>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($blacklisted as $bl)
                            <tr>
                                <td><div class="cell-title">{{ $bl->company->name }}</div></td>
                                <td><span class="badge badge--danger">{{ $bl->reason }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="table-empty">
                                    <div class="empty">
                                        <span class="empty__icon"><x-icon name="shield" /></span>
                                        <p class="empty__title">No companies blacklisted</p>
                                        <p class="empty__text">Your campus currently accepts recruitment from every approved company.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <div class="card__head">
                <div>
                    <h3 class="card__title">Blacklist a company</h3>
                    <p class="card__sub">Students from your college won't see jobs from blocked companies.</p>
                </div>
            </div>

            <div class="card__body">
                <form action="{{ route('college.blacklist.store') }}" method="POST" class="stack stack--sm">
                    @csrf
                    <div class="field">
                        <label class="label" for="company_id">Company</label>
                        <select id="company_id" name="company_id" class="select" required>
                            <option value="">Select company…</option>
                            @foreach ($companies as $c)
                                <option value="{{ $c->id }}" @selected(old('company_id') == $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label class="label" for="reason">Reason</label>
                        <textarea id="reason" name="reason" rows="3" required class="textarea"
                                  placeholder="Reason for blacklisting (min 10 characters)">{{ old('reason') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn--danger btn--block">
                        <x-icon name="ban" /> Blacklist for my college
                    </button>
                </form>
            </div>
        </section>
    </div>
@endsection
