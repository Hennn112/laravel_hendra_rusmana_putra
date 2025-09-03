@extends('main')
@section('pages', $pages)
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="text-nowrap logo-img text-center d-block py-3 w-100">
                <h3 class="mb-0">{{ $pages }}</h3>
            </div>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route($action,isset($hospital) ? $hospital : '') }}" method="post" enctype="multipart/form-data">
                @csrf
                @if (isset($hospital))
                    @method($method)
                    <input type="hidden" name="id" value="{{ $hospital->id }}">
                @endif
                <div class="mb-3">
                    <label for="hospital_name" class="form-label">Nama Rumah Sakit</label>
                    <input type="text" class="form-control" id="hospital_name" name="hospital_name"
                        value="{{ old('hospital_name', $hospital->hospital_name ?? '') }}" required>
                </div>
                <div class="mb-3">
                    <label for="hospital_address" class="form-label">Alamat Rumah Sakit</label>
                    <input type="text" class="form-control" id="hospital_address" name="hospital_address"
                        value="{{ old('hospital_address', $hospital->hospital_address ?? '') }}" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email Rumah Sakit</label>
                    <input type="email" class="form-control" id="email" name="email"
                        value="{{ old('email', $hospital->email ?? '') }}" required>
                </div>
                <div class="mb-3">
                    <label for="hospital_phone_number" class="form-label">Nomor Rumah Sakit</label>
                    <input type="text" class="form-control" id="hospital_phone_number" name="hospital_phone_number"
                        value="{{ old('hospital_phone_number', $hospital->hospital_phone_number ?? '') }}" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-8 fs-4 mb-4">Submit</button>
            </form>
        </div>
    </div>
@endsection
