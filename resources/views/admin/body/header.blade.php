<nav class="navbar">
    <a href="#" class="sidebar-toggler">
        <i data-feather="menu"></i>
    </a>
    <div class="navbar-content">
        <form class="search-form">
            <div class="input-group">
                <div class="input-group-text">
                    <i data-feather="search"></i>
                </div>
                <input type="text" class="form-control" id="navbarForm" placeholder="Search here...">
            </div>
        </form>
        <ul class="navbar-nav">

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    @auth
                    <img class="wd-30 ht-30 rounded-circle" src="{{ !empty(Auth::user()->photo) ? url('upload/admin_images/' . Auth::user()->photo) : url('upload/no_image.jpg') }}" alt="profile">
                    @else
                    <img class="wd-30 ht-30 rounded-circle" src="https://ui-avatars.com/api/?name=Guest&background=111&color=fff" alt="guest">
                    @endauth
                </a>
                <div class="dropdown-menu p-0" aria-labelledby="profileDropdown">
                    @auth
                    <div class="d-flex flex-column align-items-center border-bottom px-5 py-3">
                        <div class="mb-3">
                            <img class="wd-80 ht-80 rounded-circle"
                                src="{{ !empty(Auth::user()->photo) ? url('upload/admin_images/' . Auth::user()->photo) : url('upload/no_image.jpg') }}"
                                alt="">
                        </div>
                        <div class="text-center">
                            <p class="tx-16 fw-bolder">{{ Auth::user()->name ?? Auth::user()->name }}</p>
                            <p class="tx-12 text-muted">{{ Auth::user()->email ?? Auth::user()->Email }}</p>
                        </div>
                    </div>
                    <ul class="list-unstyled p-1">
                        @php
                            $role = Auth::user()->role;
                            $profileRoute = ($role === 'admin') ? route('admin.profile') : '#';
                            $passRoute = ($role === 'admin') ? route('admin.change.password') : '#';
                        @endphp
                        <li class="dropdown-item py-2">
                            <a href="{{ $profileRoute }}" class="text-body ms-0">
                                <i class="me-2 icon-md" data-feather="user"></i>
                                <span>Profile</span>
                            </a>
                        </li>
                        @if($role !== 'student')
                        <li class="dropdown-item py-2">
                            <a href="{{ $passRoute }}" class="text-body ms-0">
                                <i class="me-2 icon-md" data-feather="edit"></i>
                                <span>Change Password</span>
                            </a>
                        </li>
                        <li class="dropdown-item py-2">
                            <a href="javascript:;" class="text-body ms-0">
                                <i class="me-2 icon-md" data-feather="repeat"></i>
                                <span>{{ $role }}</span>
                            </a>
                        </li>
                        @endif
                        <li class="dropdown-item py-2">
                            <form method="POST" action="{{ route('logout') }}" id="logoutFormHeader">@csrf</form>
                            <a href="#" class="text-body ms-0" onclick="document.getElementById('logoutFormHeader').submit()">
                                <i class="me-2 icon-md" data-feather="log-out"></i>
                                <span>Log Out</span>
                            </a>
                        </li>
                    </ul>
                    @else
                    <div class="d-flex flex-column align-items-center border-bottom px-5 py-3">
                        <div class="text-center">
                            <p class="tx-16 fw-bolder">Welcome, Guest!</p>
                            <p class="tx-12 text-muted">Join us today</p>
                        </div>
                    </div>
                    <ul class="list-unstyled p-1">
                        <li class="dropdown-item py-2">
                            <a href="{{ route('login') }}" class="text-body ms-0">
                                <i class="me-2 icon-md" data-feather="log-in"></i>
                                <span>Login</span>
                            </a>
                        </li>
                        <li class="dropdown-item py-2">
                            <a href="{{ route('register') }}" class="text-body ms-0">
                                <i class="me-2 icon-md" data-feather="user-plus"></i>
                                <span>Sign Up</span>
                            </a>
                        </li>
                    </ul>
                    @endauth
                </div>
            </li>
        </ul>
    </div>
</nav>

