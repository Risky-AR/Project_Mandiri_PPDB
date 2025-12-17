<?php

namespace App\Http\Controllers;

use App\Models\Ppdb;
use App\Models\User;
use Illuminate\Http\Request;
use App\Exports\PpdbExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log; // Tambahkan ini

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total' => Ppdb::count(),
            'pending' => Ppdb::where('status', 'pending')->count(),
            'diterima' => Ppdb::where('status', 'diterima')->count(),
            'ditolak' => Ppdb::where('status', 'ditolak')->count(),
            'verified_payment' => Ppdb::where('status_pembayaran', 'verified')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Ppdb::with('user')->select('*');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="' . route('admin.ppdb.show', $row->id) . '" class="btn btn-info btn-sm">View</a>';
                    $btn .= ' <a href="' . route('admin.ppdb.edit', $row->id) . '" class="btn btn-primary btn-sm">Edit</a>';

                    if ($row->trashed()) {
                        $btn .= ' <form action="' . route('admin.ppdb.restore', $row->id) . '" method="POST" style="display:inline-block; margin-right: 5px;">'
                             . csrf_field() .
                             '<button type="submit" class="btn btn-success btn-sm" onclick="return confirm(\'Yakin ingin memulihkan data ini?\')">Restore</button>
                             </form>';
                        $btn .= ' <form action="' . route('admin.ppdb.forceDelete', $row->id) . '" method="POST" style="display:inline-block;">'
                             . csrf_field() .
                             method_field('DELETE') .
                             '<button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin hapus permanen?\')">Delete Permanently</button>
                             </form>';
                    } else {
                        $btn .= ' <form action="' . route('admin.ppdb.destroy', $row->id) . '" method="POST" style="display:inline-block;">'
                             . csrf_field() .
                             method_field('DELETE') .
                             '<button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin menghapus data ini?\')">Delete</button>
                             </form>';
                    }

                    return $btn;
                })
                ->addColumn('status', function ($row) {
                    return $row->getStatusBadge();
                })
                ->addColumn('payment_status', function ($row) {
                    return $row->getPembayaranBadge();
                })
                ->rawColumns(['action', 'status', 'payment_status'])
                ->make(true);
        }

        return view('admin.ppdb.index');
    }

    public function create()
    {
        abort(404);
    }

    public function store(Request $request)
    {
        abort(404);
    }

    public function show(Ppdb $ppdb)
    {
        return view('admin.ppdb.show', compact('ppdb'));
    }

    public function edit(Ppdb $ppdb)
    {
        return view('admin.ppdb.edit', compact('ppdb'));
    }

    public function update(Request $request, Ppdb $ppdb)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,diterima,ditolak',
            'status_pembayaran' => 'required|in:pending,verified,rejected',
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        $ppdb->update($validated);

        return redirect()->route('admin.ppdb.index')
            ->with('success', 'Data pendaftar berhasil diperbarui oleh Admin.');
    }

    public function destroy(Ppdb $ppdb)
    {
        $ppdb->delete();

        return redirect()->route('admin.ppdb.index')
            ->with('success', 'Data berhasil dipindahkan ke trash.');
    }

    public function trash()
    {
        // log untuk debugging
        Log::info('Trash page accessed by user: ' . auth()->id());

        $trashed = Ppdb::onlyTrashed()->get();
        return view('admin.ppdb.trash', compact('trashed'));
    }

    public function restore($id)
    {
        $ppdb = Ppdb::onlyTrashed()->findOrFail($id);
        $ppdb->restore();

        return redirect()->route('admin.ppdb.trash.tutut')
            ->with('success', 'Data berhasil dipulihkan.');
    }

    public function forceDelete($id)
    {
        $ppdb = Ppdb::onlyTrashed()->findOrFail($id);

        if ($ppdb->bukti_pembayaran && Storage::disk('public')->exists($ppdb->bukti_pembayaran)) {
            Storage::disk('public')->delete($ppdb->bukti_pembayaran);
        }

        $ppdb->forceDelete();

        return redirect()->route('admin.ppdb.trash.tutut')
            ->with('success', 'Data berhasil dihapus permanen.');
    }

    public function exportExcel()
    {
        return Excel::download(new PpdbExport, 'ppdb-data-' . date('Y-m-d') . '.xlsx');
    }

    public function exportPdf(Ppdb $ppdb)
    {
        $data = [
            'ppdb' => $ppdb,
            'user' => $ppdb->user,
        ];

        $pdf = Pdf::loadView('admin.ppdb.pdf', $data);
        return $pdf->download('pendaftaran-' . $ppdb->nik . '.pdf');
    }

    public function verifyPayment(Ppdb $ppdb)
    {
        $ppdb->update(['status_pembayaran' => 'verified']);

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diverifikasi.');
    }

    public function rejectPayment(Ppdb $ppdb)
    {
        $ppdb->update(['status_pembayaran' => 'rejected']);

        return redirect()->back()->with('success', 'Bukti pembayaran ditolak.');
    }
}
