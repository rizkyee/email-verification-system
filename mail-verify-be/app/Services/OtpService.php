<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\OtpRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    public function __construct(private OtpRepository $repo) {}

    public function generateAndSend(User $user)
    {
        $recent = $user->otps()->where('created_at', '>', now()->subMinutes(1))->first();
        if ($recent) {
            return false;
        }

        $this->repo->deleteByUser($user->id);

        $code = rand(100000, 999999);

        $this->repo->create([
            'user_id' => $user->id,
            'otp' => Hash::make($code),
            'expired_at' => now()->addMinutes(5),
            'tries' => 0
        ]);

        \Mail::send('emails.otp', ['otp' => $code], function ($m) use ($user) {
            $m->to($user->email)->subject('Kode OTP Login (2FA)');
        });

        return true;
    }
    public function generate(User $user)
    {
        $recent = $user->otps()->where('created_at', '>', now()->subMinutes(1))->first();
        if ($recent) {
            return ['status' => false, 'message' => 'Tunggu 1 menit sebelum request OTP lagi'];
        }

        $this->repo->deleteByUser($user->id);

        $code = rand(100000, 999999);

        $this->repo->create([
            'user_id' => $user->id,
            'otp' => Hash::make($code),
            'expired_at' => now()->addMinutes(5),
            'tries' => 0
        ]);

        Mail::send('emails.otp', ['otp' => $code], function ($m) use ($user) {
            $m->to($user->email)->subject('Kode OTP Login (2FA)');
        });

        return ['status' => true, 'message' => 'OTP dikirim ke email'];
    }


    public function verify($userId, $input)
    {
        $otp = $this->repo->latestActive($userId);

        if (! $otp) return 'OTP tidak ditemukan, silakan login ulang';

        if ($otp->expired_at < now()) return 'OTP sudah kadaluarsa';

        if ($otp->tries >= 5) return 'Percobaan habis. Kirim OTP baru.';

        if (! Hash::check($input, $otp->otp)) {
            $otp->increment('tries');
            return "OTP salah. Sisa percobaan: " . (5 - $otp->tries);
        }

        $otp->update(['is_used' => true]);

        return true;
    }

    public function resend($userId)
    {
        $user = User::find($userId);

        if (! $user) return 'User tidak ditemukan';

        $recent = $user->otps()
            ->where('created_at', '>', now()->subMinutes(1))
            ->first();

        if ($recent) {
            return 'Tunggu 1 menit sebelum kirim ulang OTP';
        }

        $this->repo->deleteByUser($userId);

        $code = rand(100000, 999999);

        $this->repo->create([
            'user_id' => $userId,
            'otp' => Hash::make($code),
            'expired_at' => now()->addMinutes(5),
            'tries' => 0
        ]);

        Mail::send('emails.otp', ['otp' => $code], function ($m) use ($user) {
            $m->to($user->email)->subject('Kode OTP Login Baru');
        });

        return 'OTP baru berhasil dikirim';
    }
}
