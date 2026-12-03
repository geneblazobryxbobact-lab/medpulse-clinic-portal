@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Success Alert --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Header Banner --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-0">MedPulse Clinic Portal</h2>
            <small class="text-muted">Logged in as: <strong>{{ Auth::user()->name }}</strong> ({{ ucfirst(Auth::user()->role) }})</small>
        </div>
        @if(Auth::user()->role !== 'admin')
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bookModal">
                + Book Appointment
            </button>
        @endif
    </div>

    {{-- Quick Summary Cards --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <h6 class="text-uppercase small">Total Appointments</h6>
                    <h3 class="fw-bold mb-0">{{ $appointments->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-warning text-dark">
                <div class="card-body">
                    <h6 class="text-uppercase small">Pending Requests</h6>
                    <h3 class="fw-bold mb-0">{{ $appointments->where('status', 'Pending')->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <h6 class="text-uppercase small">Completed Consultations</h6>
                    <h3 class="fw-bold mb-0">{{ $appointments->where('status', 'Completed')->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Appointments, EMR & Billing Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">
            {{ Auth::user()->role === 'admin' ? 'All Patient Appointments & Records' : 'My Appointments, Medical Records & Billing' }}
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        @if(Auth::user()->role === 'admin')
                            <th>Patient</th>
                        @endif
                        <th>Doctor & Schedule</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>EMR (Diagnosis & Rx)</th>
                        <th>Billing</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $appt)
                        <tr>
                            @if(Auth::user()->role === 'admin')
                                <td>
                                    <strong>{{ $appt->patient->name }}</strong><br>
                                    <small class="text-muted">{{ $appt->patient->email }}</small>
                                </td>
                            @endif
                            <td>
                                <strong>{{ $appt->doctor_name }}</strong><br>
                                <small class="text-muted">{{ $appt->appointment_date }} at {{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}</small>
                            </td>
                            <td>{{ $appt->reason }}</td>
                            <td>
                                @php
                                    $badge = match($appt->status) {
                                        'Approved' => 'bg-info text-dark',
                                        'Completed' => 'bg-success',
                                        'Cancelled' => 'bg-danger',
                                        default => 'bg-warning text-dark',
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">{{ $appt->status }}</span>
                            </td>
                            <td>
                                @if($appt->diagnosis || $appt->prescription)
                                    <small><strong>Dx:</strong> {{ $appt->diagnosis ?? 'N/A' }}</small><br>
                                    <small><strong>Rx:</strong> {{ $appt->prescription ?? 'N/A' }}</small>
                                @else
                                    <span class="text-muted small">No record yet</span>
                                @endif
                            </td>
                            <td>
                                <strong>₱{{ number_format($appt->amount, 2) }}</strong><br>
                                <span class="badge {{ $appt->payment_status === 'Paid' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $appt->payment_status }}
                                </span>
                            </td>
                            <td>
                                @if(Auth::user()->role === 'admin')
                                    <button class="btn btn-sm btn-outline-primary mb-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $appt->id }}">
                                        Manage
                                    </button>
                                @endif

                                <form action="{{ route('appointments.destroy', $appt->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this appointment?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger mb-1">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No appointments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Admin Manage Modals (Nasa labas na ng table-responsive para hindi ma-block ng backdrop) --}}
@if(Auth::user()->role === 'admin')
    @foreach($appointments as $appt)
        <div class="modal fade" id="editModal{{ $appt->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('appointments.update', $appt->id) }}" method="POST" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Manage Record: {{ $appt->patient->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Appointment Status</label>
                            <select name="status" class="form-select">
                                @foreach(['Pending', 'Approved', 'Completed', 'Cancelled'] as $st)
                                    <option value="{{ $st }}" {{ $appt->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Diagnosis (EMR)</label>
                            <textarea name="diagnosis" class="form-control" rows="2" placeholder="Enter clinical findings...">{{ $appt->diagnosis }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Prescription (Rx)</label>
                            <textarea name="prescription" class="form-control" rows="2" placeholder="Enter prescribed medicine & dosage...">{{ $appt->prescription }}</textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Consultation Fee (₱)</label>
                                <input type="number" step="0.01" name="amount" class="form-control" value="{{ $appt->amount }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Payment Status</label>
                                <select name="payment_status" class="form-select">
                                    <option value="Unpaid" {{ $appt->payment_status === 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
                                    <option value="Paid" {{ $appt->payment_status === 'Paid' ? 'selected' : '' }}>Paid</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endif

{{-- Patient Book Appointment Modal --}}
@if(Auth::user()->role !== 'admin')
<div class="modal fade" id="bookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('appointments.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Book a Clinic Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Select Doctor</label>
                    <select name="doctor_name" class="form-select" required>
                        <option value="Dr. Juan Miguel Laxamana (General Medicine)">Dr. Juan Miguel Laxamana (General Medicine)</option>
                        <option value="Dr. Gian Carlos Galiza (Pediatrics)">Dr. Gian Carlos Galiza (Pediatrics)</option>
                        <option value="Dr. Jherhickson David (Internal Medicine)">Dr. Jherhickson David (Internal Medicine)</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Preferred Date</label>
                        <input type="date" name="appointment_date" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Preferred Time</label>
                        <input type="time" name="appointment_time" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Reason for Visit / Symptoms</label>
                    <textarea name="reason" class="form-control" rows="3" placeholder="Describe your symptoms or reason for consultation..." required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit Booking</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection