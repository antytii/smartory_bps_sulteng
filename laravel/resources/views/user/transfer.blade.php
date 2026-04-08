{{-- Extends layout --}}
@extends('user.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <!-- row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">History Pemindahan Kepemilikan Barang</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example4" class="display min-w850">
                                <thead>
                                    <tr>
                                        <th>KodeBarang</th>
                                        <th>Pemilik Sebelumnya</th>
                                        <th>Pemilik Baru</th>
                                        <th>Tanggal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($transfer as $trans)
                                        @if ($trans->PemilikSebelumnya == Auth::user()->NIP || $trans->PemilikBaru == Auth::user()->NIP)
                                            <tr>
                                                <td><a
                                                        href="{!! url('/inventory-detail') !!}/{{ $trans['KodeBarang'] }}">{{ $trans['KodeBarang'] }}</a>
                                                </td>
                                                <td>
                                                    @if ($trans->PemilikSebelumnya)
                                                        <a
                                                            href="{!! url('/pegawai') !!}/{{ $trans->PemilikSebelumnya }}">{{ $trans->employee->Nama }}</a>
                                                    @else
                                                        <span class="badge light badge-info">Tidak ada</span>
                                                </td>
                                        @endif
                                        <td>
                                            @if ($trans->PemilikBaru)
                                                <a
                                                    href="{!! url('/pegawai') !!}/{{ $trans->PemilikBaru }}">{{ $trans->employee1->Nama }}</a>
                                            @else
                                                <span class="badge light badge-info">Tidak ada</span>
                                            @endif
                                        </td>
                                        <td>{{ $trans->CreatedAt->format('d-m-Y') }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn btn-success light sharp"
                                                    data-toggle="dropdown">
                                                    <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24" />
                                                            <circle fill="#000000" cx="5" cy="12" r="2" />
                                                            <circle fill="#000000" cx="12" cy="12" r="2" />
                                                            <circle fill="#000000" cx="19" cy="12" r="2" />
                                                        </g>
                                                    </svg>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{!! url('/history') !!}/{{ $trans->ID }}">Lihat Detail</a>
                                                </div>
                                            </div>
                                        </td>
                                        </tr>
                                    @endif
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
