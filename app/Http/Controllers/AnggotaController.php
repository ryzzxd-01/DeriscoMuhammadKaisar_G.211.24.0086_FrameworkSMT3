<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota_m;

class AnggotaController extends Controller
{
    var $data;

    public function __construct()
    {
        $this->data['opt_progdi'] = [
            ''   => '- Pilih salah satu -',
            'TI' => 'Teknik Informatika',
            'SI' => 'Sistem Informasi',
            'IK' => 'Ilmu Komunikasi',
        ];
    }

    // List anggota
    public function index()
    {
        $data = [
            'query'     => Anggota_m::paginate(5),
            'optprogdi' => $this->data['opt_progdi'],
        ];

        return view('anggota.list', $data);
    }

    // Form tambah
    public function add()
    {
        $data = [
            'is_update' => 0,
            'optprogdi' => $this->data['opt_progdi'],
        ];

        return view('anggota.add', $data);
    }

    // Simpan / update
    public function save(Anggota_m $anggota, Request $request)
    {
        $validated = $request->validate([
            'nim'    => 'required|max:20',
            'nama'   => 'required|max:100',
            'progdi' => 'required',
        ]);

        $data['nim']    = $request->input('nim');
        $data['nama']   = $request->input('nama');
        $data['progdi'] = $request->input('progdi');
        $is_update      = $request->input('is_update');

        if ($is_update == 0) {
            // insert
            if ($anggota->insert_record($data)) {
                return redirect('anggota');
            }
        } else {
            // update
            $id = $request->input('id');
            if ($anggota->update_by_id($data, $id)) {
                return redirect('anggota');
            }
        }
    }

    // Form edit
    public function edit($id, Anggota_m $anggota)
    {
        $data = [
            'query'     => $anggota->get_records($id)->first(),
            'is_update' => 1,
            'optprogdi' => $this->data['opt_progdi'],
        ];

        return view('anggota.edit', $data);
    }

    // Hapus
    public function delete($id, Anggota_m $anggota)
    {
        if ($anggota->delete_by_id($id)) {
            return redirect('anggota');
        }
    }
}
