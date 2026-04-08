{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <!-- row -->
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
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Pengadaan</h4>
                        <a href="{!! url('/pengadaan-tambah') !!}" class="btn btn-primary">Buat Pengadaan</a>
                    </div>
                    <div class="card-body">
                        {{-- @if (session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade show">
									<strong>Success!</strong> Message has been sent.
									<button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span><i class="mdi mdi-close"></i></span>
                                    </button>
								</div>
                    @endif --}}
                        <div class="table-responsive">
                            <table id="example4" class="display min-w850">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Pengadaan</th>
                                        {{-- <th>Supplier</th> --}}
                                        <th>Tanggal</th>
                                        <th>Kategori</th>
                                        <th>Stok</th>
                                        <th>Checked</th>
                                        <th>Harga</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($products as $product)
                                        <tr>
                                            <td><a
                                                    href="{!! url('/pengadaan') !!}/{{ $product->ID }}">{{ $product['ID'] }}</a>
                                            </td>
                                            <td><a
                                                    href="{!! url('/pengadaan') !!}/{{ $product->ID }}">{{ $product['Nama'] }}</a>
                                            </td>
                                            {{-- <td>{{ $product->Supplier }}</td> --}}
                                            <td>{{ $product['TanggalPengadaan']->format('d-m-Y') }}</td>
                                            <td>
                                                @if (fmod($product['KodeKategori'], 6) == 0)
                                                    <span
                                                        class="badge light badge-secondary">{{ $product->category->Kategori }}</span>
                                                @elseif (fmod($product['KodeKategori'], 6) == 1)
                                                    <span
                                                        class="badge light badge-success">{{ $product->category->Kategori }}</span>
                                                @elseif (fmod($product['KodeKategori'], 6) == 2)
                                                    <span
                                                        class="badge light badge-info">{{ $product->category->Kategori }}</span>
                                                @elseif (fmod($product['KodeKategori'], 6) == 3)
                                                    <span
                                                        class="badge light badge-default">{{ $product->category->Kategori }}</span>
                                                @elseif (fmod($product['KodeKategori'], 6) == 4)
                                                    <span
                                                        class="badge light badge-maroon">{{ $product->category->Kategori }}</span>
                                                @elseif (fmod($product['KodeKategori'], 6) == 5)
                                                    <span
                                                        class="badge light badge-gtosca">{{ $product->category->Kategori }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $product['Jumlah'] }}</td>
                                            <td>
                                                @if ($product->KodeKategori == 6)
                                                    {{ $product['Jumlah'] }}
                                                @else
                                                    {{ $product['JumlahIn'] }}
                                                @endif
                                            </td>
                                            <td>{{ $product['Harga'] }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn btn-success light sharp"
                                                        data-toggle="dropdown">
                                                        <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none"
                                                                fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24" />
                                                                <circle fill="#000000" cx="5" cy="12" r="2" />
                                                                <circle fill="#000000" cx="12" cy="12" r="2" />
                                                                <circle fill="#000000" cx="19" cy="12" r="2" />
                                                            </g>
                                                        </svg>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        @if ($product->KodeKategori != 6)
                                                            @if ($product['Jumlah'] > $product['JumlahIn'])
                                                                <a class="dropdown-item"
                                                                    href="{!! url('/inventory-tambah') !!}/{{ $product['ID'] }}">Quality
                                                                    Check</a>
                                                            @endif
                                                        @endif
                                                        <a class="dropdown-item"
                                                            href="{!! url('/pengadaan') !!}/{{ $product->ID }}">Lihat
                                                            Detail</a>
                                                        @if ($product['JumlahIn'] < $product['Jumlah'])
                                                            <a class="dropdown-item"
                                                                href="/pengadaan/{{ $product['ID'] }}/edit">Edit</a>
                                                        @endif
                                                        @if ($product['JumlahIn'] == 0)
                                                            <form action="/pengadaan/{{ $product['ID'] }}"
                                                                id="del_confirm" method="post">
                                                                @method('delete')
                                                                @csrf
                                                                <button class="dropdown-item"
                                                                    onclick="return confirm_del()">Hapus</button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
