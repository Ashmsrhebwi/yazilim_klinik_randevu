<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\AppointmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Exception;

class AppointmentApiController extends Controller
{
    public function __construct(
        protected AppointmentService $appointmentService
    ) {}

    /**
     * List user's appointments.
     */
    public function index(): JsonResponse
    {
        $user = Auth::user();
        $appointments = Appointment::where('user_id', $user->id)
            ->with(['provider.user', 'availableTime'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $appointments
        ]);
    }

    /**
     * Create a new appointment.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'available_time_id' => 'required|exists:available_times,id',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $appointment = $this->appointmentService->createAppointment(
                Auth::id(),
                $request->available_time_id,
                $request->notes
            );

            return response()->json([
                'success' => true,
                'message' => 'Randevu başarıyla oluşturuldu.',
                'data' => [
                    'id' => $appointment->id,
                    'status' => $appointment->status
                ]
            ], 201);
        } catch (Exception $e) {
            $statusCode = str_contains($e->getMessage(), 'dolu') || str_contains($e->getMessage(), 'conflict') ? 409 : 400;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], $statusCode);
        }
    }

    /**
     * Show appointment details.
     */
    public function show($id): JsonResponse
    {
        $appointment = Appointment::where('user_id', Auth::id())
            ->with(['provider.user', 'availableTime'])
            ->find($id);

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Randevu bulunamadı.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $appointment
        ]);
    }

    /**
     * Update/Reschedule appointment.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'available_time_id' => 'required|exists:available_times,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $appointment = $this->appointmentService->rescheduleAppointment(
                $id,
                $request->available_time_id,
                Auth::id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Randevu başarıyla güncellendi.',
                'data' => $appointment
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Cancel/Delete appointment.
     */
    public function destroy($id): JsonResponse
    {
        try {
            $this->appointmentService->cancelAppointment($id, Auth::id());

            return response()->json([
                'success' => true,
                'message' => 'Randevu başarıyla iptal edildi.'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
