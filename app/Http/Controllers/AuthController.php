<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Exception;

class AuthController extends Controller
{
    // Register User
    public function register(Request $request)
    {
        try {
            // Check if passwords match
            if ($request->password !== $request->confirm_password) {
                return response()->json(['success' => false, 'message' => 'Passwords do not match']);
            }

            // Create user
            $user = User::create([
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role ?? 'user'
            ]);

            return response()->json(['success' => true, 'message' => 'Registration successful!']);
        } catch (Exception $e) {
            // Simple error handling
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                return response()->json(['success' => false, 'message' => 'Email or phone already registered']);
            }
            return response()->json(['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()]);
        }
    }

    // Login User
    public function login(Request $request)
    {
        $credentials = $request->only('password');
        $emailOrPhone = $request->email_or_phone;

        // Try to find user by email OR phone
        $user = User::where('email', $emailOrPhone)
                    ->orWhere('phone', $emailOrPhone)
                    ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // Manually logging in for session
            Auth::login($user);
            
            return response()->json([
                'success' => true,
                'message' => 'Login successful!',
                'role' => $user->role,
                'name' => $user->full_name
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid credentials']);
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        return response()->json(['success' => true, 'message' => 'Logged out successfully']);
    }

    // App Profile (Check Auth)
    public function profile()
    {
        if (Auth::check()) {
            return response()->json([
                'success' => true,
                'user' => Auth::user()
            ]);
        }
        return response()->json(['success' => false, 'message' => 'Not logged in']);
    }

    // Forgot Password
    public function forgotPassword(Request $request)
    {
        $user = User::where('email', $request->email_or_phone)
                    ->orWhere('phone', $request->email_or_phone)
                    ->first();

        if ($user) {
            $token = bin2hex(random_bytes(32));
            $user->reset_token = $token;
            $user->reset_expiry = now()->addHour();
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Reset token generated!',
                'token' => $token
            ]);
        }

        return response()->json(['success' => false, 'message' => 'User not found']);
    }

    // Reset Password
    public function resetPassword(Request $request)
    {
        if ($request->new_password !== $request->confirm_password) {
            return response()->json(['success' => false, 'message' => 'Passwords do not match']);
        }

        $user = User::where('reset_token', $request->token)
                    ->where('reset_expiry', '>', now())
                    ->first();

        if ($user) {
            $user->password = Hash::make($request->new_password);
            $user->reset_token = null;
            $user->reset_expiry = null;
            $user->save();

            return response()->json(['success' => true, 'message' => 'Password reset successful!']);
        }

        return response()->json(['success' => false, 'message' => 'Invalid or expired token']);
    }

    // Update Profile
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Not logged in']);

        try {
            $user->update([
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'email' => $request->email
            ]);
            return response()->json(['success' => true, 'message' => 'Profile updated successfully!']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Update failed: ' . $e->getMessage()]);
        }
    }

    // Change Password (Authenticated)
    public function changePassword(Request $request)
    {
        $user = Auth::user();
        if (!$user) return response()->json(['success' => false, 'message' => 'Not logged in']);

        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Old password does not match']);
        }

        if ($request->new_password !== $request->confirm_password) {
            return response()->json(['success' => false, 'message' => 'New passwords do not match']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json(['success' => true, 'message' => 'Password changed successfully!']);
    }
}
