<?php

namespace App\Http\Controllers\Object;

use App\Http\Controllers\Controller;
use App\Models\SellerDailyTarget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Pengaturan target harian penjual.
 */
class SellerTargetController extends Controller
{
    public function update(Request $request)
    {
        $sellerId = Auth::user()->custom_id;

        $validated = $request->validate([
            'type' => ['required', Rule::in(array_keys(SellerDailyTarget::TYPES))],
            'target_value' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'reminder_enabled' => ['nullable', 'boolean'],
        ]);

        SellerDailyTarget::updateOrCreate(
            ['seller_id' => $sellerId],
            [
                'type' => $validated['type'],
                'target_value' => $validated['target_value'],
                'reminder_enabled' => $request->boolean('reminder_enabled'),
            ]
        );

        return redirect()
            ->route('seller.dashboard')
            ->with('success', 'Target harian berhasil disimpan.');
    }

    public function destroy()
    {
        SellerDailyTarget::where('seller_id', Auth::user()->custom_id)->delete();

        return redirect()
            ->route('seller.dashboard')
            ->with('success', 'Target harian dimatikan.');
    }
}
