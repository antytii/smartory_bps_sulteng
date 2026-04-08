{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <!-- row -->
        <!-- Row starts -->
        <div class="row">
            <div class="col-12">
                @if (Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"
                            stroke-linecap="round" stroke-linejoin="round" class="mr-2">
                            <polyline points="9 11 12 14 22 4"></polyline>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                        <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span><i
                                    class="mdi mdi-close"></i></span>
                        </button>
                        <strong>Berhasil!</strong> {{ Session::get('success') }}
                    </div>
                @elseif (Session::get('fail'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"
                            stroke-linecap="round" stroke-linejoin="round" class="mr-2">
                            <polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2">
                            </polygon>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                        </svg>
                        <span><i class="mdi mdi-check"></i></span>
                        <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span><i
                                    class="mdi mdi-close"></i></span>
                        </button>
                        <strong>Gagal!</strong> {{ Session::get('fail') }}
                    </div>
                @endif
            </div>
            <!-- Column starts -->
            <div class="col-xl-9 col-xxl-8">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header d-block">
                                <h4 class="card-title">List Kategori</h4>
                            </div>
                            <div class="card-body">
                                <!-- Default accordion -->
                                <div id="accordion-one" class="accordion accordion-primary">
                                    @foreach ($categories as $ca)
                                        <div class="accordion__item">

                                            <div class="accordion__header collapsed rounded-lg" data-toggle="collapse"
                                                data-target="#default_collapse{{ $loop->iteration }}">

                                                <span class="accordion__header--text">{{ $ca->Kategori }}</span>
                                                <span class="accordion__header--indicator"></span>
                                            </div>

                                            <div id="default_collapse{{ $loop->iteration }}"
                                                class="collapse accordion__body" data-parent="#accordion-one">
                                                <div class="accordion__body--text">
                                                    <table class="table table-borderless">
                                                        @foreach ($subcategories as $sc)
                                                            @php
                                                                $KodeKat = strval($sc->KodeSubKategori);
                                                            @endphp
                                                            @if (strlen($KodeKat) == 4)
                                                                @if ($KodeKat[0] == $ca->KodeKategori)
                                                                    <tr>
                                                                        <td>{{ $sc->SubKategori }}</td>
                                                                    </tr>
                                                                @endif
                                                            @elseif (strlen($KodeKat) == 5)
                                                                @if (substr($KodeKat, 0, 2) == $ca->KodeKategori)
                                                                    <tr>
                                                                        <td>{{ $sc->SubKategori }}</td>
                                                                    </tr>
                                                                @endif
                                                            @endif
                                                        @endforeach
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex d-inline justify-content-end">
                                                                    <a class="btn btn-light rounded mr-1"
                                                                        href="/kategori/{{ $ca->KodeKategori }}/edit">Edit</a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-xxl-4">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body p-0">
                                <a href="javascript:void(0);"
                                    class="bg-primary text-white text-center p-4 fs-20 d-block rounded" data-toggle="modal"
                                    data-target="#addMoreTraining">+ Tambah Kategori</a>
                                <!-- Modal -->
                                <div class="modal fade" id="addMoreTraining">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tambah Kategori</h5>
                                                <button type="button" class="close"
                                                    data-dismiss="modal"><span>&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form class="form-valide-kategori" action="/kategori" method="post">
                                                    @csrf
                                                    <div class="form-group">
                                                        <label>Nama Kategori</label><span class="text-danger">*</span>
                                                        <div>
                                                            <input type="text" class="form-control" id="Kategori"
                                                                name="Kategori">
                                                        </div>
                                                    </div>
                                                    <table class="table table-borderless">
                                                        <thead>
                                                            <tr>
                                                                <th style="font-weight: normal">Sub Kategori</th>
                                                                <th style="width: 10%"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            {{-- <div id="tambahfield"> --}}
                                                            <tr>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <div>
                                                                            <input type="text" name="SubKategori[0]"
                                                                                class="form-control">
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td><button type="button" name="add1" id="add1"
                                                                        class="btn btn-success"><i style="color: #fff"
                                                                            class="fa fa-plus"></i></button>
                                                                </td>
                                                            </tr>
                                                            {{-- </div> --}}
                                                        </tbody>
                                                    </table>
                                                    <input type="text" name="num1" id="num1" value="0" hidden>
                                                    <button class="btn btn-primary">Submit</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-12 col-md-6">
                        <div class="card">
                            <div class="card-body text-center">
                                <div id="morris_donught" class="morris_chart_height"></div>
                                <input type="text" id="count_kategori" value="{{ $count_cat }}" hidden>
                                {{-- @php
                                    $num = 1;
                                    @endphp
                            @foreach ($invent as $in)

                            <input type="text" id="total" value="{{ $invent->total }}" hidden>
                            @php
                            $num++;
                            @endphp
                            @endforeach
                            <input type="text" id="num2" value="{{ $num }}" hidden>
                            <ul class="d-flex flex-wrap">
                                <li class="mr-5 mb-2">
                                    <svg class="mr-2" width="19" height="19" viewBox="0 0 19 19" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <rect width="19" height="19" rx="9.5" fill="#1EA7C5" />
                                    </svg>
                                    <span class="fs-12 text-black">Blue Stat</span>
                                </li>
                                <li class="mr-5 mb-2">
                                    <svg class="mr-2" width="19" height="19" viewBox="0 0 19 19" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <rect width="19" height="19" rx="9.5" fill="#6BBF1D" />
                                    </svg>
                                    <span class="fs-12 text-black">Green Stat</span>
                                </li>
                                <li class="mr-5 mb-2">
                                    <svg class="mr-2" width="19" height="19" viewBox="0 0 19 19" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <rect width="19" height="19" rx="9.5" fill="#E5E5E5" />
                                    </svg>
                                    <span class="fs-12 text-black">Grey Stat</span>
                                </li>
                            </ul> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Column ends -->
        </div>
        <!-- Row ends -->
    </div>
    </div>
    </div>
@endsection
