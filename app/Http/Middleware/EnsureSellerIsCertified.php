<?php

namespace App\Http\Middleware;

use App\Support\TrainingProgress;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSellerIsCertified
{
    /**
     * Seller hanya boleh membuka toko setelah menyelesaikan pelatihan.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $sellerId = $request->user()?->custom_id;

        $isCertified = $sellerId && TrainingProgress::isComplete($sellerId);

        if (! $isCertified) {
            return redirect()
                ->route('seller.training.index')
                ->with('error', 'Daftar ke 10 pelatihan dan dapatkan status Certified sebelum membuka toko.');
        }

        return $next($request);
    }
}
