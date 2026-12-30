<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\KategoriItems;
use App\Models\MasterItem;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        return view('kategori.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;

        $data_search = Kategori::query();

        if (!empty($kode)) $data_search = $data_search->where('kode', $kode);
        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');

        $data_search = $data_search->select('kode', 'nama')->orderBy('id')->get();

        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = Kategori::find($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        return view('kategori.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = Kategori::where('kode', $kode)->first();
        $items = MasterItem::with('kategori')->where('kode', $kode)->get();

        foreach ($items as $item) {
            $kategoriList = $item->kategori->pluck('nama')->implode(', ');
        }
        $data['items'] = $kategoriList;
        return view('kategori.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        if ($method == 'new') {
            $data_item = new Kategori;
            $kode = Kategori::count('id');
            $kode = $kode + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
            $data_item->kode = $kode;
            sleep(3);
        } else {
            $data_item = Kategori::find($id);
        }

        $data_item->nama = $request->nama;

        $data_item->save();

        return redirect('kategori');
    }

    public function delete($id)
    {
        Kategori::find($id)->delete();
        return redirect('kategori');
    }
}
