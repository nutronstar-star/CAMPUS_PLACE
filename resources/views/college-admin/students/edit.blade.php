@extends('layouts.college-admin')

@section('page-title', 'Edit student record')

@section('content')
    <div class="page-bar">
        <div>
            <p class="eyebrow"><x-icon name="edit" /> Academic record</p>
            <p class="page-sub mt-2">
                <strong>{{ $student->user->name }}</strong> · <span class="mono">{{ $student->enrollment_no }}</span>
            </p>
        </div>
        <div class="page-actions">
            <a href="{{ route('college.students.index') }}" class="btn btn--ghost">
                <x-icon name="arrow-left" /> Back to students
            </a>
        </div>
    </div>

    @include('layouts.partials.alerts')

    <form action="{{ route('college.students.update', $student) }}" method="POST" class="card form-card">
        @csrf

        <div class="card__head">
            <div>
                <h3 class="card__title">Official details</h3>
                <p class="card__sub">These values drive the automatic eligibility checks for every job.</p>
            </div>
            <span class="badge badge--accent"><x-icon name="lock" class="ic--sm" /> TPO controlled</span>
        </div>

        <div class="card__body">
            <div class="form-grid">
                <div class="field">
                    <label class="label" for="cgpa">Official CGPA</label>
                    <input id="cgpa" type="number" step="0.01" min="0" max="10" name="cgpa"
                           value="{{ old('cgpa', $student->cgpa) }}" required class="input">
                </div>

                <div class="field">
                    <label class="label" for="backlogs">Active backlogs</label>
                    <input id="backlogs" type="number" min="0" name="backlogs"
                           value="{{ old('backlogs', $student->backlogs) }}" required class="input">
                </div>

                <div class="field field--full">
                    <label class="label" for="passing_year">Passing year</label>
                    <input id="passing_year" type="number" name="passing_year"
                           value="{{ old('passing_year', $student->passing_year) }}" required class="input">
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('college.students.index') }}" class="btn btn--ghost">Cancel</a>
                <button type="submit" class="btn btn--primary">
                    <x-icon name="check" /> Save official record
                </button>
            </div>
        </div>
    </form>
@endsection
