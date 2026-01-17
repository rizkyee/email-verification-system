<?php

namespace App\Services;

use App\Repositories\RegisterRepository;
use Illuminate\Support\Facades\Hash;

class RegisterService
{
    public function __construct(private RegisterRepository $userRepo) {}

    /**
     * Register user baru
     * @param array $data
     * @return array ['status' => bool, 'message' => string]
     */
    public function register(array $data): array
    {
        if ($this->userRepo->findByUsername($data['username'])) {
            return ['status' => false, 'message' => 'Username sudah terdaftar'];
        }

        if ($this->userRepo->findByEmail($data['email'])) {
            return ['status' => false, 'message' => 'Email sudah terdaftar'];
        }

        $this->userRepo->create([
            'username' => $data['username'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return ['status' => true, 'message' => 'Akun berhasil dibuat. Silakan login untuk mendapatkan OTP.'];
    }
}
