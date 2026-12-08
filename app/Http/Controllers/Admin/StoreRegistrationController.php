<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StoreRegistrationController extends Controller
{
    // Menampilkan seluruh pendaftaran toko
    public function index()
    {
        $registrations = StoreRegistration::with('user')
            ->latest()
            ->get();

        return view('admin.registrations.index', compact('registrations'));
    }

    // Menampilkan detail pendaftaran toko
    public function show($id)
    {
        $registration = StoreRegistration::with('user')
            ->findOrFail($id);

        return view('admin.registrations.show', compact('registration'));
    }

    // Menyetujui pendaftaran toko
    public function approve($id)
    {
        $approved = DB::transaction(function () use ($id) {

            $registration = StoreRegistration::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($registration->status !== 'pending') {
                return false;
            }

            // Membuat slug toko yang unik
            $baseSlug = Str::slug($registration->store_name) ?: 'toko-dessert';
            $slug = $baseSlug;
            $number = 1;

            while (DB::table('stores')->where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $number;
                $number++;
            }

            // Membuat data toko secara otomatis
            DB::table('stores')->insert([
                'user_id' => $registration->user_id,
                'store_name' => $registration->store_name,
                'slug' => $slug,
                'description' => $registration->description,
                'owner_name' => $registration->owner_name,
                'phone' => $registration->phone,
                'address' => $registration->address,
                'status' => 'approved',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Memperbarui status pendaftaran
            $registration->update([
                'status' => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'admin_notes' => null,
            ]);

            return true;
        });

        if (!$approved) {
            return back()->with('error', 'Pendaftaran ini sudah pernah diproses.');
        }

        return redirect()
            ->route('admin.registrations.index')
            ->with('success', 'Pendaftaran toko berhasil disetujui dan data toko telah dibuat.');
    }

    // Menolak pendaftaran toko
    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'required|string',
        ], [
            'admin_notes.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $rejected = DB::transaction(function () use ($request, $id) {

            $registration = StoreRegistration::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($registration->status !== 'pending') {
                return false;
            }

            $registration->update([
                'status' => 'rejected',
                'admin_notes' => $request->admin_notes,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            return true;
        });

        if (!$rejected) {
            return back()->with('error', 'Pendaftaran ini sudah pernah diproses.');
        }

        return redirect()
            ->route('admin.registrations.index')
            ->with('success', 'Pendaftaran toko berhasil ditolak.');
    }
}
