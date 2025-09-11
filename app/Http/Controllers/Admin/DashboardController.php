<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin dengan ringkasan data.
     */
    public function index()
    {
        // Data ringkasan
        $totalSales = Booking::whereIn('status', ['paid', 'completed'])->sum('total_price');
        $pendingConfirmations = Booking::with('user', 'tour')->whereHas('user')->whereHas('tour')->where('status', 'pending_confirmation')->get();
        $allBookings = Booking::with('user', 'tour')->whereHas('user')->whereHas('tour')->latest()->paginate(10);

        // Data untuk grafik
        $monthlyBookings = Booking::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        // Data status booking
        $bookingStatuses = Booking::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // DATA BARU: Ambil daftar user yang memiliki percakapan
        $chatUserIds = DB::table('chat_messages')->distinct()->pluck('user_id');
        $chatUsers = User::whereIn('id', $chatUserIds)->get();

        // Fetch tours data for sidebar stats
        $tours = Tour::with(['province', 'categories'])->paginate(10);

        return view('admin.dashboard_new', compact(
            'totalSales',
            'pendingConfirmations',
            'allBookings',
            'monthlyBookings',
            'bookingStatuses',
            'chatUsers',
            'tours'
        ));
    }

    /**
     * Menyetujui pembayaran untuk pemesanan tertentu.
     */
    public function approvePayment(Booking $booking)
    {
        // Pastikan statusnya masih 'pending_confirmation' sebelum disetujui
        if ($booking->status !== 'pending_confirmation') {
            return redirect()->back()->with('alert', 'This booking is not awaiting payment approval.');
        }

        // Perbarui status booking menjadi 'paid'
        $booking->update([
            'status' => 'paid',
        ]);

        // Simpan notifikasi flash untuk pengguna
        session()->flash('payment_approved', 'Selamat! Pembayaran Anda telah diterima dan dikonfirmasi oleh admin. Booking Anda sekarang aktif.');

        // Redirect kembali ke dashboard admin dengan pesan sukses
        return redirect()->route('admin.dashboard')->with('alert', 'Booking payment has been successfully approved and status set to paid.');
    }

    /**
     * Menolak pembayaran untuk pemesanan tertentu.
     */
    public function rejectPayment(Request $request, Booking $booking)
    {
        // Validasi input
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        // Pastikan statusnya masih 'pending_confirmation' sebelum ditolak
        if ($booking->status !== 'pending_confirmation') {
            return redirect()->back()->with('alert', 'This booking is not awaiting payment approval.');
        }

        // Perbarui status booking menjadi 'cancelled' dan simpan alasan penolakan
        $booking->update([
            'status' => 'cancelled',
            'rejection_reason' => $request->rejection_reason,
        ]);

        // Beri notifikasi kepada pengguna
        session()->flash('payment_rejected', 'Mohon maaf, pembayaran Anda tidak dapat dikonfirmasi. Mohon coba lagi atau hubungi admin.');

        // Redirect kembali ke dashboard admin dengan pesan penolakan
        return redirect()->route('admin.dashboard')->with('alert', 'Booking payment has been successfully rejected.');
    }
}
