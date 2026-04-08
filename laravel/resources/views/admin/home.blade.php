{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <!-- row -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-8 col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div
                                class="col-xl-8 col-lg-6 col-md-6 col-xxl-7 col-sm-12 mt-3 mt-lg-0 pb-0 order-xl-1 order-sm-2">
                                <div class="row justify-content-lg-start justify-content-sm-center">
                                    <h4 class="f-w-500">Selamat Datang {{ Auth::user()->Nama }}
                                    </h4>
                                </div>
                                <div class="row text-lg-left text-sm-center">
                                    <span class="fs-14">Organisir segala inventory BPS Provinsi Sulawesi Tengah
                                        dalam Smart Inventory</span>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-xxl-5 order-xl-2 order-sm-1">
                                <div class="row justify-content-lg-start justify-content-sm-center">
                                    <img class="img-fluid" style="width: 300px" src="{{ asset('images/home.png') }}"
                                        alt="">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-xxl-4 col-md-6">
                <div class="card">
                    {{-- <div class="card-header border-0 pb-0">
                        <h4 class="text-black fs-20 mb-0">Total</h4>
                    </div> --}}
                    <div class="card-body">
                        <div class="media align-items-center border border-warning rounded p-3 mb-md-4 mb-3">
                            <div class="d-inline-block mr-3 position-relative donut-chart-sale2">
                                <span class="donut2"
                                    data-peity='{ "fill": ["rgb(255, 148, 50)", "rgba(255, 255, 255, 1)"],   "innerRadius": 27, "radius": 10}'>8/8</span>
                                <small class="text-primary">
                                    <i class="icon-d flaticon-381-box" style="color: rgb(255, 148, 50)"></i>
                                </small>
                            </div>
                            <div>
                                <h4 class="fs-18 text-black mb-0">Inventory</h4>
                                <span class="fs-14 text-warning">{{ $countInventory }}</span>
                            </div>
                        </div>
                        <div class="media align-items-center border border-info rounded p-3">
                            <div class="d-inline-block mr-3 position-relative donut-chart-sale2">
                                <span class="donut2"
                                    data-peity='{ "fill": ["rgb(30, 167, 197)", "rgba(255, 255, 255, 1)"],   "innerRadius": 27, "radius": 10}'>1/1</span>
                                <small class="text-primary">
                                    <i class="icon-d flaticon-381-user" style="color: rgb(30, 167, 197)"></i>
                                </small>
                            </div>
                            <div>
                                <h4 class="fs-18 text-black mb-0">Pegawai</h4>
                                <span class="fs-14 text-info">{{ $countPegawai }}</span>
                            </div>
                        </div>
                        {{-- <div class="media align-items-center border border-secondary rounded p-3">
                            <div class="d-inline-block mr-3 position-relative donut-chart-sale2">
                                <span class="donut2"
                                    data-peity='{ "fill": ["rgb(192, 70, 211)", "rgba(255, 255, 255, 1)"],   "innerRadius": 27, "radius": 10}'>1/1</span>
                                <small class="text-primary">
                                    <i class="icon-d flaticon-381-album-3" style="color: rgb(192, 70, 211)"></i>
                                </small>
                            </div>
                            <div>
                                <h4 class="fs-18 text-black mb-0">Ruangan</h4>
                                <span class="fs-14 text-secondary">{{ $countRuangan }}</span>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 col-sm-6">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="d-inline-block mb-4 ml--12 position-relative donut-chart-sale">
                            <span class="donut1"
                                data-peity='{ "fill": ["rgb(204, 231, 255)", "rgba(255, 255, 255, 1)"],   "innerRadius": 45, "radius": 10}'>8/8</span>
                            <small class="text-primary has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                                <i class="icon-d flaticon-381-promotion"></i>
                            </small>
                            <span class="circle bg-primary"></span>
                        </div>
                        <h2 class="fs-24 text-black font-w600 mb-0">{{ $countKeluhan }}</h2>
                        <span class="fs-14">Keluhan</span>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-sm-6">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="d-inline-block mb-4 ml--12 position-relative donut-chart-sale">
                            <span class="donut1"
                                data-peity='{ "fill": ["rgb(176, 255, 134)", "rgba(255, 255, 255, 1)"],   "innerRadius": 45, "radius": 10}'>8/8</span>
                            <small class="text-primary has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                                <i class="icon-d flaticon-381-privacy"></i>
                            </small>
                            <span class="circle bg-danger"></span>
                        </div>
                        <h2 class="fs-24 text-black font-w600 mb-0">{{ $countPermintaan }}</h2>
                        <span class="fs-14">Permintaan</span>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="d-inline-block mb-4 ml--12 position-relative donut-chart-sale">
                            <span class="donut1"
                                data-peity='{ "fill": ["rgb(255, 213, 174)", "rgba(255, 255, 255, 1)"],   "innerRadius": 45, "radius": 10}'>8/8</span>
                            <small class="text-primary has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                                <i class="icon-d flaticon-381-broken-heart"></i>
                            </small>
                            <span class="circle bg-warning"></span>
                        </div>
                        <h2 class="fs-24 text-black font-w600 mb-0">{{ $countPemeliharaan1 + $countPemeliharaan2 }}</h2>
                        <span class="fs-14">Pemeliharaan</span>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="d-inline-block mb-4 ml--12 position-relative donut-chart-sale">
                            <span class="donut1"
                                data-peity='{ "fill": ["rgb(238, 252, 255)", "rgba(255, 255, 255, 1)"],   "innerRadius": 45, "radius": 10}'>8/8</span>
                            <small class="text-primary has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                                <i class="icon-d flaticon-381-edit"></i>
                            </small>
                            <span class="circle bg-info"></span>
                        </div>
                        <h2 class="fs-24 text-black font-w600 mb-0">
                            @php
                                $n = 0;
                            @endphp
                            @foreach ($Procurement as $proc)
                                @php
                                    $n += $proc->Jumlah - $proc->JumlahIn;
                                @endphp
                            @endforeach
                            {{ $n }}
                        </h2>
                        <span class="fs-14">Barang Belum Quality Check</span>
                    </div>
                </div>
            </div>
            @if (Auth::user()->role == 'admin1')
                <div class="col-xl-7 col-lg-12">
                    <div class="card">
                        <div class="card-header border-0 pb-0">
                            <h4 class="card-title">Tasks</h4>
                        </div>
                        <div class="card-body">
                            <div id="DZ_W_Todo1" class="widget-media dz-scroll height370">
                                <ul class="timeline">
                                    @php
                                        setlocale(LC_ALL, 'IND');
                                    @endphp
                                    @foreach ($complaint as $comp)
                                        <li>
                                            <div class="timeline-panel">
                                                @if ($comp->Status == 1)
                                                    <div class="media mr-2 media-primary">
                                                        <i class="fa fa-home"></i>
                                                    </div>
                                                    <div class="media-body">
                                                        <a href="/keluhan/">
                                                            <h5 class="mb-1">{{ $comp->employee->Nama }}
                                                                mengirimkan
                                                                keluhan inventory
                                                                {{ $comp->inventory->NamaBarang }}</h5>
                                                            <small
                                                                class="d-block">{{ strftime('%e %B %Y', $comp->CreatedAt->getTimestamp()) }}</small>
                                                        </a>
                                                    </div>
                                                @elseif ($comp->Status == 2)
                                                    @foreach ($Pemeliharaan as $pe)
                                                        @if ($pe->KodeBarang == $comp->KodeBarang)
                                                            @if (strtotime($pe->TanggalSelesai) > time() || $pe->TanggalSelesai == null)
                                                                <div class="media mr-2 media-warning">
                                                                    <i class="fa fa-home"></i>
                                                                </div>
                                                                <div class="media-body">
                                                                    <a href="/pemeliharaan/{{ $pe->ID }}">
                                                                        <h5 class="mb-1">
                                                                            [{{ $comp->employee->Nama }}] Inventory
                                                                            {{ $comp->inventory->NamaBarang }} sedang
                                                                            dalam
                                                                            pemeliharaan!</h5>
                                                                        <small
                                                                            class="d-block">{{ strftime('%e %B %Y', $comp->CreatedAt->getTimestamp()) }}</small>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                    @foreach ($permintaan as $perm)
                                        <li>
                                            <a href="/kebutuhan/{{ $perm->ID }}">
                                                <div class="timeline-panel">
                                                    <div class="media mr-2 media-danger">
                                                        <i class="fa fa-home"></i>
                                                    </div>
                                                    <div class="media-body">
                                                        <h5 class="mb-1">{{ $perm->employee->Nama }}
                                                            mengirimkan
                                                            Permintaan
                                                            Inventory!
                                                        </h5>
                                                        <small
                                                            class="d-block">{{ strftime('%e %B %Y', $perm->CreatedAt->getTimestamp()) }}</small>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                    @foreach ($Permintaan1 as $pe)
                                        <li>
                                            <a href="/kebutuhan/{{ $pe['ID'] }}">
                                                <div class="timeline-panel">
                                                    <div class="media mr-2 media-danger">
                                                        <i class="fa fa-home"></i>
                                                    </div>
                                                    <div class="media-body">
                                                        <h5 class="mb-1">Memproses pengadaan inventory
                                                            {{ $pe->categories->Kategori }} </h5>
                                                        <small
                                                            class="d-block">{{ strftime('%e %B %Y', $pe->CreatedAt->getTimestamp()) }}</small>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                    @foreach ($Pemeliharaan1 as $pe)
                                        @if (strtotime($pe->TanggalSelesai) > time() || $pe->TanggalSelesai == null)
                                            <li>
                                                <a href="/pemeliharaan/{{ $pe['ID'] }}">
                                                    <div class="timeline-panel">
                                                        <div class="media mr-2 media-warning">
                                                            <i class="fa fa-home"></i>
                                                        </div>
                                                        <div class="media-body">
                                                            <h5 class="mb-1">
                                                                [{{ $pe->inventory->employee->Nama }}]
                                                                Inventory {{ $pe->inventory->NamaBarang }} sedang dalam
                                                                pemeliharaan!</h5>
                                                            <small
                                                                class="d-block">{{ strftime('%e %B %Y', $pe->TanggalMulai->getTimestamp()) }}</small>
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-xl-5 col-lg-12">
                <div class="card">
                    <div class="card-header  border-0 pb-0">
                        <h4 class="card-title">Status Inventory</h4>
                    </div>
                    <div class="card-body">
                        <div id="DZ_W_Todo1" class="widget-media dz-scroll height250">
                            <ul class="timeline">
                                @php
                                    setlocale(LC_ALL, 'IND');
                                    $nstat = 0;
                                @endphp
                                @foreach ($Keluhan as $ke)
                                    <li>
                                        <a href="/keluhan/">
                                            <div class="timeline-panel">
                                                <div class="media mr-2 media-primary">
                                                    <i class="fa fa-home"></i>
                                                </div>
                                                <div class="media-body">
                                                    @if ($ke->Status == 1)
                                                        <h5 class="mb-1">Anda mengirimkan keluhan inventory
                                                            {{ $ke->inventory->NamaBarang }}</h5>
                                                        <small
                                                            class="d-block">{{ strftime('%e %B %Y', $ke->CreatedAt->getTimestamp()) }}</small>
                                                    @elseif ($ke->Status == 2)
                                                        <h5 class="mb-1">[{{ $ke->KodeBarang }}] Inventory
                                                            {{ $ke->inventory->NamaBarang }} sedang dalam pemeliharaan!
                                                        </h5>
                                                        <small
                                                            class="d-block">{{ strftime('%e %B %Y', $ke->UpdateAt->getTimestamp()) }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    @php
                                        $nstat++;
                                    @endphp
                                @endforeach
                                @foreach ($Permintaan2 as $pe)
                                    <li>
                                        <a href="/kebutuhan/{{ $pe['ID'] }}">
                                            <div class="timeline-panel">
                                                <div class="media mr-2 media-danger">
                                                    <i class="fa fa-home"></i>
                                                </div>
                                                <div class="media-body">
                                                    <h5 class="mb-1">Anda mengirimkan permintaan inventory
                                                        {{ $pe->categories->Kategori }}</h5>
                                                    <small
                                                        class="d-block">{{ strftime('%e %B %Y', $pe->CreatedAt->getTimestamp()) }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    @php
                                        $nstat++;
                                    @endphp
                                @endforeach
                                @foreach ($Permintaan3 as $pe)
                                    <li>
                                        <a href="/kebutuhan-detail/{{ $pe['ID'] }}">
                                            <div class="timeline-panel">
                                                <div class="media mr-2 media-danger">
                                                    <i class="fa fa-home"></i>
                                                </div>
                                                <div class="media-body">
                                                    <h5 class="mb-1">Inventory {{ $pe->categories->Kategori }}
                                                        Anda sedang dalam proses</h5>
                                                    <small
                                                        class="d-block">{{ strftime('%e %B %Y', $pe->CreatedAt->getTimestamp()) }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    @php
                                        $nstat++;
                                    @endphp
                                @endforeach
                                @if ($nstat == 0)
                                    <p class="text-center">Tidak ada status</p>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="card">
                    <div class="card-header border-0 pb-3">
                        <h4 class="card-title">Inventory Terpakai</h4>
                    </div>
                    <div class="card-body pb-4 pt-0 dz-scroll height370" id="DZ_W_TimeLine1">
                        <ul class="d-flex flex-wrap border-bottom py-2">
                            <li class="mr-5 mb-2">
                                <svg class="mr-2" width="19" height="19" viewBox="0 0 19 19" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect width="19" height="19" rx="9.5" fill="#FF9432" />
                                </svg>
                                <span class="fs-12 text-black">Terpakai</span>
                            </li>
                            <li class="mr-5 mb-2">
                                <svg class="mr-2" width="19" height="19" viewBox="0 0 19 19" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect width="19" height="19" rx="9.5" fill="#E5E5E5" />
                                </svg>
                                <span class="fs-12 text-black">Jumlah Barang</span>
                            </li>
                        </ul>
                        @foreach ($terpakai as $us)
                            @php
                                $KodSKat = strval($us->KodeSubKategori);
                            @endphp
                            @if (strlen($KodSKat) == 4)
                                @if ($KodSKat[0] != 6)
                                    <div class="media border-bottom py-2 distance-bx align-items-center mt-4">
                                        <span class="mr-3">
                                            <h5 class="text-black mb-3">{{ $us->SubKategori }}
                                            </h5>
                                        </span>
                                        <div class="media-body">
                                            <div class="progress" style="height:9px;">
                                                <div class="progress-bar bg-warning progress-animated"
                                                    style="width: {{ ($us->terpakai / $us->jumlah) * 100 }}%; height:9px;"
                                                    role="progressbar">
                                                    <span class="sr-only">{{ ($us->terpakai / $us->jumlah) * 100 }}%
                                                        Complete</span>
                                                    <span class="bg-warning arrow"></span>
                                                    <h5 class="fs-14 counter-bx text-black">
                                                        {{ $us->terpakai }} unit
                                                    </h5>
                                                </div>
                                            </div>
                                            <span class="pull-right fs-14 text-dark">{{ $us->jumlah }} unit</span>
                                        </div>
                                    </div>
                                @endif
                            @else
                                <div class="media border-bottom py-2 distance-bx align-items-center mt-4">
                                    <span class="mr-3">
                                        <h5 class="text-black mb-3">{{ $us->SubKategori }}
                                        </h5>
                                    </span>
                                    <div class="media-body">
                                        <div class="progress" style="height:9px;">
                                            <div class="progress-bar bg-warning progress-animated"
                                                style="width: {{ ($us->terpakai / $us->jumlah) * 100 }}%; height:9px;"
                                                role="progressbar">
                                                <span class="sr-only">{{ ($us->terpakai / $us->jumlah) * 100 }}%
                                                    Complete</span>
                                                <span class="bg-warning arrow"></span>
                                                <h5 class="fs-14 counter-bx text-black">{{ $us->terpakai }} unit
                                                </h5>
                                            </div>
                                        </div>
                                        <span class="pull-right fs-14 text-dark">{{ $us->jumlah }} unit</span>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
