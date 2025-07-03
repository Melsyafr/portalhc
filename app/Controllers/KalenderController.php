<?php

namespace App\Controllers;

use App\Models\KalenderModel;
use PhpOffice\PhpSpreadsheet\IOFactory;

class KalenderController extends BaseController
{
    protected $kalenderModel;

    public function __construct()
    {
        $this->kalenderModel = new KalenderModel();
    }

   public function index()
{
    $tahun = $this->request->getGet('tahun') ?? date('Y'); // Default ke tahun saat ini
    $data['fharilibur'] = $this->kalenderModel
        ->where('YEAR(TANGGAL)', $tahun)
        ->orderBy('TANGGAL', 'ASC')
        ->findAll();
    $data['tahun'] = $tahun;
    return view('fharilibur', $data);
}

    public function search()
    {
        $startDate = $this->request->getGet('startDate');
        $endDate = $this->request->getGet('endDate');

        $data['fharilibur'] = $this->kalenderModel
            ->where('TANGGAL >=', $startDate)
            ->where('TANGGAL <=', $endDate)
            ->orderBy('TANGGAL', 'ASC')
            ->findAll();

        return view('fharilibur', $data);
    }

    public function uploadExcel()
    {
         log_message('debug', 'Fungsi uploadExcel dimulai.');
    log_message('debug', 'Isi $_FILES: ' . json_encode($_FILES)); // <-- TAMBAHKAN INI
    $file = $this->request->getFile('excel_file');
        $file = $this->request->getFile('excel_file');
        if (!$file || !$file->isValid()) {
            session()->setFlashdata('error', 'File tidak valid.');
            return redirect()->back();
        }

        $allowedExtensions = ['xls', 'xlsx'];
        $fileExtension = strtolower($file->getClientExtension());
        if (!in_array($fileExtension, $allowedExtensions)) {
            session()->setFlashdata('error', 'Format file tidak didukung.');
            return redirect()->back();
        }

        try {
            $spreadsheet = IOFactory::load($file->getTempName());
            $sheet = $spreadsheet->getActiveSheet();

            $successCount = 0;
            $skippedCount = 0;

            foreach ($sheet->getRowIterator(2) as $row) {
                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(false);

                $rowData = [];
                foreach ($cellIterator as $cell) {
                    $rowData[] = $cell->getValue();
                }

                if (count($rowData) < 3 || empty($rowData[0]) || empty($rowData[1]) || empty($rowData[2])) {
                    log_message('error', 'Baris tidak lengkap: ' . json_encode($rowData));
                    $skippedCount++;
                    continue;
                }

                $tanggalValue = $rowData[0];
                $tanggal = null;

                if (is_numeric($tanggalValue)) {
                    $tanggal = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($tanggalValue)->format('Y-m-d');
                } else {
                    try {
                        if (preg_match('/^\d{1,2} \d{2} \d{4}$/', $tanggalValue)) {
                            $tanggalObj = \DateTime::createFromFormat('j m Y', $tanggalValue);
                        } else {
                            $tanggalObj = new \DateTime($tanggalValue);
                        }
                        $tanggal = $tanggalObj ? $tanggalObj->format('Y-m-d') : null;
                    } catch (\Exception $e) {
                        $tanggal = null;
                    }
                }

                if (!$tanggal || $tanggal === '1970-01-01') {
                    log_message('error', "Tanggal tidak valid: " . json_encode($rowData));
                    $skippedCount++;
                    continue;
                }

                $sts = trim($rowData[1]);
                if (!in_array($sts, ['K', 'R', '*'])) {
                    log_message('error', "STS_LIBUR tidak valid: $sts");
                    $skippedCount++;
                    continue;
                }

                $data = [
                    'KETERANGAN' => $rowData[2],
                    'STS_LIBUR' => $sts,
                    'MK' => isset($rowData[3]) && !empty($rowData[3]) ? $rowData[3] : 'KOSONG'
                ];

                $existing = $this->kalenderModel->where('TANGGAL', $tanggal)->first();

                if ($existing) {
                    $result = $this->kalenderModel->update($tanggal, $data);
                    if (!$result) {
                        log_message('error', "Gagal update data: $tanggal");
                        $skippedCount++;
                        continue;
                    }
                } else {
                    $data['TANGGAL'] = $tanggal;
                    $result = $this->kalenderModel->insert($data);
                    if (!$result) {
                        log_message('error', "Gagal insert data: $tanggal");
                        $skippedCount++;
                        continue;
                    }
                }

                $successCount++;
            }

            log_message('info', "$successCount baris berhasil, $skippedCount dilewati.");

            if ($successCount > 0) {
                session()->setFlashdata('success', 'Kalender berhasil di-upload.');
            } else {
                session()->setFlashdata('error', 'Tidak ada data valid untuk disimpan.');
            }

        } catch (\Exception $e) {
            log_message('error', 'Upload error: ' . $e->getMessage());
            session()->setFlashdata('error', 'Gagal memproses file Excel.');
        }

        return redirect()->back();
    }

    public function edit($tanggal)
    {
        $data['fharilibur'] = $this->kalenderModel->find($tanggal);
        return view('edit_fharilibur', $data);
    }

    public function update($tanggal)
    {
        $newTanggal = $this->request->getPost('TANGGAL');

        $date = \DateTime::createFromFormat('Y-m-d', $newTanggal);
        if ($date && $date->format('Y-m-d') === $newTanggal) {
            $data = [
                'TANGGAL' => $newTanggal,
                'STS_LIBUR' => $this->request->getPost('STS_LIBUR'),
                'KETERANGAN' => $this->request->getPost('KETERANGAN')
            ];

            $result = $this->kalenderModel->update($tanggal, $data);

            if ($result) {
                return redirect()->to(base_url('fharilibur'))->with('success', 'Data berhasil diperbarui');
            } else {
                return redirect()->back()->with('error', 'Gagal memperbarui data');
            }
        } else {
            return redirect()->back()->with('error', 'Tanggal tidak valid');
        }
    }
    public function testLog()
{
    log_message('debug', 'Ini adalah pesan tes log dari testLog()');
    echo "Cek log Anda.";
}
}
