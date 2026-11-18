<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Firmware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FirmwareController extends Controller
{
    // 1. Upload firmware baru dari Dashboard Web Laravel
    public function store(Request $request)
    {
        $request->validate([
            'version' => 'required|string|max:50',
            'file' => [
                'required',
                'file',
                'max:10240', // Maksimum 10MB
                function ($attribute, $value, $fail) {
                    $ext = strtolower($value->getClientOriginalExtension());
                    if ($ext !== 'bin') {
                        $fail('File firmware harus berekstensi .bin');
                    }
                },
            ],
            'description' => 'nullable|string|max:500',
            'set_active' => 'nullable|boolean',
        ]);

        $file = $request->file('file');
        $bytes = $file->getSize();
        if ($bytes >= 1048576) {
            $formattedSize = number_format($bytes / 1048576, 2) . ' MB';
        } else {
            $formattedSize = number_format($bytes / 1024, 1) . ' KB';
        }

        // Simpan file .bin ke storage/app/public/firmwares
        $path = $file->store('firmwares', 'public');

        $setActive = $request->boolean('set_active') || Firmware::count() === 0;

        if ($setActive) {
            Firmware::where('is_active', true)->update(['is_active' => false]);
        }

        Firmware::create([
            'version' => trim($request->version),
            'file_path' => $path,
            'file_size' => $formattedSize,
            'description' => $request->description,
            'is_active' => $setActive,
        ]);

        return redirect()->to(route('admin.dashboard') . '?tab=pengaturan#firmware-section')
            ->with('success', "Firmware versi {$request->version} berhasil diunggah!");
    }

    // 2. Mengaktifkan versi firmware tertentu untuk update OTA
    public function setActive($id)
    {
        $firmware = Firmware::findOrFail($id);

        Firmware::where('is_active', true)->update(['is_active' => false]);
        $firmware->update(['is_active' => true]);

        return redirect()->to(route('admin.dashboard') . '?tab=pengaturan#firmware-section')
            ->with('success', "Firmware {$firmware->version} sekarang aktif untuk pembaruan OTA!");
    }

    // 3. Download file firmware .bin
    public function download($id)
    {
        $firmware = Firmware::findOrFail($id);

        if (!Storage::disk('public')->exists($firmware->file_path)) {
            return back()->with('error', 'File biner firmware tidak ditemukan di storage.');
        }

        $filename = 'SITANI-' . preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $firmware->version) . '.bin';
        return Storage::disk('public')->download($firmware->file_path, $filename);
    }

    // 4. Hapus firmware
    public function destroy($id)
    {
        $firmware = Firmware::findOrFail($id);

        if (Storage::disk('public')->exists($firmware->file_path)) {
            Storage::disk('public')->delete($firmware->file_path);
        }

        $firmware->delete();

        // Jika tidak ada firmware aktif, set yang terbaru jadi aktif
        if (!Firmware::where('is_active', true)->exists()) {
            $latest = Firmware::latest()->first();
            if ($latest) {
                $latest->update(['is_active' => true]);
            }
        }

        return redirect()->to(route('admin.dashboard') . '?tab=pengaturan#firmware-section')
            ->with('success', 'Firmware berhasil dihapus.');
    }

    // 5. Endpoint API untuk ESP32 mengecek versi terbaru (OTA Check)
    public function checkUpdate(Request $request)
    {
        $activeFirmware = Firmware::where('is_active', true)->latest()->first()
            ?? Firmware::latest()->first();

        if (!$activeFirmware) {
            return response()->json([
                'update' => false,
                'message' => 'Belum ada firmware yang tersedia di server.'
            ], 404);
        }

        $currentVersion = $request->query('version');
        $needsUpdate = true;

        if ($currentVersion && trim($currentVersion) === trim($activeFirmware->version)) {
            $needsUpdate = false;
        }

        return response()->json([
            'update' => $needsUpdate,
            'version' => $activeFirmware->version,
            'download_url' => asset('storage/' . $activeFirmware->file_path),
            'file_size' => $activeFirmware->file_size,
            'description' => $activeFirmware->description,
            'published_at' => $activeFirmware->created_at->format('Y-m-d H:i:s'),
        ]);
    }
}
