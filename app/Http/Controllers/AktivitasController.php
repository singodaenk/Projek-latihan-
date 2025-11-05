<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AktivitasController extends Controller
{
    private function getAktivitas() {
        return session('aktivitas', [
            ['id' => 1, 'nama' => 'Belajar Laravel', 'deskripsi' => 'Membuat MVC structure.', 'tanggal' => '2025-09-20', 'status' => 'Selesai'],
            ['id' => 2, 'nama' => 'Mengerjakan Proyek Portofolio', 'deskripsi' => 'Mengimplementasikan Blade layouts.', 'tanggal' => '2025-10-01', 'status' => 'Berjalan'],
        ]);
    }

    private function saveAktivitas($aktivitas) {
        session(['aktivitas' => $aktivitas]);
    }

    public function index() {
        return view('aktivitas', ['aktivitas' => $this->getAktivitas()]);
    }

    public function create() {
        return view('aktivitas_form', ['action' => 'Tambah']);
    }

    public function store(Request $request) {
        $aktivitas = $this->getAktivitas();
        $newId = count($aktivitas) > 0 ? max(array_column($aktivitas, 'id')) + 1 : 1;

        $aktivitas[] = [
            'id' => $newId,
            'nama' => $request->input('nama'),
            'deskripsi' => $request->input('deskripsi'),
            'tanggal' => $request->input('tanggal'),
            'status' => $request->input('status'),
        ];

        $this->saveAktivitas($aktivitas);
        return redirect()->route('aktivitas')->with('success', 'Aktivitas berhasil ditambahkan!');
    }

    public function edit($id) {
        $aktivitas = $this->getAktivitas();
        $item = array_filter($aktivitas, fn($a) => $a['id'] == $id);
        $item = array_shift($item);

        if (!$item) return redirect()->route('aktivitas')->with('error', 'Aktivitas tidak ditemukan!');
        return view('aktivitas_form', ['action' => 'Edit', 'item' => $item]);
    }

    public function update(Request $request, $id) {
        $aktivitas = $this->getAktivitas();
        foreach ($aktivitas as $key => $item) {
            if ($item['id'] == $id) {
                $aktivitas[$key]['nama'] = $request->input('nama');
                $aktivitas[$key]['deskripsi'] = $request->input('deskripsi');
                $aktivitas[$key]['tanggal'] = $request->input('tanggal');
                $aktivitas[$key]['status'] = $request->input('status');
                break;
            }
        }
        $this->saveAktivitas($aktivitas);
        return redirect()->route('aktivitas')->with('success', 'Aktivitas berhasil diperbarui!');
    }

    public function destroy($id) {
        $aktivitas = $this->getAktivitas();
        $aktivitas = array_filter($aktivitas, fn($item) => $item['id'] != $id);
        $this->saveAktivitas(array_values($aktivitas));
        return redirect()->route('aktivitas')->with('success', 'Aktivitas berhasil dihapus!');
    }
}
