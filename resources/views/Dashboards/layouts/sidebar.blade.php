<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title" data-key="t-menu">Menu</li>

                <li>
                    <a href="{{ route('Cms.index') }}">
                        <i data-feather="home"></i>
                        <span data-key="t-dashboard">Dashboard</span>
                    </a>
                </li>

                @if(auth()->user()->role === 'admin')
                    <li>
                        <a href="{{ route('Users.index') }}">
                            <i data-feather="users"></i>
                            <span data-key="t-users">Users</span>
                        </a>
                    </li>
                @endif

                @if(in_array(auth()->user()->role, ['admin', 'student', 'teacher']))
                    <li>
                        <a href="{{ route('attendances.index') }}">
                            <i data-feather="check-square"></i>
                            <span data-key="t-attendance">Attendance</span>
                        </a>
                    </li>
                @endif

                @if(in_array(auth()->user()->role, ['admin', 'teacher']))
                    <li>
                        <a href="{{ route('courses.index') }}">
                            <i data-feather="book"></i>
                            <span data-key="t-courses">Courses</span>
                        </a>
                    </li>
                @endif

                @if(in_array(auth()->user()->role, ['admin', 'student', 'teacher']))
                    <li>
                        <a href="{{ route('course-users.index') }}">
                            <i data-feather="book"></i>
                            <span data-key="t-courses">Users Courses</span>
                        </a>
                    </li>
                @endif

                @if(in_array(auth()->user()->role, ['admin', 'student', 'teacher']))
                    <li>
                        <a href="{{ route('lectures.index') }}">
                            <i data-feather="calendar"></i>
                            <span data-key="t-lecture">Lecture</span>
                        </a>
                    </li>
                @endif
            </ul>


            <div class="card sidebar-alert border-0 text-center mx-4 mb-0 mt-5">
                <div class="card-body">
                    <img src="assets/images/giftbox.png" alt="">
                    <div class="mt-4">
                        <h5 class="alertcard-title font-size-16">Our News</h5>
                        <p class="font-size-13">Upgrade your plan from a Free trial, to select ‘Business Plan’.</p>
                        <a href="#!" class="btn btn-primary mt-2">Upgrade Now</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Sidebar -->
    </div>
</div>
