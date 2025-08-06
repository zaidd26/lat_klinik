<?php

namespace App\Http\Controllers;

use App\Models\hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HeroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('hero.index', [
            'title' => 'Hero',
            'datas' => hero::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('hero.create', [
            'title' => 'Hero'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if($request->aktif === "on"){
            $aktif = 1;
            DB::table('hero')->where('aktif', '1')->update([
                'aktif' => '0'
            ]);
        }
        else{
            $aktif = 0;
        }

        $data = $request->only([
            'judul1', 'judul2', 'judul3'
        ]);
        $data['aktif'] = $aktif;
        $data['url_img'] = $request->file('url_img')->store('hero_img');
        //dd($data);
        Hero::create($data);
        return redirect()->route('hero.index')->with('simpan', 'The new hero was successfully saved! ');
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
        return view('hero.edit', [
            'title' => 'Hero',
            'data' => hero::find($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if ($request->aktif === "on"){
            $aktif = 1;
            DB::table('hero')->where('aktif', '1')->update([
                'aktif' => '0'
            ]);
        }
        else{
            $aktif = 0;
        }
        $data = Hero::find($id);
        $data->judul1 = $request->judul1;
        $judul1_lama = DB::table('hero')
            ->where('id', '=', $id)
            ->value('judul1');
        $data->judul2 = $request->judul2;
        $data->judul3 = $request->judul3;
        $data->aktif = $aktif;
        $url_img_lama = DB::table('hero')
            ->where('id', '=', $id)
            ->value('url_img');
        if ($request->file('url_img') !== null) {
            $data['url_img'] = $request->file('url_img')->store('hero_img');
            Storage::delete($url_img_lama);
        }
        //add($data);
        $data->save();
        return redirect()->route('hero.index')->with('update', 'Hero with judul1 : ' 
        . $judul1_lama .
        ' has been successfully updated! ');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $hero = Hero::find($id);
        if ($hero) {
            // Hapus file gambar fisik jika ada
            if ($hero->url_img) {
                $publicPath = public_path('storage/' . $hero->url_img);
                if (file_exists($publicPath)) {
                    unlink($publicPath);
                }
            }
            $hero->delete();
            return redirect()->route('hero.index')->with('delete', 'Hero berhasil dihapus!');
        }
        return redirect()->route('hero.index')->with('delete', 'Hero tidak ditemukan!');
    }
}
