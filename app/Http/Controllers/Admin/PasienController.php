<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ExcelExportService;
use App\Services\PdfExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = User::where('role', 'pasien')->with('poli')->get();
        return view('admin.pasien.index', compact('pasiens'));
    }

    public function create()
    {
        return view('admin.pasien.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_ktp' => 'required|string|max:16|unique:users,no_ktp',
            'no_hp' => 'required|string|max:15',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_ktp' => $request->no_ktp,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pasien',
        ]);

        return redirect()->route('pasien.index')->with('message', 'Data Pasien berhasil di Tambah>')->with('type', 'success');
    }

    public function edit(User $pasien)
    {
        return view('admin.pasien.edit', compact('pasien'));
    }

    public function update(Request $request, User $pasien)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_ktp' => 'required|string|max:16|unique:users,no_ktp,' . $pasien->id,
            'no_hp' => 'required|string|max:15',
            'email' => 'required|string|email|unique:users,email,' . $pasien->id,
            'password' => 'required|string|min:6',
        ]);

        $updateData = [
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_ktp' => $request->no_ktp,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $pasien->password = Hash::make($request->password);
        }

        $pasien->update($updateData);

        return redirect()
            ->route('pasien.index')
            ->with('message', 'Data Pasien berhasil di Ubah>')
            ->with('type', 'success');
    }

    public function destroy(User $pasien)
    {
        $pasien->delete();
        return redirect()
            ->route('pasien.index')
            ->with('message', 'Data Pasien berhasil dihapus')
            ->with('type', 'success');
    }

    public function export()
    {
        [$headers, $rows] = $this->exportPayload();

        return ExcelExportService::download('data_pasien_' . date('Ymd_His'), $headers, $rows);
    }

    public function exportPdf()
    {
        [$headers, $rows] = $this->exportPayload();

        return PdfExportService::download(
            'data_pasien_' . date('Ymd_His'),
            'Laporan Data Pasien Poliklinik',
            $headers,
            $rows,
            'landscape'
        );
    }

    /**
     * Build shared tabular headers and rows for patient exports.
     *
     * @return array{0: array<int, string>, 1: array<int, array<int, mixed>>}
     */
    private function exportPayload(): array
    {
        $pasiens = User::where('role', 'pasien')->get();

        $headers = ['No', 'Nama Pasien', 'No. RM', 'Alamat', 'No. KTP', 'No. HP', 'Email'];
        $rows = $pasiens->map(fn ($p, $i) => [
            $i + 1,
            $p->nama,
            $p->no_rm ?? '-',
            $p->alamat ?? '-',
            $p->no_ktp ?? '-',
            $p->no_hp ?? '-',
            $p->email,
        ])->all();

        return [$headers, $rows];
    }
}
