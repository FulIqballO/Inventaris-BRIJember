<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="#" class="brand-link d-flex justify-content-center" style="background-color: white;">
    <img src="{{ asset('template/briven/dist/img/Logo_BRI_2.png') }}"
        alt="BRI Logo"
        class="brand-image elevation-0 logo-full"
        style="opacity: 1; width: 100px; height: 50px;">
  </a>


  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex flex-column align-items-start px-3">
      <div class="info text-white">
        <div>Welcome to <strong>Briven</strong>,</div>
        <a href="#" class="d-block"></a>
      </div>
    </div>

    <!-- Sidebar Search -->
    <div class="form-inline">
      <div class="input-group" data-widget="sidebar-search">
        <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-sidebar"><i class="fas fa-search fa-fw"></i></button>
        </div>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

        <!-- Dashboard -->
        <li class="nav-item">
          <a href="#" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
          </a>
        </li>

        <!-- User Management -->
        <li class="nav-item {{ request()->is('users*') || request()->is('roles*') || request()->is('signers*') || request()->is('checkers*') ? 'menu-open' : '' }}">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-users-cog"></i>
            <p>User Management <i class="right fas fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="#" class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
                <i class="fas fa-user nav-icon"></i><p>Users</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link {{ request()->is('roles*') ? 'active' : '' }}">
                <i class="fas fa-user-tag nav-icon"></i><p>Roles</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link {{ request()->is('signers*') ? 'active' : '' }}">
                <i class="fas fa-pen-nib nav-icon"></i><p>Signers</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link {{ request()->is('checkers*') ? 'active' : '' }}">
                <i class="fas fa-user-check nav-icon"></i><p>Checkers</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- Master Data -->
        <li class="nav-item {{ request()->is('products*') || request()->is('categories*') || request()->is('units*') || request()->is('branches*') ? 'menu-open' : '' }}">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-database"></i>
            <p>Master Data <i class="right fas fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="#" class="nav-link {{ request()->is('products*') ? 'active' : '' }}">
                <i class="fas fa-box nav-icon"></i><p>Products</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link {{ request()->is('categories*') ? 'active' : '' }}">
                <i class="fas fa-tags nav-icon"></i><p>Categories</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link {{ request()->is('units*') ? 'active' : '' }}">
                <i class="fas fa-layer-group nav-icon"></i><p>Units</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link {{ request()->is('branches*') ? 'active' : '' }}">
                <i class="fas fa-map-marker-alt nav-icon"></i><p>Branches</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- Transactions -->
        <li class="nav-item {{ request()->is('loans*') || request()->is('returns*') ? 'menu-open' : '' }}">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-exchange-alt"></i>
            <p>Transactions <i class="right fas fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="#" class="nav-link {{ request()->is('loans*') ? 'active' : '' }}">
                <i class="fas fa-sign-out-alt nav-icon"></i><p>Peminjaman</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link {{ request()->is('returns*') ? 'active' : '' }}">
                <i class="fas fa-undo nav-icon"></i><p>Pengembalian</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- Reports -->
        <li class="nav-item {{ request()->is('reports*') ? 'menu-open' : '' }}">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-chart-line"></i>
            <p>Reports <i class="right fas fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="#" class="nav-link {{ request()->is('reports/stock') ? 'active' : '' }}">
                <i class="fas fa-boxes nav-icon"></i><p>Stok</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link {{ request()->is('reports/loans') ? 'active' : '' }}">
                <i class="fas fa-file-alt nav-icon"></i><p>Peminjaman</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link {{ request()->is('reports/signers') ? 'active' : '' }}">
                <i class="fas fa-user-edit nav-icon"></i><p>Signer / Checker</p>
              </a>
            </li>
          </ul>
        </li>

<!-- Logout -->
<li class="nav-item">
  <a href="{{ route('logout') }}"
     class="nav-link"
     onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    <i class="nav-icon fas fa-sign-out-alt"></i>
    <p>Logout</p>
  </a>

  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
  </form>
</li>

<style>
  body.sidebar-collapse .logo-full {
    display: none !important;
  }
</style>

      </ul>
    </nav>
  </div>
</aside>
