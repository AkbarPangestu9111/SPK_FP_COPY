<?php

namespace App\Http\Controllers;

use App\Models\Hp;
use App\Models\BrandHp;
use App\Models\JenisHp;
use App\Models\NilaiHp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule; // <-- Tambahkan ini

class AdminSmartphoneController extends Controller
{
    public function index()
    {
        $smartphones = Hp::with(['brand', 'jenis', 'nilaiHp'])->get();
        $brands = BrandHp::all();
        $jenis = JenisHp::all();
        
        return view('admin.smartphone', compact('smartphones', 'brands', 'jenis'));
    }

    public function store(Request $request)
    {
        // Validasi dengan cek duplikat (id_brand + nama_hp)
        $request->validate([
            'nama_hp' => [
                'required', 'string', 'max:100',
                Rule::unique('hp')->where(function ($query) use ($request) {
                    return $query->where('id_brand', $request->id_brand);
                })
            ],
            'id_brand' => 'required|exists:brand_hp,id_brand',
            'id_jenis' => 'required|exists:jenis_hp,id_jenis',
        ], [
            'nama_hp.unique' => 'Smartphone dengan nama ini sudah ada untuk brand tersebut.'
        ]);

        DB::beginTransaction();
        try {
            $hp = Hp::create([
                'nama_hp' => $request->nama_hp,
                'id_brand' => $request->id_brand,
                'id_jenis' => $request->id_jenis,
                'tahun_rilis' => $request->tahun_rilis ?? date('Y'),
            ]);

            $nilai_kriteria = [
                1 => $request->harga,
                2 => $request->ram,
                3 => $request->penyimpanan,
                4 => $request->baterai,
                5 => $request->kamera,
                6 => $request->jenis_kamera,
            ];

            foreach ($nilai_kriteria as $id_kriteria => $nilai) {
                if ($nilai !== null && $nilai !== '') {
                    NilaiHp::create([
                        'id_hp' => $hp->id_hp,
                        'id_kriteria' => $id_kriteria,
                        'nilai' => $nilai
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.smartphone')->with('success', 'Data smartphone berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

     public function update(Request $request, $id)
    {
        // Validasi dengan cek duplikat, tapi abaikan ID HP yang sedang diedit
        $request->validate([
            'nama_hp' => [
                'required', 'string', 'max:100',
                Rule::unique('hp')->where(function ($query) use ($request) {
                    return $query->where('id_brand', $request->id_brand);
                })->ignore($id, 'id_hp')
            ],
            'id_brand' => 'required|exists:brand_hp,id_brand',
            'id_jenis' => 'required|exists:jenis_hp,id_jenis',
        ], [
            'nama_hp.unique' => 'Smartphone dengan nama ini sudah ada untuk brand tersebut.'
        ]);

        DB::beginTransaction();
        try {
            $hp = Hp::findOrFail($id);
            $hp->update([
                'nama_hp' => $request->nama_hp,
                'id_brand' => $request->id_brand,
                'id_jenis' => $request->id_jenis,
                'tahun_rilis' => $request->tahun_rilis ?? $hp->tahun_rilis,
            ]);

            $nilai_kriteria = [
                1 => $request->harga,
                2 => $request->ram,
                3 => $request->penyimpanan,
                4 => $request->baterai,
                5 => $request->kamera,
                6 => $request->jenis_kamera,
            ];

            foreach ($nilai_kriteria as $id_kriteria => $nilai) {
                if ($nilai !== null && $nilai !== '') {
                    // PERBAIKAN: Menggunakan DB::table()->updateOrInsert() 
                    // agar tidak error "Unknown column 'id'"
                    DB::table('nilai_hp')->updateOrInsert(
                        ['id_hp' => $hp->id_hp, 'id_kriteria' => $id_kriteria], // Syarat WHERE
                        ['nilai' => $nilai] // Data yang di-update/insert
                    );
                }
            }

            DB::commit();
            return redirect()->route('admin.smartphone')->with('success', 'Data smartphone berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $hp = Hp::findOrFail($id);
            NilaiHp::where('id_hp', $hp->id_hp)->delete();
            $hp->delete();
            
            DB::commit();
            return redirect()->route('admin.smartphone')->with('success', 'Data smartphone berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}