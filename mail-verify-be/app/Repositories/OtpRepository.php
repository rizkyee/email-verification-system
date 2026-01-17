<?php

namespace App\Repositories;

use App\Models\Otp;

class OtpRepository
{
    public function latestActive($userId)
    {
        return Otp::where('user_id', $userId)
            ->where('is_used', false)
            ->latest()
            ->first();
    }

    public function deleteByUser($userId)
    {
        Otp::where('user_id', $userId)->delete();
    }

    public function create($data)
    {
        return Otp::create($data);
    }
}
