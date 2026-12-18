<x-guest-layout>
    <h1 class="auth__title">Register your company</h1>
    <p class="auth__sub">Create a recruiter account and start hiring from verified campuses.</p>

    <form method="POST" action="{{ url('/register/company') }}" class="auth__form">
        @csrf

        @include('layouts.partials.alerts')

        <div class="form-grid">
            <div class="field">
                <x-input-label for="company_name" value="Company name" />
                <x-text-input id="company_name" type="text" name="company_name" :value="old('company_name')" placeholder="Legal company name" required />
            </div>
            <div class="field">
                <x-input-label for="industry" value="Industry" />
                <x-text-input id="industry" type="text" name="industry" :value="old('industry')" placeholder="e.g. IT, finance, manufacturing" required />
            </div>

            <div class="field">
                <x-input-label for="hr_name" value="HR contact name" />
                <x-text-input id="hr_name" type="text" name="hr_name" :value="old('hr_name')" placeholder="Primary recruiter" required />
            </div>
            <div class="field">
                <x-input-label for="hr_phone" value="HR phone" />
                <x-text-input id="hr_phone" type="text" name="hr_phone" :value="old('hr_phone')" placeholder="+91…" required />
            </div>

            <div class="field">
                <x-input-label for="name" value="Login name" />
                <x-text-input id="name" type="text" name="name" :value="old('name')" placeholder="Your display name" required />
            </div>
            <div class="field">
                <x-input-label for="email" value="Company email" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="hr@company.com" required />
            </div>

            <div class="field">
                <x-input-label for="password" value="Password" />
                <x-text-input id="password" type="password" name="password" placeholder="Min 6 chars, 1 uppercase, 1 number" required />
            </div>
            <div class="field">
                <x-input-label for="password_confirmation" value="Confirm password" />
                <x-text-input id="password_confirmation" type="password" name="password_confirmation" placeholder="Repeat password" required />
            </div>

            <div class="field field--full">
                <label class="checkbox">
                    <input type="checkbox" name="dpdp_consent" required>
                    <span>I consent to the DPDP Act, 2023 data collection policy.</span>
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn--primary btn--block btn--lg">Register as company</button>
    </form>

    <div class="auth__register">
        <p>Already registered?</p>
        <a href="{{ route('login') }}" class="auth__link">Log in to your account</a>
    </div>
</x-guest-layout>
