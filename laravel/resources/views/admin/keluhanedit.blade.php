{{-- Extends layout --}}
@extends('admin.layout.default')

{{-- Content --}}
@section('content')
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Keluhan</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Edit</a></li>
                </ol>
            </div>
        </div>
        <!-- row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Edit Keluhan</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-validation">
                            <form class="form-valide2" action="/keluhan/{{ $self_comp->ID }}" method="post">
                                @method('put')
                                @csrf
                                <div class="row">
                                    <div class="col-xl-12">
                                        <input type="text" class="form-control" id="menu" name="menu" value="edit" hidden>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="KodeBarang">Barang
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <select class="form-control" id="KodeBarang" name="KodeBarang">
                                                    <option value="">Pilih</option>
                                                    @foreach ($inventories as $invent)
                                                        {{ $n = 0 }}
                                                        @foreach ($complaints as $comp)
                                                            @if ($comp->KodeBarang == $invent->KodeBarang)
                                                                {{ $n++ }}
                                                            @endif
                                                        @endforeach
                                                        @if ($n == 0)
                                                            <option value="{{ $invent['KodeBarang'] }}">
                                                                {{ $invent['KodeBarang'] }} -
                                                                {{ $invent['NamaBarang'] }}
                                                            </option>
                                                        @else
                                                            @if ($invent->KodeBarang == $self_comp->KodeBarang)
                                                                <option value="{{ $invent['KodeBarang'] }}" selected>
                                                                    {{ $invent['KodeBarang'] }} -
                                                                    {{ $invent['NamaBarang'] }}
                                                                </option>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="Keluhan">Detail keluhan <span
                                                    class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-7">
                                                <textarea class="form-control" id="Keluhan" name="Keluhan" rows="5">{{ $comp->Keluhan }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col ml-auto text-right">
                                                <button type="submit" class="btn btn-primary">Update</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
