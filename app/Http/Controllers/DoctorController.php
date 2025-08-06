<?php

namespace App\Http\Controllers;

use App\Models\doctors;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('doctor.index', [
            'title' => 'Doctor',
            'datas' => doctors::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('doctor.create', [
            'title' => 'Doctor'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->only([
            'nama_dokter',
            'gelar_depan',
            'gelar_belakang',
            'spesialis',
            'jk',
            'alamat',
            'telepon',
            'agama'
        ]);
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('doctor_img');
        }
        // Pastikan field 'status' diisi sesuai nama kolom di database
        $data['status'] = $request->input('status_aktif', 1); // default 1 (aktif)
        doctors::create($data);
        return redirect()->route('doctor.index')->with('simpan', 'The new doctor was successfully saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('doctor.edit', [
            'title' => 'Doctor',
            'data' => doctors::find($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = doctors::find($id);
        $data->nama_dokter = $request->nama_dokter;
        $data->gelar_depan = $request->gelar_depan;
        $data->gelar_belakang = $request->gelar_belakang;
        $data->spesialis = $request->spesialis;
        $data->jk = $request->jk;
        $data->alamat = $request->alamat;
        $data->telepon = $request->telepon;
        $data->agama = $request->agama;
        $foto_lama = $data->foto;
        if ($request->hasFile('foto')) {
            $data->foto = $request->file('foto')->store('doctor_img');
            if ($foto_lama) {
                Storage::delete($foto_lama);
            }
        }
        $data->save();
        return redirect()->route('doctor.index')->with('update', 'Doctor with name: ' . $data->nama_dokter . ' has been successfully updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    }
}