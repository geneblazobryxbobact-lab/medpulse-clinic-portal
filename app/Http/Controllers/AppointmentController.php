<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $appointments = Appointment::with('patient')->latest()->get();
        } else {
            $appointments = Appointment::where('patient_id', $user->id)->latest()->get();
        }

        return view('home', compact('appointments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_name' => 'required|string|max:255',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'reason' => 'required|string',
        ]);

        Appointment::create([
            'patient_id' => Auth::id(),
            'doctor_name' => $request->doctor_name,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'reason' => $request->reason,
        ]);

        return redirect()->route('home')->with('success', 'Appointment booked successfully!');
    }

    public function update(Request $request, Appointment $appointment)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $appointment->update([
            'status' => $request->status,
            'diagnosis' => $request->diagnosis,
            'prescription' => $request->prescription,
            'amount' => $request->amount ?? 0,
            'payment_status' => $request->payment_status,
        ]);

        return redirect()->route('home')->with('success', 'Patient record & billing updated!');
    }

    public function destroy(Appointment $appointment)
    {
        if (Auth::user()->role !== 'admin' && $appointment->patient_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $appointment->delete();

        return redirect()->route('home')->with('success', 'Appointment deleted!');
    }
}