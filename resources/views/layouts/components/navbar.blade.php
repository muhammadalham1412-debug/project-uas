

<style>
    /* NAVBAR MODERN BLUE */
    #layout-navbar {
        background: linear-gradient(120deg, #e1f7ff, #8ed8ff);
        border-radius: 15px;
        padding: 12px 25px;
        margin-top: 20px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.10);
        transition: .3s ease;
    }
    #layout-navbar:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.18);
    }

    /* Searchbox */
    #layout-navbar input {
        background: rgba(255,255,255,0.7);
        border-radius: 10px;
        padding: 8px 12px;
        margin-left: 10px;
        transition: .3s ease;
    }
    #layout-navbar input:focus{
        background: #fff;
        box-shadow: 0px 0px 12px rgba(0,153,255,.5);
    }

    /* Icon Search */
    .bx-search {
        color: #004b6a;
        transition: .3s ease;
    }
    .bx-search:hover {
        color: #0080b4;
        text-shadow: 0 0 6px rgba(0,174,255,.6);
    }

    /* NAV RIGHT */
    .navbar-nav-right li a {
        font-weight: 600;
        color: #004b6a;
    }

    /* Avatar User */
    .avatar-online img {
        border: 3px solid #ffffff;
        box-shadow: 0 0 10px rgba(0,153,255,.5);
        transition: .3s;
    }
    .avatar-online img:hover {
        transform: scale(1.07);
        box-shadow: 0px 0px 15px rgba(0,174,255,.9);
    }

    /* DROPDOWN MENU */
    .dropdown-menu {
        border-radius: 14px;
        padding: 10px;
        background: #f0fbff;
        box-shadow: 0 8px 25px rgba(0,0,0,.15);
    }
    .dropdown-menu li a:hover {
        background: #c6f1ff;
        border-radius: 10px;
        color:#00394f !important;
    }
</style>

<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center" id="layout-navbar">
    
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
      <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
        <i class="bx bx-menu bx-sm"></i>
      </a>
    </div>

    <!-- SEARCH BAR -->
    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
      <div class="navbar-nav align-items-center">
        <div class="nav-item d-flex align-items-center">
          <i class="bx bx-search fs-4 lh-0"></i>
          <input type="text" class="form-control border-0 shadow-none" placeholder="Search..." />
        </div>
      </div>


      <ul class="navbar-nav flex-row align-items-center ms-auto">

        <!-- USER DROPDOWN -->
        <li class="nav-item dropdown-user dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            <div class="avatar avatar-online">
              <img src="../assets/img/avatars/1.png" class="w-px-40 rounded-circle"/>
            </div>
          </a>

          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item">
                <div class="d-flex">
                  <div class="flex-shrink-0 me-3">
                    <div class="avatar avatar-online">
                      <img src="../assets/img/avatars/1.png" class="w-px-40 rounded-circle"/>
                    </div>
                  </div>
                  <div class="flex-grow-1">
                    <span class="fw-bold d-block">John Doe</span>
                    <small class="text-muted">Admin</small>
                  </div>
                </div>
              </a>
            </li>

            <li><div class="dropdown-divider"></div></li>

            <li><a class="dropdown-item"><i class='bx bx-user me-2'></i> My Profile</a></li>
            <li><a class="dropdown-item"><i class='bx bx-cog me-2'></i> Settings</a></li>
            <li><a class="dropdown-item"><i class='bx bx-credit-card me-2'></i> Billing</a></li>

            <li><div class="dropdown-divider"></div></li>

            <li><a class="dropdown-item text-danger"><i class="bx bx-power-off me-2"></i> Log Out</a></li>
          </ul>
        </li>
      </ul>

    </div>
</nav>