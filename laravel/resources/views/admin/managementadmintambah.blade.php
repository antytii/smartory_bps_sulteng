{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{!! url('/management-admin') !!}">Management Admin</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Tambah</a></li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12 col-lg-12">
                
                @if (Session::get('fail'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span><i class="mdi mdi-close"></i></span></button>
                        <strong>Gagal!</strong> {{ Session::get('fail') }}
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Cari Pegawai</h4>
                    </div>
                    <div class="card-body">
                        <div class="basic-form">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Masukkan NIP</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="searchNipInput" placeholder="Contoh: 199... / 200...">
                                </div>
                                <div class="col-sm-2">
                                    <button type="button" class="btn btn-primary" onclick="searchPegawai()">Cari</button>
                                </div>
                            </div>
                        </div>

                        <div id="resultArea" style="display: none; margin-top: 30px;">
                            <hr>
                            <h4 class="mb-4 text-primary">Hasil Pencarian:</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>NIP:</strong> <span id="resNIP"></span></p>
                                    <p><strong>Nama:</strong> <span id="resNama"></span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Fungsi:</strong> <span id="resFungsi"></span></p>
                                    <p><strong>Jabatan:</strong> <span id="resJabatan"></span></p>
                                </div>
                            </div>
                            
                            <div id="alreadyAdminAlert" class="alert alert-warning mt-3" style="display: none;">
                                Pegawai ini sudah memiliki hak akses sebagai Admin.
                            </div>

                            <form action="/management-admin/store" method="POST" id="formAddAdmin" class="mt-4">
                                @csrf
                                <input type="hidden" name="NIP" id="inputHiddenNIP">
                                <button type="submit" class="btn btn-success" id="btnAddAdmin">
                                    <i class="fa fa-user-plus mr-2"></i> Jadikan Admin
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function searchPegawai() {
            var nip = $('#searchNipInput').val();
            
            if(nip == '') {
                Swal.fire('Oops!', 'Masukkan NIP terlebih dahulu', 'warning');
                return;
            }

            Swal.fire({
                title: 'Mencari...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading() }
            });

            $.ajax({
                url: '/management-admin/search/' + nip,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    Swal.close();

                    if(response.status === 'success') {
                        var data = response.data;
                        
                        $('#resNIP').text(data.NIP);
                        $('#resNama').text(data.Nama);
                        $('#resFungsi').text(data.Fungsi);
                        $('#resJabatan').text(data.Jabatan);
                        $('#inputHiddenNIP').val(data.NIP); 
                        
                        $('#resultArea').fadeIn();

                        if(data.Role === 'admin1') {
                            $('#alreadyAdminAlert').show();
                            $('#btnAddAdmin').hide();
                        } else {
                            $('#alreadyAdminAlert').hide();
                            $('#btnAddAdmin').show();
                        }
                    } else {
                        $('#resultArea').hide();
                        Swal.fire('Tidak Ditemukan', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.close();
                    Swal.fire('Error', 'Terjadi kesalahan saat mencari data.', 'error');
                }
            });
        }
    </script>
@endsection