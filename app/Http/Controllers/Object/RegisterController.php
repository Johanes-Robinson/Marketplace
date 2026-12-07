<?php

namespace App\Http\Controllers\Object;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function enroll(Request $request, $trainingId)
{
    $sellerId = Auth::user()->custom_id;

   
    $alreadyJoined = DB::table('registers')
        ->where('TrainingID', $trainingId)
        ->where('SellerID', $sellerId)
        ->exists();

    if ($alreadyJoined) {
        return back()->with('error', 'sudah terdaftar!');
    }


    DB::table('registers')->insert([
        'TrainingID' => $trainingId,
        'SellerID'   => $sellerId,
    ]);

    return back()->with('success', 'Berhasil join! Pantau jadwal PkM-nya ya.');
}

}
