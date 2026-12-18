<x-app-layout>
    <x-slot name="header">
        <p class="eyebrow"><x-icon name="user" /> Account</p>
        <h1 class="page-title mt-2">{{ __('Profile') }}</h1>
    </x-slot>

    <div class="stack profile-stack">
        <section class="card">
            <div class="card__body">
                @include('profile.partials.update-profile-information-form')
            </div>
        </section>

        <section class="card">
            <div class="card__body">
                @include('profile.partials.update-password-form')
            </div>
        </section>

        <section class="card card--danger">
            <div class="card__body">
                @include('profile.partials.delete-user-form')
            </div>
        </section>
    </div>
</x-app-layout>
