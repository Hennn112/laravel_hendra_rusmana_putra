<?php

namespace App\Http\Controllers;

use App\Http\Requests\HospitalRequest;
use App\Models\Hospital;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datas['hospitals'] = Hospital::all();
        return view('hospital.index', $datas);
    }

    /**
     * Show the form.
     */
    public function formOption($id = null)
    {
        if ($id) {
            $datas['id'] = $id;
            $datas['method'] = 'put';
            $datas['hospital'] = Hospital::findOrFail($id);
            $datas['action'] = 'hospital.update';
            $datas['pages'] = 'Edit Hospital';
        }else{
            $datas['method'] = 'post';
            $datas['action'] = 'hospital.store';
            $datas['pages'] = 'Add New Hospital';
        }
        return view('hospital.form', $datas);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HospitalRequest $request)
    {
        Hospital::create($request->validated());
        return redirect()->route('hospital.index')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HospitalRequest $request, Hospital $hospital)
    {
        $hospital->update($request->validated());
        return redirect()->route('hospital.index')->with('success', 'Data berhasil diedit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hospital $hospital)
    {
        $hospital->delete();
        return redirect()->back()->with('success', 'Delete berhasil');
    }
}
