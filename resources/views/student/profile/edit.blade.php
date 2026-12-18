@extends('layouts.student')

@section('page-title', 'My profile')

@section('content')
    <div class="page-bar">
        <p class="page-sub">Update your skills and resume. Academic details are locked by your TPO.</p>
    </div>

    @include('layouts.partials.alerts')

    @php $activeResume = $student->resumes->where('is_default', true)->first(); @endphp

    <div class="grid grid-main">
        <section class="card">
            <div class="card__head">
                <div>
                    <h3 class="card__title">Personal details</h3>
                    <p class="card__sub">This is what recruiters see on your applications.</p>
                </div>
            </div>
            <div class="card__body">
                <form action="{{ route('student.profile.update') }}" method="POST">
                    @csrf

                    <div class="field">
                        <label class="label" for="skills">Skills</label>
                        @php $skillsString = $student->skills ? implode(', ', $student->skills) : ''; @endphp
                        <input id="skills" type="text" name="skills" value="{{ old('skills', $skillsString) }}"
                               placeholder="e.g. Python, Java, React, SQL" class="input">
                        <p class="hint">Separate skills with commas.</p>
                    </div>

                    <div class="field mt-6">
                        <label class="label" for="bio">Short introduction</label>
                        <textarea id="bio" name="bio" rows="6" class="textarea"
                                  placeholder="Tell companies about yourself, your projects and what you're looking for.">{{ old('bio', $student->bio) }}</textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn--primary">
                            <x-icon name="check" /> Save changes
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <div class="stack">
            <section class="card">
                <div class="card__head">
                    <div>
                        <h3 class="card__title">Academic info</h3>
                        <p class="card__sub">Maintained by your placement cell</p>
                    </div>
                    <span class="badge badge--neutral"><x-icon name="lock" class="ic--sm" /> Locked</span>
                </div>
                <div class="card__body">
                    <dl class="profile-list">
                        <div class="profile-row">
                            <dt>College</dt>
                            <dd>{{ $student->college->name }}</dd>
                        </div>
                        <div class="profile-row">
                            <dt>Department</dt>
                            <dd>{{ $student->department->name ?? '—' }}</dd>
                        </div>
                        <div class="profile-row">
                            <dt>Enrollment</dt>
                            <dd>{{ $student->enrollment_no }}</dd>
                        </div>
                        <div class="profile-row">
                            <dt>CGPA</dt>
                            <dd>{{ $student->cgpa }}</dd>
                        </div>
                        <div class="profile-row">
                            <dt>Backlogs</dt>
                            <dd>{{ $student->backlogs }}</dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section class="card">
                <div class="card__head">
                    <div>
                        <h3 class="card__title">Resume</h3>
                        <p class="card__sub">PDF, up to 5 MB</p>
                    </div>
                </div>
                <div class="card__body">
                    @if ($activeResume)
                        <div class="alert alert--success">
                            <x-icon name="file-text" />
                            <div>
                                Resume v{{ $activeResume->version }} is active.
                                <a href="{{ asset('storage/' . $activeResume->resume_url) }}" target="_blank" rel="noopener" class="auth__link">View</a>
                            </div>
                        </div>
                    @else
                        <div class="alert alert--warning">
                            <x-icon name="alert" />
                            <div>No resume uploaded yet. You need one to apply.</div>
                        </div>
                    @endif

                    <form action="{{ route('student.profile.resume') }}" method="POST" enctype="multipart/form-data" class="mt-4">
                        @csrf
                        <div class="field">
                            <label class="label" for="resume">Upload a new resume</label>
                            <input id="resume" type="file" name="resume" accept=".pdf" required class="file-input">
                        </div>
                        <button type="submit" class="btn btn--primary btn--block mt-4">
                            <x-icon name="upload" /> Upload resume
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection
