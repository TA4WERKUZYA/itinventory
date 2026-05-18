<?php

namespace App\Http\Controllers;

use App\Models\Hardware;
use App\Models\Office;
use App\Services\QrCodeService;
use Illuminate\Http\Request;

class HardwareQrController extends Controller
{
    public function show(Office $office, Hardware $hardware)
    {
        // Ensure hardware belongs to this office
        if ($hardware->office_id !== $office->id) {
            abort(404);
        }

        $qrUrl = url('/qr/' . $hardware->id);
        $qrSvg = QrCodeService::generate($qrUrl, 250);

        return view('hardware.qr-view', compact('hardware', 'qrSvg', 'qrUrl'));
    }

    public function redirect(int $hardwareId)
    {
        // Find hardware in any office - will use correct tenant connection
        // Try each accessible office until we find it
        $user = auth()->user();
        $offices = $user->isAdmin()
            ? Office::where('is_active', true)->get()
            : $user->offices()->where('is_active', true)->get();

        foreach ($offices as $office) {
            try {
                $hardware = Hardware::on('tenant')->where('office_id', $office->id)->find($hardwareId);
                if ($hardware) {
                    return redirect()->route('office.hardware', $office);
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        // Fallback - just redirect to dashboard
        return redirect()->route('dashboard');
    }
}
