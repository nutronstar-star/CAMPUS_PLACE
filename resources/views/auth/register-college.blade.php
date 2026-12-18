<x-guest-layout>
    <h1 class="auth__title">Register your college</h1>
    <p class="auth__sub">Submit your AICTE / UGC details for verification. Our team reviews every application.</p>

    <form method="POST" action="{{ url('/register/college') }}" enctype="multipart/form-data" class="auth__form">
        @csrf

        @include('layouts.partials.alerts')

        <div class="form-grid">
            <div class="field">
                <x-input-label for="college_name" value="College name" />
                <x-text-input id="college_name" type="text" name="college_name" :value="old('college_name')" placeholder="Official college name" required />
            </div>
            <div class="field">
                <x-input-label for="college_code" value="AICTE / UGC code" />
                <x-text-input id="college_code" type="text" name="college_code" :value="old('college_code')" placeholder="Institution code" required />
            </div>

            <div class="field">
                <x-input-label for="state_id" value="State" />
                <select name="state_id" id="state_id" required class="select">
                    <option value="">Select state…</option>
                    @foreach ($states as $s)
                        <option value="{{ $s->id }}" @selected(old('state_id') == $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <x-input-label for="city" value="City" />
                <x-text-input id="city" type="text" name="city" :value="old('city')" placeholder="City" required />
            </div>

            <div class="field">
                <x-input-label for="tpo_name" value="TPO name" />
                <x-text-input id="tpo_name" type="text" name="tpo_name" :value="old('tpo_name')" placeholder="Training & placement officer" required />
            </div>
            <div class="field">
                <x-input-label for="name" value="Login name" />
                <x-text-input id="name" type="text" name="name" :value="old('name')" placeholder="Your display name" required />
            </div>

            <div class="field">
                <x-input-label for="email" value="Official email" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="tpo@college.edu" required />
            </div>
            <div class="field">
                <x-input-label for="password" value="Password" />
                <x-text-input id="password" type="password" name="password" placeholder="Min 6 chars, 1 uppercase, 1 number" required />
            </div>

            <div class="field">
                <x-input-label for="password_confirmation" value="Confirm password" />
                <x-text-input id="password_confirmation" type="password" name="password_confirmation" placeholder="Repeat password" required />
            </div>
            <div class="field">
                <x-input-label for="aicte_certificate" value="AICTE / UGC certificate" />
                <input id="aicte_certificate" type="file" name="aicte_certificate" accept=".pdf" required class="file-input">
                <p class="hint">PDF only, max 5 MB.</p>
            </div>
        </div>

        <button type="submit" class="btn btn--primary btn--block btn--lg">Apply for verification</button>
    </form>

    <div class="auth__register">
        <p>Already registered?</p>
        <a href="{{ route('login') }}" class="auth__link">Log in to your account</a>
    </div>
</x-guest-layout>
