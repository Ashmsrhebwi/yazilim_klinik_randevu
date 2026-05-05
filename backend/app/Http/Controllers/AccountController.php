<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class AccountController extends Controller
{
    /**
     * Export all user data as JSON (KVKK Data Portability).
     */
    public function export()
    {
        $user = Auth::user()->load(['appointments.availableTime', 'provider']);
        
        $data = [
            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'created_at' => $user->created_at->toDateTimeString(),
            ],
            'appointments' => $user->appointments->map(fn($app) => [
                'id' => $app->id,
                'date' => $app->availableTime->date->toDateString(),
                'time' => $app->availableTime->start_time,
                'status' => $app->status,
                'notes' => $app->notes,
            ]),
        ];

        if ($user->role === 'provider' && $user->provider) {
            $data['provider_profile'] = [
                'specialization' => $user->provider->specialization,
                'clinic_name' => $user->provider->clinic_name,
            ];
        }

        AuditLogService::log('data_export', 'User exported their personal data.');

        $filename = "user_data_" . now()->format('Y_m_d') . ".json";
        
        return Response::make(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ->header('Content-Type', 'application/json')
            ->header('Content-Disposition', "attachment; filename={$filename}");
    }

    /**
     * Delete user account and all related data (Right to Erasure).
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = Auth::user();

        AuditLogService::log('account_deletion', 'User deleted their account permanently.', $user->id);

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', __('Hesabınız ve tüm verileriniz başarıyla silindi.'));
    }
}
