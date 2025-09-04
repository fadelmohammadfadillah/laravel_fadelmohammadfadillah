<?php

namespace App\Http\Controllers;

use App\Models\Hospitals;
use App\Models\Patients;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $patients = Patients::with('hospitals')->orderBy('created_at', 'desc');

            if ($request->hospital_id) {
                $patients->where('hospital_id', $request->hospital_id);
            }

            return datatables()->of($patients)
                ->addColumn('action', function ($patients) {
                    return '
                        <button onclick="openEditModal('.htmlspecialchars(json_encode($patients), ENT_QUOTES, 'UTF-8').')" class="btn btn-warning btn-sm">Edit</button>
                        <button onclick="openDeleteModal('.$patients->id.')" class="btn btn-danger btn-sm">Hapus</button>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        // kirim data rumah sakit ke view untuk isi dropdown
        $hospitals = Hospitals::all();
        return view('admin.patient.index', compact('hospitals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:255',
            'hospital_id' => 'required|integer|max:255',
        ]);        

        Patients::create([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'hospital_id' => $request->hospital_id
        ]);

        return response()->json(['message' => 'Data Pasien berhasil ditambahkan!']);
    }

    public function update(Request $request, $id)
    {
        $patient = Patients::findOrFail($id); // ✅ Panggil sekali saja

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:255',
            'hospital_id' => 'required|integer|max:255',
        ]);

        $patient->update([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'hospital_id' => $request->hospital_id
        ]);

        return response()->json(['message' => 'Data Pasien berhasil diperbarui!']);
    }

    public function destroy($id)
    {
        $patient = Patients::findOrFail($id);

        $patient->delete();

        return response()->json(['message' => 'Data Pasien berhasil dihapus!']);
    }
}
