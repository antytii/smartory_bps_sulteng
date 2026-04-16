<!--**********************************
            Sidebar start
***********************************-->

<!--**********************************
            Sidebar start
***********************************-->

<div class="deznav">
    <div class="deznav-scroll">
        <ul class="metismenu" id="menu">
            <li><a class="ai-icon" href="{!! url('/home') !!}" aria-expanded="false">
                    <i class="flaticon-381-networking"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="@yield('inventory')"><a class="ai-icon" href="{!! url('/inventory') !!}" aria-expanded="false">
                    <i class="flaticon-381-box"></i>
                    <span class="nav-text">Inventory</span>
                </a>
            </li>
            <li><a class="ai-icon" href="{!! url('/pengadaan') !!}" aria-expanded="false">
                    <i class="flaticon-381-app"></i>
                    <span class="nav-text">Pengadaan</span>
                </a>
            </li>
            <li><a class="ai-icon" href="{!! url('/kebutuhan') !!}" aria-expanded="false">
                    <i class="flaticon-381-privacy"></i>
                    <span class="nav-text">Permintaan</span>
                </a>
            </li>
            <li><a class="ai-icon" href="{!! url('/keluhan') !!}" aria-expanded="false">
                    <i class="flaticon-381-promotion"></i>
                    <span class="nav-text">Keluhan</span>
                </a>
            </li>
            <li><a class="ai-icon" href="{!! url('/pemeliharaan') !!}" aria-expanded="false">
                    <i class="flaticon-381-broken-heart"></i>
                    <span class="nav-text">Pemeliharaan</span>
                </a>
            </li>
            <li><a class="ai-icon" href="{!! url('/history') !!}" aria-expanded="false">
                    <i class="flaticon-381-panel"></i>
                    <span class="nav-text">History</span>
                </a>
            </li>
            <li><a class="ai-icon" href="{!! url('/kategori') !!}" aria-expanded="false">
                    <i class="flaticon-381-price-tag"></i>
                    <span class="nav-text">Kategori</span>
                </a>
            </li>
            <li><a class="ai-icon" href="{!! url('/pegawai') !!}" aria-expanded="false">
                    <i class="flaticon-381-id-card-5"></i>
                    <span class="nav-text">Pegawai</span>
                </a>
            </li>
            
            {{-- TAMBAHAN MENU BARU: MANAGEMENT ADMIN --}}
            <li><a class="ai-icon" href="{!! url('/management-admin') !!}" aria-expanded="false">
                    <i class="flaticon-381-user-9"></i>
                    <span class="nav-text">Management</span>
                </a>
            </li>

        </ul>
    </div>
</div>

