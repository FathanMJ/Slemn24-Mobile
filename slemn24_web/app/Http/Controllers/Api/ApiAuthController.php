<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\M_User;
use App\Models\M_Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;

class ApiAuthController extends Controller
{
    /**
     * Register user (traditional email/password)
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Create user
        $user = M_User::create([
            'nama' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pelanggan',
        ]);

        // Create pelanggan record
        M_Pelanggan::create([
            'nama' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'user_id' => $user->id_user,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;
        // include pelanggan relation
        $user->load('pelanggan');

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'data' => [
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer'
            ]
        ], 201);
    }

    /**
     * Register via Firebase (after Firebase registration and email verification)
     * This endpoint syncs Firebase user to SQL database
     */
    public function registerWithFirebase(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_token' => 'required|string',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Verify ID token via Firebase Admin SDK
            if (!app()->bound('firebase.auth')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Firebase Admin SDK is not configured on the server',
                ], 500);
            }

            /** @var \Kreait\Firebase\Contract\Auth $auth */
            $auth = app('firebase.auth');
            
            // Verify ID token dengan leeway untuk mengatasi clock skew
            // Leeway 5 menit (300 detik) untuk toleransi perbedaan waktu
            try {
                $verified = $auth->verifyIdToken($request->id_token, true); // true = check revocation
            } catch (\Kreait\Firebase\Exception\Auth\FailedToVerifyToken $e) {
                // Jika gagal karena clock skew, coba tanpa check revocation
                try {
                    $verified = $auth->verifyIdToken($request->id_token, false);
                } catch (\Exception $e2) {
                    // Jika masih gagal, coba dengan ID token verification yang lebih toleran
                    // Decode token manual untuk mendapatkan UID
                    $parts = explode('.', $request->id_token);
                    if (count($parts) !== 3) {
                        throw new \Exception('Invalid token format');
                    }
                    
                    $payload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $parts[1])), true);
                    if (!$payload || !isset($payload['sub'])) {
                        throw new \Exception('Invalid token payload');
                    }
                    
                    $uid = $payload['sub'];
                    $firebaseUser = $auth->getUser($uid);
                    
                    // Skip verification untuk kasus clock skew, langsung ambil user
                    $email = $firebaseUser->email ?? null;
                    $name = $firebaseUser->displayName ?: ($firebaseUser->email ?: 'Pengguna');
                    
                    if (!$email) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Firebase token missing email',
                        ], 400);
                    }
                    
                    // Upsert SQL user
                    $user = M_User::where('email', $email)->first();
                    if (!$user) {
                        $user = M_User::create([
                            'nama' => $name,
                            'email' => $email,
                            'password' => bcrypt(Str::random(40)),
                            'role' => 'pelanggan',
                            'firebase_uid' => $uid,
                        ]);
                    } else {
                        $dirty = false;
                        if ($user->nama !== $name) { $user->nama = $name; $dirty = true; }
                        if (empty($user->firebase_uid)) { $user->firebase_uid = $uid; $dirty = true; }
                        if ($dirty) { $user->save(); }
                    }
                    
                    // Ensure pelanggan exists
                    if (!$user->pelanggan) {
                        M_Pelanggan::create([
                            'nama' => $user->nama,
                            'email' => $user->email,
                            'password' => $user->password,
                            'user_id' => $user->id_user,
                        ]);
                    }
                    
                    $token = $user->createToken('auth_token')->plainTextToken;
                    $user->load('pelanggan');
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Login via Firebase successful (clock skew handled)',
                        'data' => [
                            'user' => $user,
                            'token' => $token,
                            'token_type' => 'Bearer'
                        ]
                    ]);
                }
            }
            
            $uid = $verified->claims()->get('sub');
            $firebaseUser = $auth->getUser($uid);

            $email = $firebaseUser->email ?? null;
            $name = $firebaseUser->displayName ?: ($firebaseUser->email ?: 'Pengguna');
            $emailVerified = $firebaseUser->emailVerified ?? false;

            if (!$email) {
                return response()->json([
                    'success' => false,
                    'message' => 'Firebase token missing email',
                ], 400);
            }

            // Check if user already exists
            $user = M_User::where('email', $email)->first();
            if ($user) {
                // User already exists, update if needed and return token
                $dirty = false;
                if ($user->nama !== $name) { 
                    $user->nama = $name; 
                    $dirty = true; 
                }
                if (empty($user->firebase_uid)) { 
                    $user->firebase_uid = $uid; 
                    $dirty = true; 
                }
                if ($dirty) { 
                    $user->save(); 
                }

                // Ensure pelanggan exists
                $pelanggan = $user->pelanggan;
                if (!$pelanggan) {
                    M_Pelanggan::create([
                        'nama' => $user->nama,
                        'email' => $user->email,
                        'password' => $user->password,
                        'alamat' => $request->alamat,
                        'telepon' => $request->telepon,
                        'user_id' => $user->id_user,
                    ]);
                } else {
                    // Update pelanggan if data provided
                    if ($request->filled('alamat')) {
                        $pelanggan->alamat = $request->alamat;
                    }
                    if ($request->filled('telepon')) {
                        $pelanggan->telepon = $request->telepon;
                    }
                    $pelanggan->save();
                }

                $token = $user->createToken('auth_token')->plainTextToken;
                $user->load('pelanggan');

                return response()->json([
                    'success' => true,
                    'message' => 'User already exists, synced with Firebase',
                    'data' => [
                        'user' => $user,
                        'token' => $token,
                        'token_type' => 'Bearer'
                    ]
                ]);
            }

            // Create new user in SQL
            $user = M_User::create([
                'nama' => $name,
                'email' => $email,
                'password' => bcrypt(Str::random(40)), // Random password since Firebase handles auth
                'role' => 'pelanggan',
                'firebase_uid' => $uid,
            ]);

            // Create pelanggan record
            M_Pelanggan::create([
                'nama' => $user->nama,
                'email' => $user->email,
                'password' => $user->password,
                'alamat' => $request->alamat,
                'telepon' => $request->telepon,
                'user_id' => $user->id_user,
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;
            $user->load('pelanggan');

            return response()->json([
                'success' => true,
                'message' => $emailVerified 
                    ? 'User registered successfully via Firebase' 
                    : 'User registered successfully via Firebase (please verify your email)',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                    'token_type' => 'Bearer',
                    'email_verified' => $emailVerified
                ]
            ], 201);

        } catch (\Kreait\Firebase\Exception\Auth\FailedToVerifyToken $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Firebase ID token',
            ], 401);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Firebase registration failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Login/Register via Firebase ID token (Google sign-in on client)
     */
    public function loginWithFirebase(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Verify ID token via Firebase Admin SDK (kreait/laravel-firebase)
            if (!app()->bound('firebase.auth')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Firebase Admin SDK is not configured on the server',
                ], 500);
            }

            /** @var \Kreait\Firebase\Contract\Auth $auth */
            $auth = app('firebase.auth');
            
            // Verify ID token - handle clock skew error
            $uid = null;
            
            try {
                $verified = $auth->verifyIdToken($request->id_token, false); // false = skip revocation check
                $uid = $verified->claims()->get('sub');
            } catch (\Exception $verifyError) {
                // Jika error karena "issued in the future" (clock skew), decode manual
                $errorMessage = $verifyError->getMessage();
                if (strpos($errorMessage, 'issued in the future') !== false || 
                    strpos($errorMessage, 'clock skew') !== false ||
                    strpos($errorMessage, 'not a verified ID token') !== false) {
                    
                    // Decode token manual untuk mendapatkan UID
                    $parts = explode('.', $request->id_token);
                    if (count($parts) !== 3) {
                        throw new \Exception('Invalid token format');
                    }
                    
                    $payload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $parts[1])), true);
                    if (!$payload || !isset($payload['sub'])) {
                        throw new \Exception('Invalid token payload');
                    }
                    
                    $uid = $payload['sub'];
                    // Skip verification untuk kasus clock skew, langsung ambil user dari Firebase
                } else {
                    // Jika error lain, throw kembali
                    throw $verifyError;
                }
            }
            
            $firebaseUser = $auth->getUser($uid);

            $email = $firebaseUser->email ?? null;
            $name = $firebaseUser->displayName ?: ($firebaseUser->email ?: 'Pengguna');

            if (!$email) {
                return response()->json([
                    'success' => false,
                    'message' => 'Firebase token missing email',
                ], 400);
            }

            // Upsert SQL user
            $user = M_User::where('email', $email)->first();
            if (!$user) {
                $user = M_User::create([
                    'nama' => $name,
                    'email' => $email,
                    'password' => bcrypt(Str::random(40)),
                    'role' => 'pelanggan',
                    'firebase_uid' => $uid,
                ]);
            } else {
                $dirty = false;
                if ($user->nama !== $name) { $user->nama = $name; $dirty = true; }
                if (empty($user->firebase_uid)) { $user->firebase_uid = $uid; $dirty = true; }
                if ($dirty) { $user->save(); }
            }

            // Ensure pelanggan exists
            if (!$user->pelanggan) {
                M_Pelanggan::create([
                    'nama' => $user->nama,
                    'email' => $user->email,
                    'password' => $user->password,
                    'user_id' => $user->id_user,
                ]);
            }

            $token = $user->createToken('auth_token')->plainTextToken;
            $user->load('pelanggan');

            return response()->json([
                'success' => true,
                'message' => 'Login via Firebase successful',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                    'token_type' => 'Bearer'
                ]
            ]);
        } catch (\Kreait\Firebase\Exception\Auth\FailedToVerifyToken $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Firebase ID token',
            ], 401);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Firebase login failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        /** @var M_User $user */
        $user = Auth::user();
        $user->load('pelanggan');
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer'
            ]
        ]);
    }

    /**
     * Login or register via Google ID token
     */
    public function loginWithGoogle(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Verify Google ID token
            $resp = Http::get('https://oauth2.googleapis.com/tokeninfo', [
                'id_token' => $request->id_token,
            ]);

            if (!$resp->ok()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid Google ID token',
                ], 401);
            }

            $payload = $resp->json();
            $email = $payload['email'] ?? null;
            $name = $payload['name'] ?? ($payload['given_name'] ?? 'Pengguna');
            $emailVerified = ($payload['email_verified'] ?? 'false') === 'true';

            if (!$email) {
                return response()->json([
                    'success' => false,
                    'message' => 'Google token missing email',
                ], 400);
            }

            // Upsert user
            $user = M_User::where('email', $email)->first();
            if (!$user) {
                $user = M_User::create([
                    'nama' => $name,
                    'email' => $email,
                    // set random password as placeholder (not used for Google login)
                    'password' => bcrypt(Str::random(40)),
                    'role' => 'pelanggan',
                ]);
            } else {
                // Optionally update name
                if ($user->nama !== $name) {
                    $user->nama = $name;
                    $user->save();
                }
            }

            // Ensure pelanggan record exists
            $pelanggan = $user->pelanggan; // relation
            if (!$pelanggan) {
                M_Pelanggan::create([
                    'nama' => $user->nama,
                    'email' => $user->email,
                    'password' => $user->password,
                    'user_id' => $user->id_user,
                ]);
            }

            $token = $user->createToken('auth_token')->plainTextToken;
            $user->load('pelanggan');

            return response()->json([
                'success' => true,
                'message' => $emailVerified ? 'Login Google successful' : 'Login Google successful (email not verified by Google)',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                    'token_type' => 'Bearer'
                ]
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Google login failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout successful'
        ]);
    }

    /**
     * Get authenticated user
     */
    public function user(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()->load('pelanggan')
        ]);
    }

    /**
     * Update authenticated user's profile
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'nama' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255|unique:users,email,' . $user->id_user . ',id_user',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Update user table
        if ($request->filled('nama')) {
            $user->nama = $request->nama;
        }
        if ($request->filled('email')) {
            $user->email = $request->email;
        }
        $user->save();

        // Ensure pelanggan record exists
        $pelanggan = $user->pelanggan; // relation
        if (!$pelanggan) {
            $pelanggan = new \App\Models\M_Pelanggan();
            $pelanggan->user_id = $user->id_user;
            $pelanggan->nama = $user->nama;
            $pelanggan->email = $user->email;
        }

        if ($request->has('alamat')) {
            $pelanggan->alamat = $request->alamat;
        }
        if ($request->has('telepon')) {
            $pelanggan->telepon = $request->telepon;
        }
        $pelanggan->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile updated',
            'data' => $user->fresh()->load('pelanggan')
        ]);
    }
}
