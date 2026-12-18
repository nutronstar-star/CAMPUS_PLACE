@extends('layouts.super-admin')

@section('page-title', 'Global blacklist')

@section('content')
    <div class="page-bar">
        <p class="page-sub">Globally block fraudulent colleges and companies from the entire network.</p>
    </div>

    @include('layouts.partials.alerts')

    <div class="grid grid-2">
        <section class="card">
            <div class="card__head">
                <div>
                    <h3 class="card__title">Blacklist a college</h3>
                    <p class="card__sub">The college is deactivated across the platform immediately.</p>
                </div>
                <span class="badge badge--danger"><x-icon name="graduation" class="ic--sm" /> College</span>
            </div>

            <div class="card__body">
                <form action="{{ route('super.blacklist.colleges', 1) }}" method="POST" id="collegeForm" class="stack stack--sm">
                    @csrf
                    <div class="field">
                        <label class="label" for="collegeSelect">College</label>
                        <select id="collegeSelect" class="select" required>
                            <option value="">Select active college…</option>
                            @foreach (\App\Models\College::where('status', 'verified')->get() as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label class="label" for="collegeReason">Reason</label>
                        <textarea id="collegeReason" name="reason" rows="2" required class="textarea"
                                  placeholder="Reason for blacklisting (min 10 characters)"></textarea>
                    </div>
                    <button type="submit" class="btn btn--danger btn--block">
                        <x-icon name="ban" /> Blacklist college
                    </button>
                </form>
            </div>

            <div class="card__head card__head--inner">
                <div>
                    <h3 class="card__title">Blacklisted colleges</h3>
                    <p class="card__sub">{{ $blacklistedColleges->count() }} blocked globally</p>
                </div>
            </div>
            <div class="table-wrap">
                <table class="data-table data-table--compact">
                    <thead>
                        <tr><th>College</th><th>Reason</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($blacklistedColleges as $bl)
                            <tr>
                                <td><div class="cell-title">{{ $bl->college->name }}</div></td>
                                <td><span class="badge badge--danger">{{ $bl->reason }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="table-empty">No colleges blacklisted.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <div class="card__head">
                <div>
                    <h3 class="card__title">Blacklist a company</h3>
                    <p class="card__sub">The company can no longer post jobs on any campus.</p>
                </div>
                <span class="badge badge--danger"><x-icon name="briefcase" class="ic--sm" /> Company</span>
            </div>

            <div class="card__body">
                <form action="{{ route('super.blacklist.companies', 1) }}" method="POST" id="companyForm" class="stack stack--sm">
                    @csrf
                    <div class="field">
                        <label class="label" for="companySelect">Company</label>
                        <select id="companySelect" class="select" required>
                            <option value="">Select approved company…</option>
                            @foreach (\App\Models\Company::where('status', 'approved')->get() as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label class="label" for="companyReason">Reason</label>
                        <textarea id="companyReason" name="reason" rows="2" required class="textarea"
                                  placeholder="Reason for blacklisting (min 10 characters)"></textarea>
                    </div>
                    <button type="submit" class="btn btn--danger btn--block">
                        <x-icon name="ban" /> Blacklist company
                    </button>
                </form>
            </div>

            <div class="card__head card__head--inner">
                <div>
                    <h3 class="card__title">Blacklisted companies</h3>
                    <p class="card__sub">{{ $blacklistedCompanies->count() }} blocked globally</p>
                </div>
            </div>
            <div class="table-wrap">
                <table class="data-table data-table--compact">
                    <thead>
                        <tr><th>Company</th><th>Reason</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($blacklistedCompanies as $bl)
                            <tr>
                                <td><div class="cell-title">{{ $bl->company->name }}</div></td>
                                <td><span class="badge badge--danger">{{ $bl->reason }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="table-empty">No companies blacklisted.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <script>
        document.getElementById('collegeForm').addEventListener('submit', function () {
            const id = document.getElementById('collegeSelect').value;
            if (id) this.action = `/super/blacklist/colleges/${id}`;
        });
        document.getElementById('companyForm').addEventListener('submit', function () {
            const id = document.getElementById('companySelect').value;
            if (id) this.action = `/super/blacklist/companies/${id}`;
        });
    </script>
@endsection
