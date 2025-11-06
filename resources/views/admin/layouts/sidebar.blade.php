  @php
      $roleType = null;
      $permissions = [];

      if (session('user_type') === 'admin') {
          $roleType = session('user_name'); 
      } elseif (session('user_type') === 'client' || session('user_type') === 'admin-as-client') {
          $roleTypeId = session('user_id');
          $role = DB::table('clients')->where('id', $roleTypeId)->first();

          if ($role && $role->permissions) {
              $permissions = json_decode($role->permissions, true); 
          }
      }      
  @endphp
 
 <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link">
      <img src="{{ config('app.url') }}/assets/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Your QR</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          @if(session('user_type') === 'client' && !empty($role) && !empty($role->logo))
              <img src="{{ config('app.url') . '/uploads/logo/' . $role->logo }}" class="img-circle elevation-2" alt="User Image">
          @else
              <img src="{{ config('app.url') }}/assets/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
          @endif    
        </div>
        <div class="info">
          <a href="#" class="d-block">{{ session('user_name') ?? 'Admin' }}</a>
        </div>
      </div>     

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          
          <!-- Dashboard -->
          @if(empty($permissions) || in_array('dashboard', $permissions))
          <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          @endif

          <!-- Create Category -->
          @if(empty($permissions) || in_array('category', $permissions))
          <li class="nav-item">
            <a href="{{ route('category') }}" class="nav-link {{ request()->routeIs('category') ? 'active' : '' }}">
              <i class="nav-icon fas fa-folder-plus"></i>
              <p>Categories</p>
            </a>
          </li>
          @endif

          <!-- Client Registration -->
          @if(!empty(session('user_type')) && session('user_type') === 'admin')
          <li class="nav-item">
            <a href="{{ route('clients') }}" class="nav-link {{ request()->routeIs('clients') ? 'active' : '' }}">
              <i class="nav-icon fas fa-user-plus"></i>
              <p>Client Registration</p>
            </a>
          </li>
          @endif

          <!-- Manu Creation -->
          @if(empty($permissions) || in_array('menu', $permissions))
          <li class="nav-item">
            <a href="{{ route('menus') }}" class="nav-link {{ request()->routeIs('menus') ? 'active' : '' }}">
              <i class="nav-icon fas fa-list"></i>
              <p>Menu Creation</p>
            </a>
          </li>
          @endif
        
          <!-- Manu Creation -->
          @if(empty($permissions) || in_array('order-history', $permissions))
          <li class="nav-item">
            <a href="{{ route('orderHistory') }}" class="nav-link {{ request()->routeIs('orderHistory') ? 'active' : '' }}">
              <i class="nav-icon fas fa-file-invoice"></i>
              <p>Order History</p>
            </a>
          </li>          
          @endif
          
          <!-- Settings -->
          @if(empty($permissions) || in_array('setting', $permissions))
          <li class="nav-item">
            <a href="{{ route('changePassword') }}" class="nav-link {{ request()->routeIs('changePassword') ? 'active' : '' }}">
              <i class="nav-icon fas fa-cog"></i> 
              <p>Settings</p>
            </a>
          </li>
          @endif

          <li class="nav-item">
              <a href="{{ route('logout') }}" class="nav-link">
                  <i class="nav-icon fas fa-sign-out-alt"></i>
                  <p>Logout</p>
              </a>
          </li>

          <!-- <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon far fa-envelope"></i>
              <p>
                Mailbox
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="pages/mailbox/mailbox.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Inbox</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/mailbox/compose.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Compose</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="pages/mailbox/read-mail.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Read</p>
                </a>
              </li>
            </ul>
          </li> -->

         </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>