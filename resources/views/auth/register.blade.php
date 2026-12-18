<x-guest-layout>
    <h1 class="auth__title">Create a student account</h1>
    <p class="auth__sub">Join through your college and start applying to approved jobs.</p>

    <div class="role-options">
        <a href="{{ route('register.student') }}" class="role-option">
            <span class="role-option__icon"><x-icon name="graduation" /></span>
            <span>
                <span class="role-option__title">I am a student</span>
                <span class="role-option__text">Apply to jobs approved by your college.</span>
            </span>
            <x-icon name="arrow-right" class="role-option__arrow" />
        </a>

        <a href="{{ route('register.college') }}" class="role-option">
            <span class="role-option__icon"><x-icon name="building" /></span>
            <span>
                <span class="role-option__title">I am a college / TPO</span>
                <span class="role-option__text">Run placements, approve jobs and report outcomes.</span>
            </span>
            <x-icon name="arrow-right" class="role-option__arrow" />
        </a>

        <a href="{{ route('register.company') }}" class="role-option">
            <span class="role-option__icon"><x-icon name="briefcase" /></span>
            <span>
                <span class="role-option__title">I am a company</span>
                <span class="role-option__text">Post jobs and hire campus-ready talent.</span>
            </span>
            <x-icon name="arrow-right" class="role-option__arrow" />
        </a>
    </div>

    <div class="auth__register">
        <p>Already have an account?</p>
        <a href="{{ route('login') }}" class="btn btn--block">Log in instead</a>
    </div>
</x-guest-layout>
