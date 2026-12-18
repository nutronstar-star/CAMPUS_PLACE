@extends('layouts.company')

@section('page-title', 'Schedule interview')

@section('content')
    <div class="page-bar">
        <div>
            <p class="eyebrow"><x-icon name="calendar" /> {{ $application->job->title }}</p>
            <p class="page-sub mt-2">
                Candidate: <strong>{{ $application->student->user->name }}</strong>
            </p>
        </div>
        <div class="page-actions">
            <a href="{{ route('company.jobs.applicants', $application->job_id) }}" class="btn btn--ghost">
                <x-icon name="arrow-left" /> Back to applicants
            </a>
        </div>
    </div>

    @include('layouts.partials.alerts')

    <form action="{{ route('company.interviews.store', $application) }}" method="POST" class="card form-card">
        @csrf

        <div class="card__head">
            <div>
                <h3 class="card__title">Interview details</h3>
                <p class="card__sub">The student receives an instant notification with the schedule.</p>
            </div>
        </div>

        <div class="card__body">
            <div class="form-grid">
                <div class="field">
                    <label class="label" for="scheduled_at">Date &amp; time</label>
                    <input id="scheduled_at" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}" required class="input">
                </div>

                <div class="field">
                    <label class="label" for="mode">Mode</label>
                    <select name="mode" id="mode" class="select" onchange="toggleLinkFields()">
                        <option value="online" @selected(old('mode', 'online') === 'online')>Online</option>
                        <option value="offline" @selected(old('mode') === 'offline')>Offline</option>
                    </select>
                </div>

                <div class="field field--full" id="online_fields">
                    <label class="label" for="meeting_link">Meeting link <span>(Google Meet / Zoom)</span></label>
                    <input id="meeting_link" type="url" name="meeting_link" value="{{ old('meeting_link') }}"
                           placeholder="https://meet.google.com/..." class="input">
                </div>

                <div class="field field--full hidden" id="offline_fields">
                    <label class="label" for="venue">Venue address</label>
                    <input id="venue" type="text" name="venue" value="{{ old('venue') }}"
                           placeholder="Company office address" class="input">
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('company.jobs.applicants', $application->job_id) }}" class="btn btn--ghost">Cancel</a>
                <button type="submit" class="btn btn--primary">
                    <x-icon name="send" /> Send invite
                </button>
            </div>
        </div>
    </form>

    <script>
        function toggleLinkFields() {
            const mode = document.getElementById('mode').value;
            document.getElementById('online_fields').classList.toggle('hidden', mode !== 'online');
            document.getElementById('offline_fields').classList.toggle('hidden', mode !== 'offline');
        }
        document.addEventListener('DOMContentLoaded', toggleLinkFields);
    </script>
@endsection
