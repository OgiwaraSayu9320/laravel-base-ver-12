<nav class="col-md-2 sidebar">

    <a href="{{ route('admin.dashboard') }}" class="brand-link">
        <span class="brand-text">Admin System</span>
    </a>

    <div class="position-sticky pt-3">
        <ul class="nav flex-column">

            {{-- Dashboard --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i> {{-- Icon Dashboard --}}
                    Dashboard
                </a>
            </li>

            {{-- Users --}}
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-people"></i>
                    Quản lý User
                </a>
            </li>

            {{-- Products --}}
            <li class="nav-item">
                <a class="nav-link has-treeview" href="#">
                    <i class="bi bi-box-seam"></i>
                    <span>Quản lý Sản phẩm</span>
                    <i class="bi bi-chevron-right ms-auto arrow-icon"></i>
                </a>

                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.product-lists.index') }}"
                            class="nav-link {{ request()->routeIs('admin.product-lists.index') ? 'active' : '' }}"">
                            <i class="bi bi-circle fs-8"></i> Danh Mục Cấp 1
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.product-cats.index') }}"
                            class="nav-link {{ request()->routeIs('admin.products-cats.index') ? 'active' : '' }}"">
                            <i class="bi bi-circle fs-8"></i>
                            Danh Mục Cấp 2
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.products.index') }}"
                            class="nav-link {{ request()->routeIs('admin.products.index') ? 'active' : '' }}"">
                            <i class="bi bi-circle fs-8"></i>
                            Danh sách sản phẩm
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-header ps-3 pt-3 text-secondary text-uppercase fs-7 fw-bold">
                Cài đặt
            </li>

            {{-- Logout --}}
            <li class="nav-item">
                <a class="nav-link text-danger" href="{{ route('admin.logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right"></i>
                    Đăng xuất
                </a>
            </li>
        </ul>

        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>
</nav>
