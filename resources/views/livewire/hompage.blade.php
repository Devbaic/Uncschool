<main>
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h1>Streamline Your School Management</h1>
                <p>UNCschool Pro is a comprehensive solution designed to simplify school administration, enhance teaching, and improve student learning experiences.</p>
                <div class="hero-btns">
                    <a href="#" class="btn">Get Started</a>
                    <a href="/dmin" class="btn btn-outline">Login</a>
                </div>
            </div>
        </div>
    </section>

    <!-- User Roles Section -->
    <section class="roles" id="roles">
        <div class="container">
            <h2>User Roles</h2>
            <div class="roles-container">
                <div class="role-card">
                    <div class="role-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h3>Admin</h3>
                    <p>Manage school operations, user accounts, system settings, and generate comprehensive reports.</p>
                </div>
                <div class="role-card">
                    <div class="role-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3>Teacher</h3>
                    <p>Create lesson plans, record attendance, input grades, and communicate with students and parents.</p>
                </div>
                <div class="role-card">
                    <div class="role-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3>Student</h3>
                    <p>Access timetables, submit assignments, view grades, and track academic progress.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Subjects Section -->
    <section class="subjects" id="subjects">
        <div class="container">
            <h2>Subjects</h2>
            <div class="subjects-container">
        @if($sub -> isNotEmpty())
        @foreach ($sub as $item)


                <div class="subject-card">
                    <div class="subject-icon">
                    </div>
                    <h4>{{$item->name}}</h4>
                </div>

        @endforeach
        @endif
            </div>
        </div>
    </section>

    <!-- Timetable Section -->
    <section class="timetable" id="timetable">
        <div class="container">
            <h2>Weekly Timetable</h2>
            <div class="timetable-container">
                <table>
                    <thead>
                        <tr>
                            <th>Time/Day</th>
                            <th>Monday</th>
                            <th>Tuesday</th>
                            <th>Wednesday</th>
                            <th>Thursday</th>
                            <th>Friday</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                        <tr>





                            @php
                                $mondayPeriod = \App\Models\TimeTable::where('day', 'Monday')->first();
                                $mondayPeriod1 = \App\Models\TimeTable::where('day', 'Tuesday')->first();
                                $mondayPeriod2 = \App\Models\TimeTable::where('day', 'Wednesday')->first();
                                $mondayPeriod3 = \App\Models\TimeTable::where('day', 'Thursday')->first();
                                $mondayPeriod4 = \App\Models\TimeTable::where('day', 'Friday')->first();
                            @endphp
                            <td>{{ $mondayPeriod->created_at}}</td>
                            <td class="period">

                                    {{$mondayPeriod->subject->name ?? 'No Subject'}}
                                    <div class="period-details">
                                        {{ $mondayPeriod->subject->name ?? 'No Subject' }}<br>
                                        {{ $mondayPeriod->teacher->name ?? 'No Teacher' }}<br>

                                    </div>

                            </td>

                           <td class="period">
                                 {{$mondayPeriod1->subject->name ?? 'No Subject'}}
                                    <div class="period-details">
                                        {{ $mondayPeriod1->subject->name ?? 'No Subject' }}<br>
                                        {{ $mondayPeriod1->teacher->name ?? 'No Teacher' }}<br>

                                    </div>

                            </td>
                             <td class="period">
                                     {{$mondayPeriod2->subject->name ?? 'No Subject'}}
                                    <div class="period-details">
                                        {{ $mondayPeriod2->subject->name ?? 'No Subject' }}<br>
                                        {{ $mondayPeriod2->teacher->name ?? 'No Teacher' }}<br>

                                    </div>
                            </td>
                           <td class="period">

                                    {{$mondayPeriod3->subject->name ?? 'No Subject'}}
                                    <div class="period-details">
                                        {{ $mondayPeriod3->subject->name ?? 'No Subject' }}<br>
                                        {{ $mondayPeriod3->teacher->name ?? 'No Teacher' }}<br>

                                    </div>

                            </td>
                              <td class="period">

                                    {{$mondayPeriod4->subject->name ?? 'No Subject'}}
                                    <div class="period-details">
                                        {{ $mondayPeriod4->subject->name ?? 'No Subject' }}<br>
                                        {{ $mondayPeriod4->teacher->name ?? 'No Teacher' }}<br>
                             </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
  @php
    $exam1 = \App\Models\Exam::where('name', 'Mide Term')->first();
    $exam2 = \App\Models\Exam::where('name', 'Final')->first();
@endphp

                @if($exam1)
                    <section class="exams" id="exams">
                        <div class="container">
                            <h2>Upcoming Exams</h2>
                            <div class="exams-container">
                                <div class="exam-card">
                                    <h3><i class="fas fa-calendar-check exam-icon"></i> {{ $exam1->name }}</h3>
                                    <p>Mid-term exams assess student progress halfway through the semester. These exams cover all material taught up to that point.</p>
                                    <p><strong>Date Range:</strong> {{ $exam1->date ?? 'M d' }}</p>
                                    <p><strong>Subject:</strong> {{ $exam1->subject->name ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </section>
                @else
                    <p>No upcoming exams found.</p>
                @endif

                 @if($exam2)

                        <div class="container">
                                <div class="exam-card">
                                    <h3><i class="fas fa-calendar-check exam-icon"></i> {{ $exam2->name }}</h3>
                                    <p>Mid-term exams assess student progress halfway through the semester. These exams cover all material taught up to that point.</p>
                                    <p><strong>Date Range:</strong> {{ $exam2->date ?? 'M d' }}</p>
                                    <p><strong>Subject:</strong> {{ $exam2->subject->name ?? 'N/A' }}</p>
                                </div>
                        </div>

                @else
                    <p>No upcoming exams found.</p>
                @endif
            </div>
        </div>
    </section>

    <!-- Marks Section -->
    <section class="marks" id="marks">
        <div class="container">
            <h2>Student Performance</h2>
            <div class="filters">
                <button class="filter-btn active">All Subjects</button>
              
            </div>
            <div class="chart-container">
                <div class="chart-placeholder">
                    <p>Interactive Performance Chart Will Appear Here</p>
                </div>
                <p>Track student progress over time with our comprehensive analytics dashboard. View trends, identify areas for improvement, and celebrate successes.</p>
            </div>
        </div>
    </section>

</main>
