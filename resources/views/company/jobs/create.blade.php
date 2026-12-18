@extends('layouts.company')

@section('page-title', 'Post a job')

@section('content')
    <div class="page-bar">
        <div>
            <p class="page-sub">Create a listing, define eligibility and select which colleges can see it.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('company.jobs.index') }}" class="btn btn--ghost">
                <x-icon name="arrow-left" /> Back to jobs
            </a>
        </div>
    </div>

    @include('layouts.partials.alerts')

    <form action="{{ route('company.jobs.store') }}" method="POST" class="card">
        @csrf

        <div class="card__head">
            <div>
                <h3 class="card__title">Role details</h3>
                <p class="card__sub">Students only see roles approved by their placement cell.</p>
            </div>
            <span class="badge badge--accent"><x-icon name="briefcase" class="ic--sm" /> New listing</span>
        </div>

        <div class="card__body">
            <div class="form-grid">
                <div class="field">
                    <label class="label" for="title">Job title</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required
                           placeholder="e.g. Software Engineer Trainee" class="input">
                </div>

                <div class="field">
                    <label class="label" for="job_type">Job type</label>
                    <select id="job_type" name="job_type" class="select">
                        <option value="full_time" @selected(old('job_type') === 'full_time')>Full time</option>
                        <option value="internship" @selected(old('job_type') === 'internship')>Internship</option>
                    </select>
                </div>

                <div class="field">
                    <label class="label" for="package_min">Minimum package <span>(₹ per annum)</span></label>
                    <input id="package_min" type="number" name="package_min" value="{{ old('package_min') }}" required
                           min="0" step="1000" placeholder="e.g. 400000" class="input">
                </div>

                <div class="field">
                    <label class="label" for="package_max">Maximum package <span>(₹ per annum)</span></label>
                    <input id="package_max" type="number" name="package_max" value="{{ old('package_max') }}" required
                           min="0" step="1000" placeholder="e.g. 800000" class="input">
                </div>

                <div class="field">
                    <label class="label" for="location">Location</label>
                    <input id="location" type="text" name="location" value="{{ old('location') }}"
                           placeholder="e.g. Bengaluru" class="input">
                </div>

                <div class="field">
                    <label class="label" for="deadline">Application deadline</label>
                    <input id="deadline" type="date" name="deadline" value="{{ old('deadline') }}" required class="input">
                </div>

                <div class="field field--full">
                    <label class="label" for="description">Job description</label>
                    <textarea id="description" name="description" rows="5" required class="textarea"
                              placeholder="Role, responsibilities, tech stack and selection process.">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card__head">
            <div>
                <h3 class="card__title">Eligibility criteria</h3>
                <p class="card__sub">The platform checks these automatically before a student can apply.</p>
            </div>
        </div>

        <div class="card__body">
            <div class="form-grid">
                <div class="field">
                    <label class="label" for="cgpa">Minimum CGPA</label>
                    <input id="cgpa" type="number" step="0.1" min="0" max="10" name="cgpa" value="{{ old('cgpa') }}"
                           placeholder="e.g. 7.0" class="input">
                </div>

                <div class="field">
                    <label class="label" for="backlogs">Max allowed backlogs</label>
                    <input id="backlogs" type="number" min="0" name="backlogs" value="{{ old('backlogs') }}"
                           placeholder="e.g. 0" class="input">
                </div>

                <div class="field field--full">
                    <label class="label" for="colleges">Target colleges <span>(hold Ctrl / Cmd to select multiple)</span></label>
                    <select id="colleges" name="colleges[]" multiple required class="select">
                        @foreach ($colleges as $college)
                            <option value="{{ $college->id }}" @selected(in_array($college->id, old('colleges', [])))>
                                {{ $college->name }} ({{ $college->state->name }})
                            </option>
                        @endforeach
                    </select>
                    <p class="hint">Each selected college's TPO will review and approve the listing.</p>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('company.jobs.index') }}" class="btn btn--ghost">Cancel</a>
                <button type="submit" class="btn btn--primary">
                    <x-icon name="send" /> Publish job
                </button>
            </div>
        </div>
    </form>
@endsection
