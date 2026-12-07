<?php

namespace App\Http\Controllers\Object;

use App\Http\Controllers\Controller;
use App\Support\Notifier;
use App\Support\TrainingProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TrainingController extends Controller
{
    public function index()
    {
        $sellerId = Auth::user()->custom_id;

        $allTrainings = DB::table('trainings')
            ->join('lecturers', 'trainings.LecturerID', '=', 'lecturers.LecturerID')
            ->select(
                'trainings.TrainingID',
                'trainings.Topic',
                'trainings.Locations',
                'trainings.Schedule',
                'trainings.session_status',
                'lecturers.Username as dosen_name'
            )
            ->orderBy('trainings.Schedule')
            ->get();

        $registrations = DB::table('registers')
            ->where('SellerID', $sellerId)
            ->get()
            ->keyBy('TrainingID');

        $trainings = $allTrainings->map(function ($item) use ($registrations) {
            $registration = $registrations->get($item->TrainingID);

            return [
                'id' => $item->TrainingID,
                'nama' => $item->Topic,
                'dosen' => $item->dosen_name,
                'tempat' => $item->Locations,
                'waktu' => $item->Schedule,
                'session_status' => $item->session_status,
                'is_joined' => $registration !== null,
                'attendance_status' => $registration?->attendance_status,
                'counted' => $registration?->attendance_status === 'present'
                    && $item->session_status === 'closed',
            ];
        });

        TrainingProgress::syncCertification($sellerId);
        $progress = TrainingProgress::percentage(TrainingProgress::completedModules($sellerId));

        $certificateAvailable = DB::table('sellers')
            ->where('SellerID', $sellerId)
            ->whereNotNull('CertificatePath')
            ->exists();

        return view('Seller_case.training_center', compact('trainings', 'progress', 'certificateAvailable'));
    }

    public function show(string $trainingId)
    {
        $sellerId = Auth::user()->custom_id;

        $training = DB::table('trainings')
            ->join('lecturers', 'trainings.LecturerID', '=', 'lecturers.LecturerID')
            ->where('trainings.TrainingID', $trainingId)
            ->select(
                'trainings.TrainingID as id',
                'trainings.Topic as judul',
                'trainings.Faculty as fakultas',
                'trainings.Locations as tempat',
                'trainings.Schedule as waktu',
                'trainings.session_status',
                'trainings.Description as deskripsi',
                'trainings.LecturerID as lecturer_id',
                'lecturers.Username as nama_dosen',
                'lecturers.Email as email_dosen'
            )
            ->firstOrFail();

        $registration = DB::table('registers')
            ->where('TrainingID', $trainingId)
            ->where('SellerID', $sellerId)
            ->first();
        $user_already_joined = $registration !== null;

        return view('Seller_case.training_description', compact('training', 'user_already_joined', 'registration'));
    }

    public function enroll(string $trainingId)
    {
        $sellerId = Auth::user()->custom_id;
        $training = DB::table('trainings')->where('TrainingID', $trainingId)->firstOrFail();

        if ($training->session_status === 'closed') {
            return back()->with('error', 'Sesi pelatihan ini sudah ditutup dan tidak menerima peserta baru.');
        }

        $exists = DB::table('registers')
            ->where('TrainingID', $trainingId)
            ->where('SellerID', $sellerId)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Kamu sudah terdaftar di modul ini.');
        }

        DB::table('registers')->insert([
            'TrainingID' => $trainingId,
            'SellerID' => $sellerId,
        ]);

        Notifier::send(
            (string) $training->LecturerID,
            'Peserta Baru',
            Auth::user()->name.' mendaftar pada pelatihan "'.$training->Topic.'".',
            route('lecturer.training.edit', $trainingId),
            'App\\Notifications\\TrainingEnrolled'
        );

        return back()->with('success', 'Berhasil mendaftar. Kehadiran akan dicatat oleh dosen.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'fakultas' => ['required', 'string', 'max:255'],
            'tempat' => ['required', 'string', 'max:255'],
            'waktu' => ['required', 'date'],
            'deskripsi' => ['required', 'string'],
        ]);

        $lastTraining = DB::table('trainings')->orderBy('TrainingID', 'desc')->first();
        $number = $lastTraining ? (int) substr($lastTraining->TrainingID, 2) + 1 : 1;

        DB::table('trainings')->insert([
            'TrainingID' => 'TR'.str_pad($number, 4, '0', STR_PAD_LEFT),
            'Topic' => $validated['judul'],
            'Faculty' => $validated['fakultas'],
            'Locations' => $validated['tempat'],
            'Schedule' => $validated['waktu'],
            'Description' => $validated['deskripsi'],
            'LecturerID' => Auth::user()->custom_id,
        ]);

        return back()->with('success', 'Modul PkM berhasil dibuat.');
    }

    public function uploadCertificate(Request $request, $sellerId)
    {
        $request->validate([
            'certificate' => ['required', 'mimes:pdf', 'max:2048'],
        ]);

        if (! TrainingProgress::isComplete($sellerId)) {
            return back()->with('error', 'Sertifikat hanya dapat diterbitkan setelah progres pelatihan mencapai 100%.');
        }

        $file = $request->file('certificate');
        $fileName = 'cert_'.$sellerId.'_'.time().'.'.$file->getClientOriginalExtension();
        $file->storeAs('certificates', $fileName, 'public');

        DB::table('sellers')
            ->where('SellerID', $sellerId)
            ->update(['Certified' => 1, 'updated_at' => now()]);

        return back()->with('success', 'Sertifikat berhasil diupload.');
    }
}
