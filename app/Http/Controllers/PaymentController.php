<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    /**
     * Show payment form for an appointment
     */
    public function show(Appointment $appointment)
    {
        // Check if user can view this payment
        $user = Auth::user();
        if (!$user->isAdmin() && $appointment->patient_id !== $user->id) {
            abort(403, 'Unauthorized access to payment.');
        }

        $payment = $appointment->payment;

        if (!$payment) {
            return redirect()->back()
                ->with('error', 'No payment found for this appointment.');
        }

        return view('payments.show', compact('payment', 'appointment'));
    }

    /**
     * Process payment
     */
    public function process(Request $request, Payment $payment)
    {
        $user = Auth::user();

        // Check if user can process this payment
        if (!$user->isAdmin() && $payment->appointment->patient_id !== $user->id) {
            abort(403, 'Unauthorized to process this payment.');
        }

        // For simplicity, we'll just mark the payment as paid
        // In a real application, you would integrate with a payment gateway
        $payment->update(['status' => 'paid']);

        return redirect()->back()
            ->with('success', 'Payment processed successfully!');
    }

    /**
     * Show revenue report (admin only)
     */
    public function revenueReport()
    {
        $user = Auth::user();

        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized access to revenue report.');
        }

        // Get payments grouped by day
        $dailyRevenue = Payment::where('status', 'paid')
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        // Get payments grouped by month
        $monthlyRevenue = Payment::where('status', 'paid')
            ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, SUM(amount) as total')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        // Calculate total revenue
        $totalRevenue = Payment::where('status', 'paid')->sum('amount');

        return view('payments.revenue-report', compact('dailyRevenue', 'monthlyRevenue', 'totalRevenue'));
    }

    /**
     * Show all payments (admin only)
     */
    public function index()
    {
        $user = Auth::user();

        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized access to payments.');
        }

        $payments = Payment::with(['appointment.patient', 'appointment.service'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('payments.index', compact('payments'));
    }
}
