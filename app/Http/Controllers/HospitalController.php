<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HospitalController extends Controller
{

    public function index() {
        $hospital_nav = "active";
        $rs = DB::table('tbl_hospital')->get();
        return view('hospital.index', compact('rs', 'hospital_nav'));
    }

    public function store(Request $request) {
        DB::table('tbl_hospital')->insert([
            'name' => $request->store_name,
            'address' => $request->store_address,
            'email' => $request->store_email,
            'phone' => $request->store_phone
        ]);
        return redirect()->back()->with('success', 'Rumah Sakit berhasil ditambahkan');
    }

    public function update(Request $request) {
        DB::table('tbl_hospital')->where('id', $request->hospital_id)->update([
            'name' => $request->edit_name,
            'address' => $request->edit_address,
            'email' => $request->edit_email,
            'phone' => $request->edit_phone
        ]);
        return redirect()->back()->with('success', 'Rumah Sakit berhasil diupdate');
    }

    public function destroy(Request $request) {
        DB::table('tbl_hospital')->where('id', $request->hospital_id)->delete();
        return response()->json(['success' => true]);
    }
}
