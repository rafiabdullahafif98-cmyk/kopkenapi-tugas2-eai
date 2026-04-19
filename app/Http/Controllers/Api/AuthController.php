<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{

    // 1. Fungsi untuk Mendaftar (Register)

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'Failed',
                'message' => 'Data tidak valid',
                'errors'  => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'status'  => 'Success',
            'message' => 'User berhasil dibuat, silakan login',
            'data'    => $user
        ], 201);
    }


    // 2. Fungsi untuk Masuk (Login) & Ambil Token

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'Failed',
                'message' => 'Format email atau password salah',
                'errors'  => $validator->errors()
            ], 422);
        }

        $credentials = $request->only('email', 'password');
        $token = Auth::guard('api')->attempt($credentials);
        
        if (!$token) {
            return response()->json([
                'status'  => 'Failed',
                'message' => 'Email atau Password salah'
            ], 401);
        }

        return response()->json([
            'status'        => 'Success',
            'message'       => 'Login berhasil!',
            'authorization' => [
                'token' => $token,
                'type'  => 'bearer'
            ]
        ], 200);
    }


    // 3. Fungsi Update Profil (Nama & Email)

    public function updateProfile(Request $request)
    {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'status'  => 'Failed',
                'message' => 'Sesi login tidak valid'
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'name'  => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'Failed',
                'message' => 'Validasi data gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        // Fix: Cari model secara eksplisit agar bisa menggunakan method update()
        $userModel = User::find($user->id);
        $userModel->update($request->only('name', 'email'));

        return response()->json([
            'status'  => 'Success',
            'message' => 'Profil berhasil diperbarui',
            'data'    => $userModel
        ], 200);
    }


    // 4. Fungsi Ganti Password

    public function changePassword(Request $request)
    {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'status'  => 'Failed',
                'message' => 'Sesi login tidak valid.'
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password'     => 'required|string|min:6|confirmed', 
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'Failed',
                'message' => 'Validasi password gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'status'  => 'Failed',
                'message' => 'Password lama tidak sesuai'
            ], 401);
        }

        $userModel = User::find($user->id);
        $userModel->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json([
            'status'  => 'Success',
            'message' => 'Password berhasil diperbarui'
        ], 200);
    }
}