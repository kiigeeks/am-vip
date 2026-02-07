<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="{{ route('dashboard') }}" class="brand-link">
            <!--begin::Brand Text-->
            <span class="brand-text fw-light ms-0"><img src="{{ asset('adminlte/dist/assets/img/Logo-VIP.png') }}" alt="" class="img-fluid object-fit-contain w-25 px-2 py-1 me-2">Asset Management</span>
            <!--end::Brand Text-->
        </a>
        <!--end::Brand Link-->
    </div>
    <!--end::Sidebar Brand-->
    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                        class="nav-link  {{ Request::is('/') || Request::is('dashboard') ? 'active bg-white text-dark bg-white text-dark' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>
                            Dashboard 
                        </p>
                    </a>
                </li>
                @if (Auth::user()->role != 'employee')
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}"
                            class="nav-link {{ Request::is('users') || Request::is('users/*') ? 'active bg-white text-dark' : '' }}">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Users</p>
                        </a>
                    </li>
                @endif
                <li
                    class="nav-item {{ Request::is('products*') || Request::is('product_categories*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-box-seam"></i>
                        <p>
                            Products
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('products.index') }}"
                                class="nav-link {{ Request::is('products') || Request::is('products/*') ? 'active bg-white text-dark' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>All Products</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('product_categories.index') }}"
                                class="nav-link {{ Request::is('product_categories*') ? 'active bg-white text-dark' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Categories</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item {{ Request::is('transaction*') ? 'menu-open' : '' }}">
                    <a href="#" class="d-flex align-items-center nav-link">
                        <i class="nav-icon bi bi-file-earmark-text position-relative">
                            @if (Auth::user()->role != 'employee')
                                <span
                                    class="nav-badge nav-badge-transactions badge position-absolute p-1"
                                    style="font-size: 0.65rem; font-style: normal; bottom: 0.4rem; left: 0.6rem;">
                                </span>
                            @endif
                        </i>
                        <p>Transactions</p>
                        <i class="nav-arrow bi bi-chevron-right"></i>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('transactions.index') }}"
                                class="nav-link {{ Request::is('transactions') || Request::is('transaction_confirmation*') ? 'active bg-white text-dark' : '' }}">
                                <i class="nav-icon bi bi-circle "></i>
                                <p>Manage Products</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('transaction.history') }}"
                                class="nav-link {{ Request::is('transaction_history') || Request::is('transactions/*') ? 'active bg-white text-dark' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Transactions History</p>
                            </a>
                        </li>
                        @if (Auth::user()->role != 'employee' && Auth::user()->role != 'admin')
                            <li class="nav-item">
                                <a href="{{ route('transaction_approval.index') }}"
                                    class="nav-link d-flex align-items-center {{ Request::is('transaction_approval*') ? 'active bg-white text-dark' : '' }}">
                                    <i class="nav-icon bi bi-circle position-relative">
                                        <span
                                            class="nav-badge nav-badge-pending badge position-absolute p-1"
                                            style="font-size: 0.65rem; font-style: normal; bottom: 0.4rem; left: 0.6rem;">
                                        </span>
                                    </i>
                                    <p>Transactions Approval</p>
                                </a>
                            </li>
                        @endif
                        @if(Auth::user()->role != 'employee' && Auth::user()->role != 'admin')
                            <li class="nav-item">
                                <a href="{{ route('transaction_in_progress.index') }}"
                                    class="nav-link {{ Request::is('transaction_in_progress*') ? 'active bg-white text-dark' : '' }}">
                                    <i class="nav-icon bi bi-circle position-relative">
                                        <span
                                            class="nav-badge nav-badge-expiring badge position-absolute p-1"
                                            style="font-size: 0.65rem; font-style: normal; bottom: 0.4rem; left: 0.6rem;">
                                        </span>
                                    </i>
                                    <p>Transactions In-Progress</p>
                                </a>
                            </li>
                        @endif
                        @if(Auth::user()->role != 'employee')
                            <li class="nav-item">
                                <a href="{{ route('transaction_in_use.index') }}"
                                    class="nav-link {{ Request::is('transaction_in_use*') ? 'active bg-white text-dark' : '' }}">
                                    <i class="nav-icon bi bi-circle position-relative">
                                        <span
                                            class="nav-badge nav-badge badge position-absolute p-1"
                                            style="font-size: 0.65rem; font-style: normal; bottom: 0.4rem; left: 0.6rem;">
                                        </span>
                                    </i>
                                    <p>Products In-Use</p>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
                @if (Auth::user()->role != 'employee')
                    <li class="nav-item">
                        <a href="{{ route('offices.index') }}"
                            class="nav-link {{ Request::is('offices*') ? 'active bg-white text-dark' : '' }}">
                            <i class="nav-icon bi bi-building"></i>
                            <p>Offices</p>
                        </a>
                    </li>
                @endif
                @if (Auth::user()->role != 'employee')
                    <li class="nav-item">
                        <a href="{{ route('reports.index') }}"
                            class="nav-link {{ Request::is('reports*') ? 'active bg-white text-dark' : '' }}">
                            <i class="nav-icon bi bi-clipboard-data"></i>
                            <p>Reports</p>
                        </a>
                    </li>
                @endif
                <li class="nav-item">
                    <a href="{{ route('logout') }}" class="nav-link">
                        <i class="nav-icon bi bi-box-arrow-in-right"></i>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
            <!--end::Sidebar Menu-->
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
</aside>