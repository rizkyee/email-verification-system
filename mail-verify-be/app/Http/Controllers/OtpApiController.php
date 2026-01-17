<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\OtpService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtpApiController extends Controller
{
    public function __construct(private OtpService $otpService) {}

    public function verify(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'otp'     => 'required'
        ]);

        $user = User::find($request->user_id);

        if (! $user) {
            return response()->json([
                'status' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        $result = $this->otpService->verify($user->id, $request->otp);

        if ($result !== true) {
            return response()->json([
                'status' => false,
                'message' => $result
            ], 422);
        }

        $token = $user->createToken('auth')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'OTP valid — login sukses',
            'token'   => $token,
            'user'    => $user
        ]);
    }
    public function resend(Request $request)
    {
        $request->validate([
            'user_id' => 'required'
        ]);

        $result = $this->otpService->resend($request->user_id);

        return response()->json([
            'status'  => $result === 'OTP baru berhasil dikirim',
            'message' => $result
        ]);
    }
}
