@extends('layouts.app')

@section('title', 'Payment - Dental Clinic')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header text-center">
                <h4><i class="fas fa-credit-card me-2"></i>Payment</h4>
            </div>
            <div class="card-body">
                <!-- Appointment Details -->
                <div class="alert alert-info">
                    <h6><i class="fas fa-calendar-check me-2"></i>Appointment Details</h6>
                    <p class="mb-1"><strong>{{ $appointment->service->name }}</strong></p>
                    <p class="mb-1">
                        <i class="fas fa-calendar me-1"></i>
                        {{ $appointment->appointment_date->format('M d, Y H:i') }}
                    </p>
                    @if($appointment->doctor)
                        <p class="mb-0">
                            <i class="fas fa-user-md me-1"></i>
                            Dr. {{ $appointment->doctor->name }}
                        </p>
                    @endif
                </div>
                
                <!-- Payment Information -->
                <div class="text-center mb-4">
                    <h5>Amount to Pay</h5>
                    <h2 class="text-primary">${{ number_format($payment->amount, 2) }}</h2>
                    <p class="text-muted">Status: 
                        <span class="badge bg-{{ $payment->status === 'paid' ? 'success' : 'warning' }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </p>
                </div>
                
                @if($payment->status === 'pending')
                    <form method="POST" action="{{ route('payments.process', $payment) }}">
                        @csrf
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-credit-card me-2"></i>Pay Now
                            </button>
                        </div>
                        <p class="text-muted text-center mt-2">
                            <small>For demo purposes, this will mark the payment as completed.</small>
                        </p>
                    </form>
                @else
                    <div class="alert alert-success text-center">
                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                        <h5>Payment Completed!</h5>
                        <p class="mb-0">Your payment has been processed successfully.</p>
                    </div>
                @endif
            </div>
            <div class="card-footer text-center">
                <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Appointment
                </a>
            </div>
        </div>
    </div>
</div>
@endsection