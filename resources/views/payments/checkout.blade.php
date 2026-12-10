@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">
        <p class="text-uppercase text-muted" style="letter-spacing: 4px;">
            VADIVA STUDIO
        </p>

        <h2>Complete Your Payment</h2>

        <p class="text-muted">
            One more step to capture your beautiful moments.
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">

                    @if (session('success'))
                        <div class="alert alert-success text-center">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="text-center mb-4">
                        @if ($booking->payment && $booking->payment->payment_status === 'waiting_verification')
                            <span class="badge rounded-pill px-3 py-2 bg-warning text-dark">
                                Waiting for Verification
                            </span>
                        @else
                            <span class="badge rounded-pill px-3 py-2"
                                  style="background: #fdf2f5; color: #bd8297;">
                                Waiting for Payment
                            </span>
                        @endif
                    </div>

                    <h4 class="mb-3">Booking Details</h4>

                    <div class="p-4 rounded-3 mb-4" style="background: #fdf2f5;">

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Booking Code</span>
                            <strong>{{ $booking->booking_code }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Customer</span>
                            <strong>{{ $booking->customer_name }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Package</span>
                            <strong>{{ $booking->package->name }}</strong>
                        </div>

                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Schedule</span>
                            <strong>
                                {{ \Carbon\Carbon::parse($booking->schedule->booking_date)->format('d M Y') }}
                                {{ substr($booking->schedule->start_time, 0, 5) }}
                            </strong>
                        </div>

                    </div>

                    <h4 class="mb-3">Payment Summary</h4>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-muted">Total Payment</span>

                        <h4 class="mb-0" style="color: #bd8297;">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </h4>
                    </div>

                    <hr>

                    @if ($booking->payment && $booking->payment->payment_status === 'waiting_verification')

                        <div class="p-4 rounded-3" style="background: #fdf2f5;">

                            <h4 class="mb-4">Payment Confirmation</h4>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Payment Method</span>
                                <strong>
                                    {{ $booking->payment->payment_method === 'qris' ? 'QRIS' : 'Bank Transfer' }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-4">
                                <span class="text-muted">Payment Status</span>
                                <strong class="text-warning">
                                    Waiting Verification
                                </strong>
                            </div>

                            <h6 class="mb-3">Uploaded Payment Proof</h6>

                            @if ($booking->payment->proof_of_payment)
                                <div class="text-center">
                                    <img
                                        src="{{ asset('storage/' . $booking->payment->proof_of_payment) }}"
                                        alt="Payment Proof"
                                        class="img-fluid rounded shadow-sm"
                                        style="max-height: 350px;"
                                    >
                                </div>
                            @else
                                <p class="text-muted">No payment proof uploaded.</p>
                            @endif

                            <p class="text-muted text-center mt-4 mb-0">
                                Thank you! Your payment is being reviewed by our admin.
                            </p>

                        </div>

                    @else

                        <form action="{{ route('payments.store', $booking->id) }}"
                              method="POST"
                              enctype="multipart/form-data">

                            @csrf

                            <h4 class="mb-3">Payment Method</h4>

                            <div class="mb-3">
                                <label class="form-label">Choose Payment Method</label>

                                <select name="payment_method" class="form-select" required>
                                    <option value="">Select payment method</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="qris">QRIS</option>
                                </select>

                                @error('payment_method')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Upload Payment Proof</label>

                                <input type="file"
                                       name="proof_of_payment"
                                       class="form-control"
                                       accept="image/jpeg,image/png"
                                       required>

                                <small class="text-muted">
                                    Upload a screenshot or photo of your payment.
                                    Maximum file size 2 MB.
                                </small>

                                @error('proof_of_payment')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <button type="submit"
                                    class="btn w-100 text-white py-3"
                                    style="background: #bd8297;">
                                Confirm Payment
                            </button>

                        </form>

                    @endif

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
