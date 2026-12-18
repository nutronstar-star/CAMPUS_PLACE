<x-guest-layout>
    <h1 class="auth__title">Create a student account</h1>
    <p class="auth__sub">Register under your college to apply for approved jobs.</p>

    <form method="POST" action="{{ url('/register/student') }}" class="auth__form">
        @csrf

        @include('layouts.partials.alerts')

        <div class="form-grid">
            <div class="field">
                <x-input-label for="name" value="Full name" />
                <x-text-input id="name" type="text" name="name" :value="old('name')" placeholder="Your full name" required />
            </div>
            <div class="field">
                <x-input-label for="email" value="Email address" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="you@college.edu" required />
            </div>

            <div class="field">
                <x-input-label for="college_id" value="College" />
                <select name="college_id" id="college_id" required class="select" onchange="filterDepartments()">
                    <option value="">Select college…</option>
                    @foreach ($colleges as $c)
                        <option value="{{ $c->id }}" @selected(old('college_id') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <x-input-label for="department_id" value="Department" />
                <select name="department_id" id="department_id" required class="select">
                    <option value="">Select college first…</option>
                    @foreach ($colleges as $c)
                        @foreach ($c->departments as $d)
                            <option value="{{ $d->id }}" data-college="{{ $c->id }}" @selected(old('department_id') == $d->id)>
                                {{ $d->name }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
            </div>

            <div class="field field--full">
                <x-input-label for="enrollment_no" value="Enrollment number" />
                <x-text-input id="enrollment_no" type="text" name="enrollment_no" :value="old('enrollment_no')" placeholder="e.g. 21BCS1234" required />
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
                    <span>I consent to the collection and processing of my personal data in accordance with the DPDP Act, 2023.</span>
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn--primary btn--block btn--lg">Register as student</button>
    </form>

    <div class="auth__register">
        <p>Already registered?</p>
        <a href="{{ route('login') }}" class="auth__link">Log in to your account</a>
    </div>

    <script>
        function filterDepartments() {
            const collegeId = document.getElementById('college_id').value;
            const deptSelect = document.getElementById('department_id');
            const options = deptSelect.querySelectorAll('option[data-college]');

            options.forEach(opt => {
                opt.hidden = (opt.dataset.college !== collegeId);
            });

            const placeholder = deptSelect.querySelector('option[value=""]');
            if (placeholder) {
                placeholder.textContent = collegeId ? 'Select department…' : 'Select college first…';
            }

            const selected = deptSelect.options[deptSelect.selectedIndex];
            if (selected && selected.dataset.college && selected.dataset.college !== collegeId) {
                deptSelect.value = '';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            filterDepartments();
            const collegeId = document.getElementById('college_id').value;
            const oldDept = "{{ old('department_id') }}";
            if (collegeId && oldDept) {
                const deptSelect = document.getElementById('department_id');
                const opt = deptSelect.querySelector('option[value="' + oldDept + '"]');
                if (opt && !opt.hidden) deptSelect.value = oldDept;
            }
        });
    </script>
</x-guest-layout>
