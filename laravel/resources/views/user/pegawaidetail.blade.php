{{-- Extends layout --}}
@extends('user.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="page-titles">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Pegawai</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">{{ $employ->NIP }}</a></li>
            </ol>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="profile card card-body px-3 pt-3 pb-0">
                    <div class="profile-head">
                        <div class="photo-content">
                            <div class="cover-photo"></div>
                        </div>
                        <div class="profile-info">
                            <div class="profile-photo">
                                @if ($employ->Foto)
                                    <img src="{{ asset('storage/' . $employ->Foto) }}" class="img-fluid rounded-circle"
                                        alt="">
                                @else
                                    <img src="{{ asset('images/profil-default.jpg') }}" class="img-fluid rounded-circle"
                                        alt="">
                                @endif
                            </div>
                            <div class="profile-details">
                                <div class="profile-name px-3 pt-2">
                                    <h4 class="text-primary mb-0">{{ $employ->Nama }}</h4>
                                    <p>{{ $employ->position->NamaJabatan }}</p>
                                </div>
                                @if ($employ->NIP == Auth::user()->NIP)
                                    <div class="dropdown ml-auto">
                                        <a href="#" class="btn btn-primary light sharp" data-toggle="dropdown"
                                            aria-expanded="true"><svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px"
                                                viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"></rect>
                                                    <circle fill="#000000" cx="5" cy="12" r="2"></circle>
                                                    <circle fill="#000000" cx="12" cy="12" r="2"></circle>
                                                    <circle fill="#000000" cx="19" cy="12" r="2"></circle>
                                                </g>
                                            </svg></a>
                                        <ul class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="/pegawai/{{ $employ->NIP }}/edit">Edit</a>
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-4 col-lg-12 col-sm-12">
                <div class="card overflow-hidden">
                    {{-- <div class="text-center p-3 overlay-box" style="background-image: url({{ asset('images/01.jpg') }});">
                        <div class="profile-photo">
                            <img src="{{ asset('storage/' . $employ->Foto) }}" width="100"
                                style="height: 120px; width: 120px; object-fit: cover;" class="img-fluid rounded-circle"
                                alt="">
                        </div>
                        <h4 class="mt-3 mb-1 text-white">{{ $employ->Nama }}</h4>
                        <p class="text-white mb-0">{{ $employ->position->NamaJabatan }}</p>
                    </div> --}}
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between"><span class="mb-0">NIP</span>
                            <strong class="text-muted text-right">{{ $employ->NIP }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between"><span
                                class="mb-0">Kantor</span> <strong
                                class="text-muted text-right">{{ $employ->office->NamaKantor }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between"><span
                                class="mb-0">Fungsi</span>
                            <strong class="text-muted text-right">{{ $employ->function_->Fungsi }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between"><span
                                class="mb-0">Pangkat</span> <strong
                                class="text-muted text-right">{{ $employ->Pangkat }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between"><span
                                class="mb-0">Golongan</span> <strong
                                class="text-muted text-right">{{ $employ->Golongan }}</strong></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="mb-0">Email</span>
                            <strong class="text-muted text-right">{{ $employ->email }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between"><span class="mb-0">Nomor
                                HP</span> <strong class="text-muted text-right">{{ $employ->NomorHP }}</strong></li>
                    </ul>
                </div>
            </div>
            <div class="col-xl-8 col-lg-12 col-sm-12">
                <div class="card">
                    <div class="card-header d-sm-flex d-block border-0 pb-4">
                        <div class="mr-auto pr-3">
                            <h4 class="text-black fs-20">Inventory</h4>
                            {{-- <p class="fs-13 mb-0">Lorem ipsum dolor sit amet, consectetur</p> --}}
                        </div>
                    </div>
                    <div class="card-body loadmore-content dz-scroll pb-0 pt-0 height320" id="TrendingIngridientsContent">
                        <div class="row">
                            @if (count($invent) != 0)
                                @foreach ($invent as $in)
                                    <div class="col-xl-6 col-lg-12 col-sm-12">
                                        <div class="media border-bottom py-3">
                                            <a href="{!! url('/inventory-detail') !!}/{{ $in['KodeBarang'] }}"><img
                                                    src="{{ asset('storage/' . $in->Foto) }}" alt=""
                                                    class="rounded mr-3" width="50"></a>
                                            <div class="pr-3 mr-auto media-body">
                                                <h6 class="fs-16 font-w600 mb-0"><a
                                                        href="{!! url('/inventory-detail') !!}/{{ $in['KodeBarang'] }}"
                                                        class="text-black">{{ $in->NamaBarang }}</a></h6>
                                                <span class="fs-12">
                                                    @if ($in['Kualitas'] == 'Sangat baik')
                                                        <span class="badge light badge-primary">Sangat baik</span>
                                                    @elseif ($in['Kualitas'] == 'Baik')
                                                        <span class="badge light badge-warning">Baik</span>
                                                    @elseif ($in['Kualitas'] == 'Kurang baik')
                                                        <span class="badge light badge-danger">Kurang baik</span>
                                                    @else
                                                        <span class="badge light badge-dark">Tidak Berfungsi</span>
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12">
                                    <p class="text-center">Belum mempunyai inventory</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
