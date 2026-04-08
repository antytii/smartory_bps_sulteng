{{-- Extends layout --}}
@extends('user.layout.fullwidth')

{{-- Content --}}
@section('content')
    <div class="col-md-6">
        <div class="authincation-content">
            <div class="row no-gutters">
                <div class="col-xl-12">
                    <div class="auth-form">
                        <h3 class="text-center mb-2">SMART INVENTORY</h3>
                        <h3 class="text-center mb-4">BPS PROVINSI SULAWESI TENGAH</h3>
                        <h4 class="text-center mb-4">USER SIGN IN</h4>
                        <form action="/login" method="post" class="form-valide5">
                            @if (Session::get('fail'))
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <button type="button" class="close h-100" data-dismiss="alert"
                                        aria-label="Close"><span><i class="mdi mdi-close"></i></span>
                                    </button>
                                    <small><strong>Gagal Login!</strong> {{ Session::get('fail') }}</small>
                                </div>
                            @elseif (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <button type="button" class="close h-100" data-dismiss="alert"
                                        aria-label="Close"><span><i class="mdi mdi-close"></i></span>
                                    </button>
                                    <small>{{ session('error') }}</small>
                                </div>
                            @endif
                            @csrf
                            <div class="form-validation">
                                <div class="form-group">
                                    <label class="mb-1"><strong>Username</strong></label>
                                    <div>
                                        <input type="text" class="form-control" placeholder="username" id="Username"
                                            name="Username">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="mb-1"><strong>Password</strong></label>
                                    <div>
                                        <input type="password" class="form-control" placeholder="password" id="password"
                                            name="password">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary btn-block" id="submit">Sign
                                            In</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        {{-- <div class="text-center">
                            <button class="btn btn-info btn-block mt-2">Login SSO</button>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
