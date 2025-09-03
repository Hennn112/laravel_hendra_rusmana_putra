@extends('main')
@section('pages', 'Patient List')
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="card-title fw-semibold mb-4">Patient List</h5>
                <a href="{{ route('patient.form') }}" class="btn btn-success justify-content-end mb-4">Add New Patient</a>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nama Pasien</th>
                        <th scope="col">Alamat</th>
                        <th scope="col">No Telpon</th>
                        <th scope="col">Rumah Sakit</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($patients as $patient)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $patient->patient_name }}</td>
                            <td>{{ $patient->patient_address }}</td>
                            <td>{{ $patient->patient_phone_number }}</td>
                            <td>{{ $patient->hospital->hospital_name}}</td>
                            <td>
                                <a href="{{ route('patient.form', $patient) }}" class="btn btn-primary btn-sm">Edit</a>
                                <button onclick="confirmDelete('{{ route('patient.destroy', $patient) }}')"
                                    class="btn btn-danger btn-sm">delete</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{-- <div class="d-flex justify-content-center mt-4">
                {{ $patients->links() }}
            </div> --}}
        </div>
    </div>
@endsection
