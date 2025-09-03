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
            <form action="{{ route($action,isset($patient) ? $patient : '') }}" method="post" enctype="multipart/form-data">
                @csrf
                @if (isset($patient))
                    @method($method)
                    <input type="hidden" name="id" value="{{ $patient->id }}">
                @endif
                <div class="mb-3">
                    <label for="patient_name" class="form-label">Nama Pasien</label>
                    <input type="text" class="form-control" id="patient_name" name="patient_name"
                        value="{{ old('patient_name', $patient->patient_name ?? '') }}" required>
                </div>
                <div class="mb-3">
                    <label for="patient_address" class="form-label">Alamat Pasien</label>
                    <input type="text" class="form-control" id="patient_address" name="patient_address"
                        value="{{ old('patient_address', $patient->patient_address ?? '') }}" required>
                </div>
                <div class="mb-3">
                    <label for="patient_phone_number" class="form-label">Nomor Pasien</label>
                    <input type="text" class="form-control" id="patient_phone_number" name="patient_phone_number"
                        value="{{ old('patient_phone_number', $patient->patient_phone_number ?? '') }}" required>
                </div>
                <div class="mb-3">
                    <label for="hospital_id" class="form-label">Rumah Sakit</label>
                    <select class="form-control" name="hospital_id" id="hospital_id" required>
                        <option value="" disabled {{ isset($patient) ? '' : 'selected' }}>-- Pilih Rumah Sakit --</option>
                        @foreach ($hospitals as $hospital)
                            <option value="{{ $hospital->id }}"
                                {{ isset($patient) && $patient->hospital_id == $hospital->id ? 'selected' : '' }}>
                                {{ $hospital->hospital_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-8 fs-4 mb-4">Submit</button>
            </form>
        </div>
    </div>
@endsection
