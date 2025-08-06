<?php

namespace App\Http\Controllers;

use App\Models\clients;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ClientsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('clients.index', [
            'title' => 'Clients',
            'datas' => clients::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clients.create', [
            'title' => 'Clients'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->only([
            'nama_lengkap',
            'no_hp',
            'email',
            'alamat',
            'jk',
            'tanggal_lahir',
            'status'
        ]);
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('client_img');
        }
        // Pastikan field 'status' diisi sesuai nama kolom di database
        $data['status'] = $request->input('status', 1); // default 1 (aktif)
        clients::create($data);
        return redirect()->route('clients.index')->with('simpan', 'The new client was successfully saved!');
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
        return view('clients.edit', [
            'title' => 'Clients',
            'data' => clients::find($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = clients::find($id);
        $data->nama_lengkap = $request->nama_lengkap;
        $data->no_hp = $request->no_hp;
        $data->email = $request->email;
        $data->alamat = $request->alamat;
        $data->jk = $request->jk;
        $data->tanggal_lahir = $request->tanggal_lahir;
        $data->status = $request->status;
        $foto_lama = $data->foto;
        if ($request->hasFile('foto')) {
            $data->foto = $request->file('foto')->store('client_img');
            if ($foto_lama) {
                Storage::delete($foto_lama);
            }
        }
        $data->save();
        return redirect()->route('clients.index')->with('update', 'Client with name: ' . $data->nama_lengkap . ' has been successfully updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    }
}