<aside class="main-sidebar elevation-4" style="
    background-image: url('/images/sidebar-bg.jpg');
    background-size: cover;
    background-position: center;
    color: #000;
">

    <!-- Brand Logo -->
    <a href="#" class="brand-link d-flex align-items-center justify-content-center" style="color: #000;">
        <!-- Logo Image -->
        <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 80px; margin-right: 8px;">

    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-3">
            <ul class="nav nav-pills nav-sidebar flex-column gap-1" data-widget="treeview" role="menu" data-accordion="false">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" style="color: #000;">
                        <i class="nav-icon fas fa-tachometer-alt text-black"></i>
                        <p class="ms-2">Dashboard</p>
                    </a>
                </li>

                @auth
                    @if(auth()->user()->role === 'instructor')
                        <li class="nav-item">
                            <a href="{{ route('instructor.courses.create') }}" class="nav-link" style="color: #000;">
                                <i class="nav-icon fas fa-plus-circle text-black"></i>
                                <p class="ms-2">Create Course</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('instructor.courses.get') }}" class="nav-link" style="color: #000;">
                                <i class="nav-icon fas fa-book-open text-black"></i>
                                <p class="ms-2">My Courses</p>
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->role === 'student')
                        <li class="nav-item">
                            <a href="{{ route('student.courses') }}" class="nav-link" style="color: #000;">
                                <i class="nav-icon fas fa-book-reader text-black"></i>
                                <p class="ms-2">My Courses</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('student.available-courses') }}" class="nav-link" style="color: #000;">
                                <i class="nav-icon fas fa-th-list text-black"></i>
                                <p class="ms-2">Available Courses</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('student.exams') }}" class="nav-link" style="color: #000;">
                                <i class="nav-icon fas fa-file-alt text-black"></i>
                                <p class="ms-2">Exams</p>
                            </a>
                        </li>
                    @endif
                @endauth

                {{-- <!-- Logout -->
                <li class="nav-item mt-3 border-top pt-2">
                    <a href="#" class="nav-link text-danger" onclick="event.preventDefault(); document.getElementById('logoutform').submit();" style="color: #000;">
                        <i class="nav-icon fas fa-sign-out-alt text-black"></i>
                        <p class="ms-2">{{ trans('global.logout') }}</p>
                    </a>
                </li> --}}
            </ul>
        </nav>
    </div>
</aside>
