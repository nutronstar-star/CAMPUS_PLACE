<x-guest-layout>
    <h1 class="auth__title">Verify your email</h1>
    <p class="auth__sub">
        We've emailed a verification link to your inbox. Open it to activate your account — then you can start using CampusPlace.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert--success mt-6" role="status">
            <x-icon name="check-circle" />
            <div>A new verification link has been sent to your email address.</div>
        </div>
    @endif

    <div class="auth__form">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn--primary btn--block btn--lg">
                <x-icon name="mail" /> Resend verification email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn--ghost btn--block">Log out</button>
        </form>
    </div>
</x-guest-layout>
