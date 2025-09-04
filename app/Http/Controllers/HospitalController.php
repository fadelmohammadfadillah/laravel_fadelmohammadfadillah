<?php

namespace App\Http\Controllers;

use App\Models\Hospitals;
use Illuminate\Http\Request;

class HospitalController extends Controller
{

    public function getHospitals()
    {
        return response()->json(Hospitals::all());
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $hospitals = Hospitals::query()->orderBy('created_at', 'desc');
            return datatables()->of($hospitals)
                ->addColumn('action', function ($hospitals) {
                    return '
                        <button onclick="openEditModal('.htmlspecialchars(json_encode($hospitals), ENT_QUOTES, 'UTF-8').')" class="btn btn-warning btn-sm">Edit</button>
                        <button onclick="openDeleteModal('.$hospitals->id.')" class="btn btn-danger btn-sm">Hapus</button>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.hospital.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);        

        Hospitals::create([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email
        ]);

        return response()->json(['message' => 'Data Rumah Sakit berhasil ditambahkan!']);
    }

    public function update(Request $request, $id)
    {
        $hospital = Hospitals::findOrFail($id); // ✅ Panggil sekali saja

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $hospital->update([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email
        ]);

        return response()->json(['message' => 'Data Rumah Sakit berhasil diperbarui!']);
    }

    public function destroy($id)
    {
        $hospital = Hospitals::findOrFail($id);

        $hospital->delete();

        return response()->json(['message' => 'Data Rumah Sakit berhasil dihapus!']);
    }
}
