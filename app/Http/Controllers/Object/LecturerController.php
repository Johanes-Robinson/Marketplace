<?php

namespace App\Http\Controllers\Object;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Support\Notifier;
use App\Support\TrainingProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LecturerController extends Controller
{
    public function index()
    {
        $lecturerId = Auth::user()->custom_id;

        $trainings = DB::table('trainings')
            ->where('LecturerID', $lecturerId)
            ->orderByDesc('Schedule')
            ->get()
            ->map(fn ($training) => (object) [
                'id' => $training->TrainingID,
                'judul' => $training->Topic,
                'fakultas' => $training->Faculty,
                'tempat' => $training->Locations,
                'waktu' => $training->Schedule,
                'deskripsi' => $training->Description,
                'session_status' => $training->session_status,
                'bobot' => 10,
                'participant_count' => DB::table('registers')->where('TrainingID', $training->TrainingID)->count(),
            ]);

        $trainingIds = $trainings->pluck('id');
        $total_participants = DB::table('registers')
            ->whereIn('TrainingID', $trainingIds)
            ->count();

        $sellers = DB::table('sellers')
            ->select('SellerID as id', 'Username as name', 'PhoneNumber as phone', 'Certified')
            ->orderBy('Username')
            ->get()
            ->map(function ($seller) {
                $joinedCount = TrainingProgress::completedModules($seller->id);
                $seller->progress = TrainingProgress::percentage($joinedCount);
                $seller->Certified = $seller->progress >= 100;

                return $seller;
            });

        $certificates_issued = $sellers->where('Certified', true)->count();

        $user = Auth::user();
        $chatUnread = Conversation::unreadCountForUser($lecturerId);

        return view('Dashboard.lecturer_dashboard', compact(
            'user',
            'trainings',
            'total_participants',
            'certificates_issued',
            'sellers',
            'chatUnread'
        ));
    }

    public function profile()
    {
        $lecturer = DB::table('lecturers')->where('LecturerID', Auth::user()->custom_id)->first();

        return view('User_Profile.lecturer_profile', compact('lecturer'));
    }

    public function editProfile()
    {
        $lecturer = DB::table('lecturers')->where('LecturerID', Auth::user()->custom_id)->first();

        return view('Profile_Editor.lecturer_edit', compact('lecturer'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->merge(['email' => strtolower((string) $request->email)]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->custom_id, 'custom_id')],
            'phoneNumber' => ['nullable', 'string', 'max:20'],
            'Faculty' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($user, $validated) {
            $user->forceFill([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phoneNumber' => $validated['phoneNumber'],
                'Faculty' => $validated['Faculty'],
            ]);

            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            $user->save();

            DB::table('lecturers')
                ->where('LecturerID', $user->custom_id)
                ->update([
                    'Username' => $validated['name'],
                    'Email' => $validated['email'],
                    'PhoneNumber' => $validated['phoneNumber'],
                    'Faculty' => $validated['Faculty'],
                    'updated_at' => now(),
                ]);
        });

        return redirect()->route('lecturer.profile')->with('success', 'Profil dosen berhasil diperbarui.');
    }

    public function storeTraining(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:50'],
            'fakultas' => ['required', 'string', 'max:255'],
            'tempat' => ['nullable', 'string', 'max:50'],
            'waktu' => ['required', 'date'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $lastTraining = DB::table('trainings')->orderBy('TrainingID', 'desc')->first();
        $number = $lastTraining ? (int) substr($lastTraining->TrainingID, 2) + 1 : 1;
        $trainingId = 'TR'.str_pad($number, 4, '0', STR_PAD_LEFT);

        DB::table('trainings')->insert([
            'TrainingID' => $trainingId,
            'LecturerID' => Auth::user()->custom_id,
            'Topic' => $validated['judul'],
            'Faculty' => $validated['fakultas'],
            'Locations' => $validated['tempat'],
            'Schedule' => $validated['waktu'],
            'Description' => $validated['deskripsi'],
        ]);

        foreach (DB::table('sellers')->pluck('SellerID') as $sellerId) {
            Notifier::send(
                (string) $sellerId,
                'Pelatihan Baru',
                'Modul pelatihan baru: "'.$validated['judul'].'". Yuk daftar sekarang!',
                route('seller.training.index'),
                'App\\Notifications\\TrainingCreated'
            );
        }

        return redirect()->route('lecturer.dashboard')->with('success', 'Modul pelatihan berhasil dibuat.');
    }

    public function editTraining(string $trainingId)
    {
        $training = DB::table('trainings')
            ->where('TrainingID', $trainingId)
            ->where('LecturerID', Auth::user()->custom_id)
            ->firstOrFail();

        $participantRows = DB::table('registers')
            ->join('sellers', 'registers.SellerID', '=', 'sellers.SellerID')
            ->join('users', 'users.custom_id', '=', 'sellers.SellerID')
            ->where('registers.TrainingID', $trainingId)
            ->select(
                'sellers.SellerID as id',
                'users.name',
                'users.email',
                'users.phoneNumber',
                'users.profile_photo',
                'sellers.Certified',
                'registers.attendance_status',
                'registers.marked_at',
                DB::raw('(SELECT Shopname FROM shops WHERE shops.SellerID = sellers.SellerID ORDER BY ShopID LIMIT 1) as shop_name')
            )
            ->orderBy('users.name')
            ->get();

        $trainingCounts = TrainingProgress::completedModulesForSellers(
            $participantRows->pluck('id')->all()
        );

        $participants = $participantRows->map(function ($participant) use ($trainingCounts) {
            $participant->joined_modules = (int) ($trainingCounts[$participant->id] ?? 0);
            $participant->progress = TrainingProgress::percentage($participant->joined_modules);
            $participant->is_certified = $participant->progress >= 100;

            return $participant;
        });

        $participantCount = $participants->count();
        $certifiedCount = $participants->where('is_certified', true)->count();
        $presentCount = $participants->where('attendance_status', 'present')->count();
        $absentCount = $participants->where('attendance_status', 'absent')->count();
        $unmarkedCount = $participants->whereNull('attendance_status')->count();

        return view('Lecturer_case.edit_training', compact(
            'training',
            'participants',
            'participantCount',
            'certifiedCount',
            'presentCount',
            'absentCount',
            'unmarkedCount'
        ));
    }

    public function markAttendance(Request $request, string $trainingId, string $sellerId)
    {
        $training = DB::table('trainings')
            ->where('TrainingID', $trainingId)
            ->where('LecturerID', Auth::user()->custom_id)
            ->firstOrFail();

        if ($training->session_status === 'closed') {
            return back()->with('error', 'Sesi sudah ditutup. Absensi tidak dapat diubah lagi.');
        }

        $validated = $request->validate([
            'attendance_status' => ['required', Rule::in(['present', 'absent'])],
        ]);

        $registration = DB::table('registers')
            ->where('TrainingID', $trainingId)
            ->where('SellerID', $sellerId)
            ->first();

        abort_unless($registration, 404, 'Peserta tidak terdaftar pada pelatihan ini.');

        $isPresent = $validated['attendance_status'] === 'present';

        DB::table('registers')
            ->where('TrainingID', $trainingId)
            ->where('SellerID', $sellerId)
            ->update([
                'attendance_status' => $validated['attendance_status'],
                'attended_at' => $isPresent ? now() : null,
                'marked_by' => Auth::user()->custom_id,
                'marked_at' => now(),
            ]);

        return back()->with(
            'success',
            $isPresent
                ? 'Peserta ditandai hadir. Progres dihitung setelah sesi ditutup.'
                : 'Peserta ditandai tidak hadir. Modul ini tidak akan menambah progres.'
        );
    }

    public function closeTraining(string $trainingId)
    {
        $training = DB::table('trainings')
            ->where('TrainingID', $trainingId)
            ->where('LecturerID', Auth::user()->custom_id)
            ->firstOrFail();

        if ($training->session_status === 'closed') {
            return back()->with('error', 'Sesi pelatihan ini sudah ditutup.');
        }

        $registrations = DB::table('registers')
            ->where('TrainingID', $trainingId)
            ->get();

        $unmarkedCount = $registrations->whereNull('attendance_status')->count();

        if ($unmarkedCount > 0) {
            return back()->with(
                'error',
                'Masih ada '.$unmarkedCount.' peserta yang belum diabsen. Lengkapi absensi sebelum menutup sesi.'
            );
        }

        DB::transaction(function () use ($trainingId, $registrations) {
            DB::table('trainings')
                ->where('TrainingID', $trainingId)
                ->update([
                    'session_status' => 'closed',
                    'closed_at' => now(),
                ]);

            $previousStatuses = DB::table('sellers')
                ->whereIn('SellerID', $registrations->pluck('SellerID'))
                ->pluck('Certified', 'SellerID');

            foreach ($registrations->pluck('SellerID')->unique() as $sellerId) {
                $isNowCertified = TrainingProgress::syncCertification((string) $sellerId);
                $wasCertified = (bool) ($previousStatuses[$sellerId] ?? false);

                if ($isNowCertified && ! $wasCertified) {
                    Notifier::send(
                        (string) $sellerId,
                        'Selamat, Kamu Certified!',
                        'Kamu sudah menghadiri 10 pelatihan yang telah ditutup dosen. Status Certified sekarang aktif.',
                        route('seller.dashboard'),
                        'App\\Notifications\\SellerCertified'
                    );
                }
            }
        });

        return back()->with('success', 'Sesi pelatihan ditutup. Progres peserta yang hadir sudah diperbarui.');
    }

    public function updateTraining(Request $request, string $trainingId)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:50'],
            'fakultas' => ['required', 'string', 'max:255'],
            'tempat' => ['nullable', 'string', 'max:50'],
            'waktu' => ['required', 'date'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        DB::table('trainings')
            ->where('TrainingID', $trainingId)
            ->where('LecturerID', Auth::user()->custom_id)
            ->update([
                'Topic' => $validated['judul'],
                'Faculty' => $validated['fakultas'],
                'Locations' => $validated['tempat'],
                'Schedule' => $validated['waktu'],
                'Description' => $validated['deskripsi'],
            ]);

        return redirect()->route('lecturer.dashboard')->with('success', 'Modul pelatihan berhasil diperbarui.');
    }

    public function downloadCertificate(string $sellerId)
    {
        if (! TrainingProgress::isComplete($sellerId)) {
            abort(404, 'Sertifikat belum dapat diunduh sebelum progres pelatihan mencapai 100%.');
        }

        $seller = DB::table('sellers')->where('SellerID', $sellerId)->first();

        if (! $seller || empty($seller->CertificatePath) || ! Storage::disk('public')->exists($seller->CertificatePath)) {
            abort(404, 'Sertifikat tidak ditemukan.');
        }

        return response()->download(
            Storage::disk('public')->path($seller->CertificatePath),
            'sertifikat_'.$sellerId.'.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }

    public function uploadCertificate(Request $request, string $sellerId)
    {
        $request->validate([
            'certificate' => ['required', 'mimes:pdf', 'max:2048'],
        ]);

        $completedModules = TrainingProgress::completedModules($sellerId);

        if ($completedModules < TrainingProgress::REQUIRED_MODULES) {
            return back()->with(
                'error',
                'Sertifikat hanya dapat diterbitkan setelah progres pelatihan mencapai 100%. '
                    .'Seller baru menyelesaikan '.$completedModules.' dari '
                    .TrainingProgress::REQUIRED_MODULES.' modul.'
            );
        }

        $file = $request->file('certificate');
        $fileName = 'cert_'.$sellerId.'_'.time().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs('certificates', $fileName, 'public');

        TrainingProgress::syncCertification($sellerId);

        DB::table('sellers')
            ->where('SellerID', $sellerId)
            ->update([
                'CertificatePath' => $path,
                'updated_at' => now(),
            ]);

        Notifier::send(
            $sellerId,
            'Sertifikat Terbit',
            'Selamat! Sertifikat kelulusan pelatihanmu sudah diterbitkan. Kamu sekarang bisa membuka toko.',
            route('seller.dashboard'),
            'App\\Notifications\\CertificateIssued'
        );

        return redirect()->route('lecturer.dashboard')->with('success', 'Sertifikat seller berhasil diproses.');
    }
}
