<!--**********************************
    Header start
***********************************-->
<div class="header">
    <div class="header-content">
        <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between">
                <div class="header-left">
                    {{-- <div class="dashboard_bar">
                        Smart Inventory
                    </div> --}}
                </div>

                <ul class="navbar-nav header-right">
                    <li class="nav-item dropdown header-profile">
                        <a class="nav-link" href="#" role="button" data-toggle="dropdown">
                            <img src="{{ asset('images/profil-default.jpg') }}" width="20" alt="" />
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <div class="dropdown-item media border-bottom py-3">
                                <img src="{{ asset('images/profil-default.jpg') }}" alt="" class="rounded mr-3"
                                    width="50">
                                <div class="pr-3 mr-auto media-body">
                                    <h6 class="fs-16 font-w600 mb-0">tes</h6>
                                    <span class="fs-12">Admin</span>
                                </div>
                            </div>
                            <form action="/logout" method="post">
                                @csrf
                                {{-- <button class="dropdown-item" onclick="return confirm('are you sure?')">Hapus</button> --}}
                                <button class="dropdown-item ai-icon">
                                    <svg id="icon-logout" xmlns="http://www.w3.org/2000/svg" class="text-danger"
                                        width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="21" y1="12" x2="9" y2="12"></line>
                                    </svg>
                                    <span class="ml-2">Logout </span>
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</div>
