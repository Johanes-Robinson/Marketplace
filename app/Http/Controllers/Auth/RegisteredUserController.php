<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Buyer;
use App\Models\Lecturer;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class RegisteredUserController extends Controller
{
    public function create(): Response
    {
        $faculties = DB::table('lecture_master')
            ->select('faculty')
            ->distinct()
            ->orderBy('faculty')
            ->pluck('faculty');

        return response()
            ->view('auth.register', compact('faculties'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Fri, 01 Jan 1990 00:00:00 GMT');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower((string) $request->email),
            'lecturer_id' => strtoupper((string) $request->lecturer_id),
        ]);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:seller,customer,lecturer'],
            'phone' => ['required', 'string', 'regex:/^[0-9]{10,15}$/'],
        ];
        $messages = [];

        if ($request->role == 'lecturer') {
            $rules['email'][] = 'regex:/^[^@\s]+@binus\.(ac\.id|edu)$/';
            $rules['lecturer_id'] = ['required', 'string', 'regex:/^D\d{4}$/', 'unique:users,custom_id'];
            $rules['faculty'] = ['required', 'string'];
            $messages['email.regex'] = 'Email dosen wajib menggunakan domain @binus.ac.id atau @binus.edu.';
        }

        $validated = $request->validate($rules, $messages);

        try {
            $user = DB::transaction(function () use ($validated) {
                $newCustomId = '';

                if ($validated['role'] != 'lecturer') {
                    $prefix = ($validated['role'] == 'seller') ? 'SL' : 'BY';
                    $lastUser = User::where('custom_id', 'LIKE', $prefix.'%')
                        ->orderBy('custom_id', 'desc')
                        ->first();

                    $number = $lastUser ? (int) substr($lastUser->custom_id, 2) + 1 : 1;
                    $newCustomId = $prefix.str_pad($number, 4, '0', STR_PAD_LEFT);
                } else {
                    $checkMaster = DB::table('lecture_master')
                        ->where('lecture_id', $validated['lecturer_id'])
                        ->first();

                    if (! $checkMaster) {
                        throw ValidationException::withMessages([
                            'lecturer_id' => 'Data Dosen tidak ditemukan di sistem CE BINUS.',
                        ]);
                    }

                    if (trim((string) $checkMaster->faculty) !== trim((string) $validated['faculty'])) {
                        throw ValidationException::withMessages([
                            'faculty' => 'Jurusan tidak sesuai dengan data dosen di sistem CE BINUS.',
                        ]);
                    }

                    $newCustomId = $validated['lecturer_id'];
                }

                $hashedPassword = Hash::make($validated['password']);

                $user = User::create([
                    'custom_id' => $newCustomId,
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => $hashedPassword,
                    'role' => $validated['role'],
                    'phoneNumber' => $validated['phone'],
                    'Faculty' => $validated['role'] == 'lecturer' ? $validated['faculty'] : null,
                ]);

                if ($validated['role'] == 'seller') {
                    Seller::create([
                        'SellerID' => $newCustomId,
                        'Username' => $validated['name'],
                        'Email' => $validated['email'],
                        'PhoneNumber' => $validated['phone'],
                        'Role' => $validated['role'],
                        'Certified' => 0,
                    ]);
                } elseif ($validated['role'] == 'customer') {
                    Buyer::create([
                        'BuyerID' => $newCustomId,
                        'Username' => $validated['name'],
                        'Email' => $validated['email'],
                        'PhoneNumber' => $validated['phone'],
                        'Role' => $validated['role'],
                    ]);
                } elseif ($validated['role'] == 'lecturer') {
                    Lecturer::create([
                        'LecturerID' => $newCustomId,
                        'Username' => $validated['name'],
                        'Email' => $validated['email'],
                        'PhoneNumber' => $validated['phone'],
                        'Faculty' => $validated['faculty'],
                    ]);
                }

                return $user;
            });

            event(new Registered($user));
            Auth::login($user);
            $request->session()->regenerate();
            $request->session()->save();

            return redirect(route('verification.notice', absolute: false));
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Registrasi pengguna gagal.', [
                'exception' => $e,
            ]);

            return back()
                ->withErrors(['msg' => 'Registrasi gagal. Silakan coba lagi atau hubungi administrator.'])
                ->withInput();
        }
    }
}
