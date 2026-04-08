<!--**********************************
    Header start
***********************************-->
<div class="header">
    <div class="header-content">
        <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between">
                <div class="header-left">
                </div>

                <ul class="navbar-nav header-right">
                    <li class="nav-item dropdown header-profile">
                        <a class="nav-link" href="#" role="button" data-toggle="dropdown">
                            {{-- FOTO DI POJOK KANAN ATAS --}}
                            @if (Auth::user()->Foto)
                                <img src="{{ asset('storage/' . Auth::user()->Foto) }}" width="20" alt="" />
                            @else
                                <img src="{{ asset('images/profil-default.jpg') }}" width="20" alt="" />
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <div class="dropdown-item media border-bottom py-3">
                                {{-- FOTO DI DALAM DROPDOWN --}}
                                @if (Auth::user()->Foto)
                                    <img src="{{ asset('storage/' . Auth::user()->Foto) }}" alt="" class="rounded mr-3" width="50">
                                @else
                                    <img src="{{ asset('images/profil-default.jpg') }}" alt="" class="rounded mr-3" width="50">
                                @endif
                                
                                <div class="pr-3 mr-auto media-body">
                                    <h6 class="fs-16 font-w600 mb-0">{{ Auth::user()->Nama }}</h6>
                                    <span class="fs-12">Admin</span>
                                </div>
                            </div>
                            <form action="/logout" method="post">
                                @csrf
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
