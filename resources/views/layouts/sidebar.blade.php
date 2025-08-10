<!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      @php
        $permissionUser        = App\Models\PermissionRole::getPermission('User', Auth::user()->role_id);
        $permissionRole        = App\Models\PermissionRole::getPermission('Role', Auth::user()->role_id);
        $permissionCategory    = App\Models\PermissionRole::getPermission('Category', Auth::user()->role_id);
        $permissionSubCategory = App\Models\PermissionRole::getPermission('Sub Category', Auth::user()->role_id);
        $permissionProduct     = App\Models\PermissionRole::getPermission('Product', Auth::user()->role_id);
        $permissionSetting     = App\Models\PermissionRole::getPermission('Setting', Auth::user()->role_id);
      @endphp 

      <li class="nav-item">
        <a class="nav-link @if(Request::segment(2) != 'dashboard') collapsed @endif" href="{{ url('panel/dashboard') }}">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

     
     <!--  <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#icons-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-gem"></i><span>Icons</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="icons-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="icons-bootstrap.html">
              <i class="bi bi-circle"></i><span>Bootstrap Icons</span>
            </a>
          </li>
          <li>
            <a href="icons-remix.html">
              <i class="bi bi-circle"></i><span>Remix Icons</span>
            </a>
          </li>
          <li>
            <a href="icons-boxicons.html">
              <i class="bi bi-circle"></i><span>Boxicons</span>
            </a>
          </li>
        </ul>
      </li>
 -->
      <!-- End Icons Nav -->


      <!-- <li class="nav-heading">Pages</li> -->
       @if(!empty($permissionUser))
      <li class="nav-item">
        <a class="nav-link @if(Request::segment(2) != 'user') collapsed @endif" href="{{ url('panel/user') }}">
          <i class="bi bi-person"></i>
          <span>User</span>
        </a>
      </li><!-- End User Page Nav -->
       @endif
       @if(!empty($permissionRole))
      <li class="nav-item">
        <a class="nav-link @if(Request::segment(2) != 'list') collapsed @endif" href="{{ url('role/list') }}">
          <i class="bi bi-person"></i>
          <span>Role</span>
        </a>
      </li><!-- End Role Page Nav -->
        @endif



       @if(!empty($permissionCategory))
      <li class="nav-item">
        <a class="nav-link @if(Request::segment(2) != 'category') collapsed @endif" href="{{ url('panel/category') }}">
          <i class="bi bi-person"></i>
          <span>Category</span>
        </a>
      </li>
       @endif
       @if(!empty($permissionSubCategory))
      <li class="nav-item">
        <a class="nav-link @if(Request::segment(2) != 'subcategory') collapsed @endif" href="{{ url('panel/subcategory') }}">
          <i class="bi bi-person"></i>
          <span> Sub Category</span>
        </a>
      </li>
       @endif
       @if(!empty($permissionProduct))
      <li class="nav-item">
        <a class="nav-link @if(Request::segment(2) != 'product') collapsed @endif" href="{{ url('panel/product') }}">
          <i class="bi bi-person"></i>
          <span>Product</span>
        </a>
      </li>
       @endif
       @if(!empty($permissionSetting))
      <li class="nav-item">
        <a class="nav-link @if(Request::segment(2) != 'setting') collapsed @endif" href="{{ url('panel/setting') }}">
          <i class="bi bi-person"></i>
          <span>Setting</span>
        </a>
      </li>
      @endif

      
 
    </ul>

  </aside><!-- End Sidebar-->