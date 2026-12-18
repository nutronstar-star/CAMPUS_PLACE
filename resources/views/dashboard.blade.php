<x-app-layout>
    <x-slot name="header">
        <p class="eyebrow"><x-icon name="home" /> Overview</p>
        <h1 class="page-title mt-2">{{ __('Dashboard') }}</h1>
    </x-slot>

    <section class="card">
        <div class="card__body">
            <p class="empty__title">{{ __("You're logged in!") }}</p>
            <p class="empty__text mt-2">Use the navigation above to reach your workspace.</p>
        </div>
    </section>
</x-app-layout>
