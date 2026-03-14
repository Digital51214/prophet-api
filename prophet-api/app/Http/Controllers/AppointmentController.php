<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class AppointmentController extends Controller
{
    public function storeAppointment(Request $request)
    {
        try {
            $request->validate([
                'client_name'      => 'required|string',
                'appointment_time' => 'required',
                'phone_number'     => 'required',
                'location'         => 'required',
            ]);
         $appointment = Appointment::create([
    'user_id'          => $request->user()->id,
    'client_name'      => $request->client_name,
    'appointment_time' => $request->appointment_time,
    'appointment_date' => $request->appointment_date ?? now()->format('Y-m-d'), 
    'phone_number'     => $request->phone_number,
    'location'         => $request->location,
     'status' => $request->status ?? 'Confirmed',]);

            return response()->json([
                'success' => true,
                'message' => 'Appointment scheduled successfully!',
                'data'    => $appointment
            ], 201);

        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function getUpcomingAppointment(Request $request)
    {
        try {
            $appointment = Appointment::where('user_id', $request->user()->id)->latest()->first();

            if (!$appointment) {
                return response()->json(['success' => false, 'message' => 'No appointments found.'], 404);
            }

            return response()->json(['success' => true, 'data' => $appointment], 200);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function getScheduledAppointments(Request $request)
    {
        try {
            $appointments = Appointment::where('user_id', $request->user()->id)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json(['success' => true, 'data' => $appointments], 200);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}