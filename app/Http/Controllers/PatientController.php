<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatientController extends Controller
{
public function index() {
        $patient_nav = "active";
        $data_patients = DB::table('tbl_patient')
            ->join('tbl_hospital', 'tbl_patient.hospital_id', '=', 'tbl_hospital.id')
            ->select('tbl_patient.*','tbl_hospital.name as hospital_name')
            ->get();
        $data_hospital = DB::table('tbl_hospital')->get();
        return view('patient.index', compact('data_patients', 'data_hospital', 'patient_nav'));
    }

    public function store(Request $request) {
        // dd($request->store_name);
        DB::table('tbl_patient')->insert([
            'name' => $request->store_name,
            'address' => $request->store_address,
            'phone' => $request->store_phone,
            'hospital_id' => $request->store_hospital_id
        ]);
        return redirect()->back()->with('success', 'Pasien berhasil ditambahkan');
    }

    public function update(Request $request) {
        DB::table('tbl_patient')->where('id', $request->patient_id)->update([
            'name' => $request->edit_name,
            'address' => $request->edit_address,
            'phone' => $request->edit_phone,
            'hospital_id' => $request->edit_hospital_id
        ]);
        return redirect()->back()->with('success', 'Pasien berhasil diupdate');
    }

    public function destroy(Request $request) {
        DB::table('tbl_patient')->where('id', $request->patient_id)->delete();
        return response()->json(['success' => true]);
    }

    public function filter($rs_id) {
        $patient = DB::table('tbl_patient')
            ->join('tbl_hospital', 'tbl_patient.hospital_id', '=', 'tbl_hospital.id')
            ->select('tbl_patient.*','tbl_hospital.name as hospital_name')
            ->where('tbl_patient.hospital_id', $rs_id)
            ->get();
        return response()->json($patient);
    }
}
