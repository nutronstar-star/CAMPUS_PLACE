<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="description" content="CampusPlace — a national placement management system for India. Verified colleges, approved recruiters, DPDP-compliant hiring.">
    <meta name="theme-color" content="#0b1220">
    <title>CampusPlace — National Placement Management System</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/campusplace-icon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="role-public">
    <header class="site-header">
        <div class="site-header__inner">
            <a href="{{ url('/') }}" class="site-brand">
                <img src="{{ asset('images/campusplace-icon.svg') }}" alt="">
                <span>Campus<em>Place</em></span>
            </a>

            <nav class="site-nav">
                <a href="#features">Platform</a>
                <a href="#roles">For your role</a>
                <a href="#how">How it works</a>
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn--primary btn--sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Log in</a>
                    <a href="{{ route('register') }}" class="btn btn--primary btn--sm">Get started</a>
                @endauth
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="hero__inner">
            <div class="hero__copy">
                <span class="hero__badge">
                    <span class="dot"></span>
                    National recruitment portal
                </span>

                <h1 class="hero__title">
                    Where India's colleges<br>
                    meet <span class="grad-text">India's recruiters</span>.
                </h1>

                <p class="hero__lead">
                    CampusPlace digitizes the entire campus recruitment lifecycle — from college verification to offer
                    acceptance — on one secure, DPDP-compliant platform.
                </p>

                <div class="hero__cta">
                    <a href="{{ route('register.student') }}" class="btn btn--primary btn--lg">
                        <x-icon name="graduation" /> I'm a student
                    </a>
                    <a href="{{ route('register.college') }}" class="btn btn--lg">
                        <x-icon name="building" /> Register a college
                    </a>
                    <a href="{{ route('register.company') }}" class="btn btn--lg">
                        <x-icon name="briefcase" /> Hire talent
                    </a>
                </div>

                <div class="hero__trust">
                    <span><span class="dot"></span> Free for colleges</span>
                    <span><span class="dot"></span> DPDP compliant</span>
                    <span><span class="dot"></span> AICTE / UGC verified</span>
                </div>
            </div>

            <div class="hero__visual">
                <span class="hero__glow hero__glow--one"></span>
                <span class="hero__glow hero__glow--two"></span>

                <div class="hero__frame">
                    <img src="{{ asset('images/campusplace-logo.svg') }}" alt="CampusPlace placement platform">
                </div>

                <div class="float-card float-card--top">
                    <span class="float-card__icon"><x-icon name="shield" /></span>
                    <span>
                        <span class="float-card__title">Verified campuses</span>
                        <span class="float-card__sub">AICTE / UGC reviewed</span>
                    </span>
                </div>

                <div class="float-card float-card--bottom">
                    <span class="float-card__icon"><x-icon name="award" /></span>
                    <span>
                        <span class="float-card__title">Offers tracked</span>
                        <span class="float-card__sub">Shortlist → interview → offer</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <section class="stat-band">
        <div class="stat-band__inner">
            <div class="band-stat">
                <div class="band-stat__value">5+</div>
                <div class="band-stat__label">Verified colleges</div>
            </div>
            <div class="band-stat">
                <div class="band-stat__value band-stat__value--teal">10+</div>
                <div class="band-stat__label">Students onboard</div>
            </div>
            <div class="band-stat">
                <div class="band-stat__value band-stat__value--emerald">5</div>
                <div class="band-stat__label">States covered</div>
            </div>
            <div class="band-stat">
                <div class="band-stat__value band-stat__value--amber">100%</div>
                <div class="band-stat__label">Free platform</div>
            </div>
        </div>
    </section>

    <section class="section" id="features">
        <div class="section__inner">
            <div class="section__head">
                <p class="eyebrow"><x-icon name="sparkles" /> The platform</p>
                <h2 class="section__title">Everything a placement cell needs</h2>
                <p class="section__sub">
                    Four roles, one platform. Strict data isolation, automated eligibility and end-to-end hiring —
                    replacing spreadsheets, email threads and notice boards.
                </p>
            </div>

            <div class="feature-grid">
                <article class="feature">
                    <span class="feature__icon feature__icon--sky"><x-icon name="shield" /></span>
                    <h3 class="feature__title">College verification</h3>
                    <p class="feature__text">AICTE / UGC document checks by the Super Admin ensure only genuine colleges join the network.</p>
                </article>
                <article class="feature">
                    <span class="feature__icon feature__icon--teal"><x-icon name="target" /></span>
                    <h3 class="feature__title">Auto eligibility engine</h3>
                    <p class="feature__text">CGPA, backlogs, department, passing year and skills are checked before a student can apply.</p>
                </article>
                <article class="feature">
                    <span class="feature__icon feature__icon--emerald"><x-icon name="lock" /></span>
                    <h3 class="feature__title">Strict data isolation</h3>
                    <p class="feature__text">Every college sees only its own students, jobs and applications. No cross-college leakage.</p>
                </article>
                <article class="feature">
                    <span class="feature__icon feature__icon--amber"><x-icon name="file-text" /></span>
                    <h3 class="feature__title">DPDP compliant</h3>
                    <p class="feature__text">Explicit consent capture, data access logs and lifetime audit trails aligned with India's DPDP Act.</p>
                </article>
                <article class="feature">
                    <span class="feature__icon feature__icon--indigo"><x-icon name="chart" /></span>
                    <h3 class="feature__title">National reports</h3>
                    <p class="feature__text">State-wise and college-wise placement analytics for NAAC / NIRF accreditation reporting.</p>
                </article>
                <article class="feature">
                    <span class="feature__icon feature__icon--rose"><x-icon name="rocket" /></span>
                    <h3 class="feature__title">End-to-end hiring</h3>
                    <p class="feature__text">Shortlist → interview → offer letter → student acceptance → placement record, in one flow.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section section--alt" id="roles">
        <div class="section__inner">
            <div class="section__head">
                <p class="eyebrow"><x-icon name="layers" /> Built for four roles</p>
                <h2 class="section__title">One account, exactly the right view</h2>
                <p class="section__sub">Each role gets its own secure dashboard with the permissions it needs — and nothing more.</p>
            </div>

            <div class="role-grid">
                <a href="{{ route('register.student') }}" class="role-card role-card--student">
                    <span class="role-card__icon"><x-icon name="graduation" /></span>
                    <h3 class="role-card__title">Students</h3>
                    <p class="role-card__text">Register under your college, upload resumes and apply to approved jobs.</p>
                    <span class="role-card__link">Register <x-icon name="arrow-right" /></span>
                </a>
                <a href="{{ route('register.college') }}" class="role-card role-card--college">
                    <span class="role-card__icon"><x-icon name="building" /></span>
                    <h3 class="role-card__title">Colleges / TPO</h3>
                    <p class="role-card__text">Approve companies and jobs, manage students and generate placement reports.</p>
                    <span class="role-card__link">Register <x-icon name="arrow-right" /></span>
                </a>
                <a href="{{ route('register.company') }}" class="role-card role-card--company">
                    <span class="role-card__icon"><x-icon name="briefcase" /></span>
                    <h3 class="role-card__title">Companies</h3>
                    <p class="role-card__text">Post jobs to targeted colleges, shortlist, interview and release offers.</p>
                    <span class="role-card__link">Register <x-icon name="arrow-right" /></span>
                </a>
                <a href="{{ route('login') }}" class="role-card role-card--super">
                    <span class="role-card__icon"><x-icon name="shield" /></span>
                    <h3 class="role-card__title">Super Admin</h3>
                    <p class="role-card__text">National oversight, verification, blacklisting and security audit logs.</p>
                    <span class="role-card__link">Log in <x-icon name="arrow-right" /></span>
                </a>
            </div>
        </div>
    </section>

    <section class="section" id="how">
        <div class="section__inner">
            <div class="section__head">
                <p class="eyebrow"><x-icon name="activity" /> How it works</p>
                <h2 class="section__title">Six steps from registration to placement</h2>
                <p class="section__sub">A transparent flow that keeps colleges, students and recruiters in sync.</p>
            </div>

            <ol class="steps">
                <li class="step">
                    <span class="step__num">1</span>
                    <h3 class="step__title">College verifies</h3>
                    <p class="step__text">The Super Admin reviews AICTE / UGC documents and activates the TPO account.</p>
                </li>
                <li class="step">
                    <span class="step__num">2</span>
                    <h3 class="step__title">Company posts a job</h3>
                    <p class="step__text">The recruiter selects target colleges and defines eligibility criteria.</p>
                </li>
                <li class="step">
                    <span class="step__num">3</span>
                    <h3 class="step__title">TPO approves</h3>
                    <p class="step__text">The college approves the job for its students. Only then does it become visible.</p>
                </li>
                <li class="step">
                    <span class="step__num">4</span>
                    <h3 class="step__title">Student applies</h3>
                    <p class="step__text">Eligibility is checked automatically. Ineligible students see the exact reason.</p>
                </li>
                <li class="step">
                    <span class="step__num">5</span>
                    <h3 class="step__title">Interview &amp; offer</h3>
                    <p class="step__text">The company shortlists, schedules interviews and uploads the offer letter.</p>
                </li>
                <li class="step">
                    <span class="step__num">6</span>
                    <h3 class="step__title">Placement recorded</h3>
                    <p class="step__text">The student accepts. Placement records and reports update instantly.</p>
                </li>
            </ol>
        </div>
    </section>

    <section class="cta-band">
        <h2 class="cta-band__title">Free for all colleges and students.</h2>
        <p class="cta-band__text">Join India's national placement network. No subscription, no per-student fee — ever.</p>
        <div class="cta-band__actions">
            <a href="{{ route('register') }}" class="btn btn--white btn--lg">Get started</a>
            <a href="{{ route('login') }}" class="btn btn--ghost-light btn--lg">I already have an account</a>
        </div>
    </section>

    <footer class="site-footer">
        <div class="site-footer__inner">
            <span class="site-footer__brand">
                <img src="{{ asset('images/campusplace-icon.svg') }}" alt="">
                CampusPlace
            </span>
            <p>National placement management system · DPDP compliant · BCA 5th semester project</p>
            <p>&copy; {{ date('Y') }} CampusPlace</p>
        </div>
    </footer>
</body>
</html>
