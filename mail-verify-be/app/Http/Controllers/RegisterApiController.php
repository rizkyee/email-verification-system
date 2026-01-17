<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\RegisterService;
use Illuminate\Http\Request;

class RegisterApiController extends Controller
{
    public function __construct(private RegisterService $registerService) {}

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'email'    => 'required|email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $result = $this->registerService->register(
            $request->only('username', 'email', 'password')
        );

        return response()->json($result, $result['status'] ? 201 : 422);
    }
}
