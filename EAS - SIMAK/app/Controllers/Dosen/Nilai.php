<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\NilaiModel;

class Nilai extends BaseController
{
    use DataDosen;

    /** POST dosen/nilai/simpan : menambah nilai baru atau memperbarui yang sudah ada */
    public function simpan()
    {
        $kelasId = (int) $this->request->getPost('kelas_id');
        $this->kelasSaya($kelasId); // cegah input ke kelas dosen lain

        $rules = $this->aturanNilai() + [
            'mahasiswa_id' => [
                'label'  => 'Mahasiswa',
                'rules'  => 'required|is_natural_no_zero|is_not_unique[mahasiswa.id]',
                'errors' => [
                    'required'           => '{field} wajib dipilih.',
                    'is_natural_no_zero' => '{field} tidak valid.',
                    'is_not_unique'      => '{field} tidak ditemukan.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $mhsId = (int) $this->request->getPost('mahasiswa_id');
        $angka = (float) $this->request->getPost('nilai_angka');
        $data  = [
            'mahasiswa_id' => $mhsId,
            'kelas_id'     => $kelasId,
            'nilai_angka'  => $angka,
            'nilai_huruf'  => NilaiModel::konversiHuruf($angka),
        ];

        $model = new NilaiModel();
        $lama  = $model->where(['mahasiswa_id' => $mhsId, 'kelas_id' => $kelasId])->first();
        if ($lama) {
            $data['id'] = $lama['id'];
        }
        $model->save($data);

        return redirect()->to(site_url("dosen/kelas/{$kelasId}"))->with('success', 'Nilai berhasil disimpan.');
    }

    private function aturanNilai(): array
    {
        return [
            'nilai_angka' => [
                'label'  => 'Nilai angka',
                'rules'  => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
                'errors' => [
                    'required'              => '{field} wajib diisi.',
                    'numeric'               => '{field} harus berupa angka.',
                    'greater_than_equal_to' => '{field} minimal 0.',
                    'less_than_equal_to'    => '{field} maksimal 100.',
                ],
            ],
        ];
    }
}
