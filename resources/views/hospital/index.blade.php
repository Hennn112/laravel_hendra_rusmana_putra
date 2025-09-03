@extends('main')
@section('pages', 'Hospital List')
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="card-title fw-semibold mb-4">Hospital List</h5>
                <a href="{{ route('hospital.form') }}" class="btn btn-success justify-content-end mb-4">Add New hospital</a>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Rumah Sakit</th>
                        <th scope="col">Alamat</th>
                        <th scope="col">Email</th>
                        <th scope="col">No Telpon</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hospitals as $hospital)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $hospital->hospital_name }}</td>
                            <td>{{ $hospital->hospital_address }}</td>
                            <td>{{ $hospital->email }}</td>
                            <td>{{ $hospital->hospital_phone_number }}</td>
                            <td>
                                <a href="{{ route('hospital.form', $hospital) }}" class="btn btn-primary btn-sm">Edit</a>
                                <button onclick="confirmDelete('{{ route('hospital.destroy', $hospital) }}')"
                                    class="btn btn-danger btn-sm">delete</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{-- <div class="d-flex justify-content-center mt-4">
                {{ $hospitals->links() }}
            </div> --}}
        </div>
    </div>
@endsection
