<?php

namespace App\Http\Controllers;

use App\Http\Requests\PatientRequest;
use App\Models\Hospital;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['patients'] = Patient::all();
        $data['hospitals'] = Hospital::all();
        return view('patient.index', $data);
    }

    public function filter(Request $request)
    {
        $query = Patient::with('hospital');

        if ($request->has('hospital_id') && $request->hospital_id != '') {
            $query->where('hospital_id', $request->hospital_id);
        }

        return response()->json($query->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PatientRequest $request)
    {
        Patient::create($request->validated());
        return redirect()->route('patient.index')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Show the form.
     */
    public function formOption($id = null)
    {
        if ($id) {
            $datas['id'] = $id;
            $datas['method'] = 'put';
            $datas['patient'] = Patient::findOrFail($id);
            $datas['action'] = 'patient.update';
            $datas['pages'] = 'Edit Patient';
            $datas['hospitals'] = Hospital::get(['hospital_name','id']);
        }else{
            $datas['method'] = 'post';
            $datas['action'] = 'patient.store';
            $datas['pages'] = 'Add New Patient';
            $datas['hospitals'] = Hospital::get(['hospital_name','id']);
        }
        return view('patient.form', $datas);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PatientRequest $request, Patient $patient)
    {
        $patient->update($request->validated());
        return redirect()->route('patient.index')->with('success', 'Data berhasil diedit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();
        return response()->json(['success' => 'Delete berhasil']);
    }

}
