@extends('layouts.college-admin')

@section('page-title', 'Send announcement')

@section('content')
    <div class="page-bar">
        <p class="page-sub">Send a notification to every registered student at your college.</p>
    </div>

    @include('layouts.partials.alerts')

    <form action="{{ route('college.notifications.store') }}" method="POST" class="card form-card">
        @csrf

        <div class="card__head">
            <div>
                <h3 class="card__title">New announcement</h3>
                <p class="card__sub">Students see this in their notification bell instantly.</p>
            </div>
            <span class="badge badge--accent"><x-icon name="bell" class="ic--sm" /> Broadcast</span>
        </div>

        <div class="card__body">
            <div class="stack stack--sm">
                <div class="field">
                    <label class="label" for="title">Notification title</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required
                           placeholder="e.g. Google Placement Drive" class="input">
                </div>

                <div class="field">
                    <label class="label" for="message">Message</label>
                    <textarea id="message" name="message" rows="5" required class="textarea"
                              placeholder="Type your announcement here...">{{ old('message') }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn--primary">
                    <x-icon name="send" /> Send to all students
                </button>
            </div>
        </div>
    </form>
@endsection
