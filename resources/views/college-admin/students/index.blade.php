@extends('layouts.college-admin')

@section('page-title', 'Students')

@section('content')
    <div class="page-bar">
        <p class="page-sub">View and update official academic records for students at your college.</p>
    </div>

    @include('layouts.partials.alerts')

    <section class="card">
        <div class="card__head">
            <div>
                <h3 class="card__title">Registered students</h3>
                <p class="card__sub">{{ $students->total() }} student{{ $students->total() === 1 ? '' : 's' }} found</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Dept &amp; enrollment</th>
                        <th>CGPA</th>
                        <th>Backlogs</th>
                        <th>Status</th>
                        <th class="num">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>
                                <div class="cell-title">{{ $student->user->name }}</div>
                                <div class="cell-sub">{{ $student->user->email }}</div>
                            </td>
                            <td>
                                <div>{{ $student->department->code }}</div>
                                <div class="cell-sub mono">{{ $student->enrollment_no }}</div>
                            </td>
                            <td><strong>{{ $student->cgpa }}</strong></td>
                            <td>{{ $student->backlogs }}</td>
                            <td>
                                @if ($student->status === 'placed')
                                    <span class="badge badge--success"><span class="dot"></span> Placed</span>
                                @else
                                    <span class="badge badge--info"><span class="dot"></span> Active</span>
                                @endif
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('college.students.edit', $student) }}" class="btn btn--sm btn--primary">
                                        <x-icon name="edit" /> Edit academic data
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">
                                <div class="empty">
                                    <span class="empty__icon"><x-icon name="users" /></span>
                                    <p class="empty__title">No students found</p>
                                    <p class="empty__text">Students appear here once they register under your college.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{ $students->links() }}
@endsection
