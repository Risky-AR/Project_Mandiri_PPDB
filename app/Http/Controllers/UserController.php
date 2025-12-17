<?php

namespace App\Http\Controllers;

use App\Models\Ppdb;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function dashboard()
    {
        $ppdb = Ppdb::where('user_id', auth()->id())->first();
        return view('user.dashboard', compact('ppdb'));
    }

    public function create()
    {
        // Cek apakah sudah mendaftar
        if (Ppdb::where('user_id', auth()->id())->exists()) {
            return redirect()->route('user.dashboard')
                ->with('info', 'Anda sudah mengisi formulir pendaftaran.');
        }

        return view('user.ppdb.create');
    }

    public function store(Request $request)
    {
        Log::info('=== START FORM SUBMISSION ===');
        Log::info('User ID: ' . auth()->id());
        Log::info('All Request Data:', $request->all());

        // Cek apakah sudah mendaftar
        if (Ppdb::where('user_id', auth()->id())->exists()) {
            Log::warning('User already has PPDB data');
            return redirect()->route('user.dashboard')
                ->with('error', 'Anda sudah mengisi formulir pendaftaran.');
        }

        try {


            $validated = $request->validate([
                'nama_lengkap' => 'required|string|max:255',
                'nik' => 'required|string|size:16|unique:ppdb',
                'tempat_lahir' => 'required|string|max:100',
                'tanggal_lahir' => 'required|date|before:today',
                'jenis_kelamin' => 'required|in:L,P',
                'agama' => 'required|string|max:50',
                'alamat' => 'required|string',
                'telepon' => 'required|string|max:15|regex:/^[0-9]+$/',
                'email' => 'required|email|unique:ppdb',

                'sekolah_asal' => 'required|string|max:255',
                'alamat_sekolah' => 'required|string',
                'tahun_lulus' => 'required|integer|min:2000|max:' . date('Y'),
                'nilai_raport' => 'required|numeric|min:0|max:100|regex:/^\d+(\.\d{1,2})?$/',

                'jurusan' => 'required|in:' . implode(',', [
                    'Pengembangan Perangkat Lunak dan Gim',
                    'Teknik Jaringan dan Komputer',
                    'Desain Komunikasi Visual',
                    'Manajemen Perkantoran',
                    'Hotel',
                    'Pemasaran, Kuliner'
                ]),

                'nama_ayah' => 'required|string|max:255',
                'nama_ibu' => 'required|string|max:255',
                'pekerjaan_ayah' => 'required|string|max:100',
                'pekerjaan_ibu' => 'required|string|max:100',
                'alamat_ortu' => 'required|string',
                'telepon_ortu' => 'required|string|max:15|regex:/^[0-9]+$/',

                'penghasilan_ortu' => 'required|numeric|min:0',
                'jumlah_tanggungan' => 'required|integer|min:0|max:20',
                'sumber_penghasilan' => 'required|string|max:255',

                'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            ], [
                'nik.size' => 'NIK harus 16 digit',
                'nik.unique' => 'NIK sudah terdaftar',
                'email.unique' => 'Email sudah terdaftar',
                'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini',
                'nilai_raport.regex' => 'Format nilai tidak valid (contoh: 85.5)',
                'telepon.regex' => 'Nomor telepon hanya boleh angka',
                'telepon_ortu.regex' => 'Nomor telepon hanya boleh angka',
                'bukti_pembayaran.max' => 'Ukuran file maksimal 5MB',
                'bukti_pembayaran.mimes' => 'Format file harus JPG, PNG, atau PDF',
            ]);

            Log::info('Validation passed');

            // Tambahkan user_id ke validated data
            $validated['user_id'] = auth()->id();
            $validated['status'] = 'pending';
            $validated['status_pembayaran'] = 'pending';

            // Konversi tipe data
            $validated['nilai_raport'] = (float) $validated['nilai_raport'];
            $validated['penghasilan_ortu'] = (float) $validated['penghasilan_ortu'];
            $validated['jumlah_tanggungan'] = (int) $validated['jumlah_tanggungan'];
            $validated['tahun_lulus'] = (int) $validated['tahun_lulus'];

            // Upload bukti pembayaran
            if ($request->hasFile('bukti_pembayaran')) {
                Log::info('Uploading file...');
                $file = $request->file('bukti_pembayaran');

                // Generate safe filename
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $file->getClientOriginalExtension();
                $safeName = preg_replace('/[^A-Za-z0-9\-]/', '_', $originalName);
                $filename = time() . '_' . auth()->user()->id . '_' . $safeName . '.' . $extension;

                $path = $file->storeAs('bukti_pembayaran', $filename, 'public');
                $validated['bukti_pembayaran'] = $path;

                Log::info('File uploaded successfully', ['path' => $path]);
            }

            // Coba simpan data
            Log::info('Attempting to save PPDB data:', $validated);

            try {
                $ppdb = Ppdb::create($validated);
                Log::info('PPDB data saved successfully! ID: ' . $ppdb->id);

                // Clear session debug data
                session()->forget('form_data');

                return redirect()->route('user.dashboard')
                    ->with('success', 'Formulir pendaftaran berhasil dikirim! Data akan diverifikasi oleh admin.');

            } catch (\Illuminate\Database\QueryException $dbError) {
                Log::error('Database Error: ' . $dbError->getMessage());
                Log::error('SQL: ' . $dbError->getSql());
                Log::error('Bindings: ', $dbError->getBindings());

                return back()->withInput()
                    ->with('error', 'Database error: ' . $dbError->getMessage());
            }

        } catch (\Illuminate\Validation\ValidationException $validationError) {
            Log::error('Validation Error: ', $validationError->errors());
            throw $validationError; // Biarkan Laravel handle validation error

        } catch (\Exception $e) {
            Log::error('General Error: ' . $e->getMessage());
            Log::error('Trace: ' . $e->getTraceAsString());

            return back()->withInput()
                ->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function edit()
    {
        $ppdb = Ppdb::where('user_id', auth()->id())->firstOrFail();

        if ($ppdb->status_pembayaran == 'verified') {
            return redirect()->route('user.dashboard')
                ->with('error', 'Data tidak dapat diubah setelah pembayaran diverifikasi.');
        }

        
        if ($ppdb->tanggal_lahir && !$ppdb->tanggal_lahir instanceof \Carbon\Carbon) {
            $ppdb->tanggal_lahir = \Carbon\Carbon::parse($ppdb->tanggal_lahir);
        }

        return view('user.ppdb.edit', compact('ppdb'));
    }

    public function update(Request $request)
    {
        Log::info('=== START FORM UPDATE ===');

        $ppdb = Ppdb::where('user_id', auth()->id())->firstOrFail();

        if ($ppdb->status_pembayaran == 'verified') {
            Log::warning('Attempt to edit verified data by user: ' . auth()->id());
            return redirect()->route('user.dashboard')
                ->with('error', 'Data tidak dapat diubah setelah pembayaran diverifikasi.');
        }

        try {
            $validated = $request->validate([
                'nama_lengkap' => 'required|string|max:255',
                'nik' => 'required|string|size:16|unique:ppdb,nik,' . $ppdb->id,
                'tempat_lahir' => 'required|string|max:100',
                'tanggal_lahir' => 'required|date|before:today',
                'jenis_kelamin' => 'required|in:L,P',
                'agama' => 'required|string|max:50',
                'alamat' => 'required|string',
                'telepon' => 'required|string|max:15|regex:/^[0-9]+$/',
                'email' => 'required|email|unique:ppdb,email,' . $ppdb->id,

                'sekolah_asal' => 'required|string|max:255',
                'alamat_sekolah' => 'required|string',
                'tahun_lulus' => 'required|integer|min:2000|max:' . date('Y'),
                'nilai_raport' => 'required|numeric|min:0|max:100|regex:/^\d+(\.\d{1,2})?$/',

                'jurusan' => 'required|in:' . implode(',', [
                    'Pengembangan Perangkat Lunak dan Gim',
                    'Teknik Jaringan dan Komputer',
                    'Desain Komunikasi Visual',
                    'Manajemen Perkantoran',
                    'Hotel',
                    'Pemasaran, Kuliner'
                ]),

                'nama_ayah' => 'required|string|max:255',
                'nama_ibu' => 'required|string|max:255',
                'pekerjaan_ayah' => 'required|string|max:100',
                'pekerjaan_ibu' => 'required|string|max:100',
                'alamat_ortu' => 'required|string',
                'telepon_ortu' => 'required|string|max:15|regex:/^[0-9]+$/',

                'penghasilan_ortu' => 'required|numeric|min:0',
                'jumlah_tanggungan' => 'required|integer|min:0|max:20',
                'sumber_penghasilan' => 'required|string|max:255',

                'bukti_pembayaran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            ], [
                'nik.size' => 'NIK harus 16 digit',
                'nik.unique' => 'NIK sudah terdaftar',
                'email.unique' => 'Email sudah terdaftar',
                'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini',
                'nilai_raport.regex' => 'Format nilai tidak valid (contoh: 85.5)',
                'telepon.regex' => 'Nomor telepon hanya boleh angka',
                'telepon_ortu.regex' => 'Nomor telepon hanya boleh angka',
                'bukti_pembayaran.max' => 'Ukuran file maksimal 5MB',
                'bukti_pembayaran.mimes' => 'Format file harus JPG, PNG, atau PDF',
            ]);

            Log::info('Update validation passed');

            // Konversi tipe data
            $validated['nilai_raport'] = (float) $validated['nilai_raport'];
            $validated['penghasilan_ortu'] = (float) $validated['penghasilan_ortu'];
            $validated['jumlah_tanggungan'] = (int) $validated['jumlah_tanggungan'];
            $validated['tahun_lulus'] = (int) $validated['tahun_lulus'];

            // Upload bukti pembayaran baru jika ada
            if ($request->hasFile('bukti_pembayaran')) {
                Log::info('Uploading new payment proof...');

                // Hapus file lama jika ada
                if ($ppdb->bukti_pembayaran && Storage::exists('public/' . $ppdb->bukti_pembayaran)) {
                    Storage::delete('public/' . $ppdb->bukti_pembayaran);
                    Log::info('Old file deleted: ' . $ppdb->bukti_pembayaran);
                }

                $file = $request->file('bukti_pembayaran');

                // Generate safe filename
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $file->getClientOriginalExtension();
                $safeName = preg_replace('/[^A-Za-z0-9\-]/', '_', $originalName);
                $filename = time() . '_' . auth()->user()->id . '_' . $safeName . '.' . $extension;

                $path = $file->storeAs('bukti_pembayaran', $filename, 'public');
                $validated['bukti_pembayaran'] = $path;

                Log::info('New file uploaded: ' . $path);
            } else {
                // Pertahankan file lama jika tidak diupload baru
                $validated['bukti_pembayaran'] = $ppdb->bukti_pembayaran;
            }

            // Update data
            $ppdb->update($validated);
            Log::info('PPDB data updated successfully! ID: ' . $ppdb->id);

            return redirect()->route('user.dashboard')
                ->with('success', 'Data pendaftaran berhasil diperbarui.');

        } catch (\Illuminate\Validation\ValidationException $validationError) {
            Log::error('Update Validation Error: ', $validationError->errors());
            throw $validationError;

        } catch (\Exception $e) {
            Log::error('Update Error: ' . $e->getMessage());
            Log::error('Trace: ' . $e->getTraceAsString());

            return back()->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
