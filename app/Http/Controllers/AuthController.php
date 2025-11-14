<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationCodeMail;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'nullable|in:user,admin'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Buat user baru (email belum terverifikasi)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'user',
            'email_verified_at' => null, // Belum terverifikasi
        ]);

        // Generate 6 digit OTP code
        $verificationCode = rand(100000, 999999);

        // Simpan kode verifikasi
        UserVerification::create([
            'user_id' => $user->id,
            'verification_code' => $verificationCode,
            'expires_at' => Carbon::now()->addMinutes(10), // Expired dalam 10 menit
            'is_verified' => false,
        ]);

        // Kirim email dengan kode verifikasi
        try {
            Mail::to($user->email)->send(new VerificationCodeMail($verificationCode, $user->name));
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'User berhasil dibuat tetapi gagal mengirim email: ' . $e->getMessage()
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil. Kode verifikasi telah dikirim ke email Anda.',
            'data' => [
                'user_id' => $user->id,
                'email' => $user->email,
            ]
        ], 201);
    }

    public function verifyEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'verification_code' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        // Cek apakah sudah terverifikasi
        if ($user->isEmailVerified()) {
            return response()->json([
                'success' => false,
                'message' => 'Email sudah terverifikasi sebelumnya'
            ], 400);
        }

        // Cari kode verifikasi
        $verification = UserVerification::where('user_id', $user->id)
            ->where('verification_code', $request->verification_code)
            ->where('is_verified', false)
            ->first();

        if (!$verification) {
            return response()->json([
                'success' => false,
                'message' => 'Kode verifikasi tidak valid'
            ], 400);
        }

        // Cek apakah kode sudah expired
        if (Carbon::now()->greaterThan($verification->expires_at)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode verifikasi sudah kadaluarsa. Silakan minta kode baru.'
            ], 400);
        }

        // Verifikasi berhasil
        $user->email_verified_at = Carbon::now();
        $user->save();

        $verification->is_verified = true;
        $verification->save();

        // Generate token setelah verifikasi
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Email berhasil diverifikasi',
            'data' => [
                'user' => $user,
                'token' => $token
            ]
        ]);
    }

    public function resendVerificationCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if ($user->isEmailVerified()) {
            return response()->json([
                'success' => false,
                'message' => 'Email sudah terverifikasi'
            ], 400);
        }

        // Generate kode baru
        $verificationCode = rand(100000, 999999);

        // Hapus kode lama yang belum terverifikasi
        UserVerification::where('user_id', $user->id)
            ->where('is_verified', false)
            ->delete();

        // Buat kode baru
        UserVerification::create([
            'user_id' => $user->id,
            'verification_code' => $verificationCode,
            'expires_at' => Carbon::now()->addMinutes(10),
            'is_verified' => false,
        ]);

        // Kirim email
        Mail::to($user->email)->send(new VerificationCodeMail($verificationCode, $user->name));

        return response()->json([
            'success' => true,
            'message' => 'Kode verifikasi baru telah dikirim ke email Anda'
        ]);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah'
            ], 401);
        }

        // Cek apakah email sudah terverifikasi
        if (!$user->isEmailVerified()) {
            return response()->json([
                'success' => false,
                'message' => 'Email belum diverifikasi. Silakan verifikasi email Anda terlebih dahulu.',
                'data' => [
                    'email' => $user->email,
                    'requires_verification' => true
                ]
            ], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'user' => $user,
                'token' => $token
            ]
        ]);
    }

    // ... logout method tetap sama
}
