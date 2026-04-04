<!-- partial:partials/_sidebar.html -->
<nav class="sidebar">
    <div class="sidebar-header">
        <a href="#" class="sidebar-brand">
            ERU<span>Admission</span>
        </a>
        <div class="sidebar-toggler not-active">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    <div class="sidebar-body">
        <ul class="nav">
            @auth
                @if(Auth::user()->role === 'admin')
                    <li class="nav-item nav-category">Main</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">
                            <i class="link-icon" data-feather="box"></i>
                            <span class="link-title">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item nav-category">Admission</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.applications.index') }}" class="nav-link">
                            <i class="link-icon" data-feather="folder"></i>
                            <span class="link-title">University Applications</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.admission.index') }}" class="nav-link">
                            <i class="link-icon" data-feather="file-text"></i>
                            <span class="link-title">Admission Info Chat</span>
                        </a>
                    </li>

                    <li class="nav-item nav-category">Users</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.users') }}" class="nav-link">
                            <i class="link-icon" data-feather="users"></i>
                            <span class="link-title">Manage Students</span>
                        </a>
                    </li>

                    <li class="nav-item nav-category">Account</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.profile') }}" class="nav-link">
                            <i class="link-icon" data-feather="user"></i>
                            <span class="link-title">Profile</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.logout') }}" class="nav-link">
                            <i class="link-icon" data-feather="log-out"></i>
                            <span class="link-title">Logout</span>
                        </a>
                    </li>
                @elseif(Auth::user()->role === 'student')
                    <li class="nav-item nav-category">Student Portal</li>
                    <li class="nav-item">
                        <a href="{{ route('student.dashboard') }}" class="nav-link">
                            <i class="link-icon" data-feather="message-square"></i>
                            <span class="link-title">Admission Chat</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('student.profile') }}" class="nav-link">
                            <i class="link-icon" data-feather="user"></i>
                            <span class="link-title">My Profile</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" id="logoutFormSidebar">@csrf</form>
                        <a href="#" class="nav-link" onclick="document.getElementById('logoutFormSidebar').submit()">
                            <i class="link-icon" data-feather="log-out"></i>
                            <span class="link-title">Logout</span>
                        </a>
                    </li>
                @endif
            @endauth
        </ul>
    </div>
</nav>
