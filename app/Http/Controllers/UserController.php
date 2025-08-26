<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Mail\AccountDeletionMail;


class UserController extends Controller
{
    // Register a new user
    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'surname' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'user_type' => 'required|string|in:Lender,Borrower',
                'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2048'],     
            ]);

            
            $profilePicturePath = null;

            if ($request->hasFile('profile_picture')) {
                $profilePicturePath = $request->file('profile_picture')->store('profile_pictures', 'public');
            }
            
            $user = User::create([
                'name' => $validated['name'],
                'surname' => $validated['surname'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'user_type' => $request->user_type,
                'profile_picture' => $profilePicturePath,
            ]);
    
            Auth::login($user);

            Mail::to($user->email)->send(new WelcomeMail($user));
    
            return redirect()->route('register')->with('success', 'Registration successful! Welcome email sent.');
    
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Registration failed: ' . $e->getMessage());
        }
    }
    
    


    // Log in an existing user
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
    
        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }
    
        $request->session()->regenerate();
    
        $user = Auth::user();
    
        if ($user->user_type === 'Lender') {
            return redirect()->route('lender.dashboard');
        } elseif ($user->user_type === 'Borrower') {
            return redirect()->route('borrower.dashboard');
        }
    
        // Optional: fallback if user_type is unknown
        return redirect()->route('login');
    }
    

    // Log out a user
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // Show account settings page
    public function edit()
    {
        return view('pages.account', [
            'user' => Auth::user(),
        ]);
    }

    // Update profile (except user_type)
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|confirmed|min:6',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle profile picture
        if ($request->hasFile('profile_picture')) {
            // Delete old picture if exists
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $user->profile_picture = $path;
        }

        // Update details
        $user->name = $request->name;
        $user->surname = $request->surname;
        $user->email = $request->email;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }
    
    public function destroy()
    {
        $user = Auth::user();
    
        // Generate a unique deletion token
        $user->delete_token = Str::random(60);
        $user->save();
    
        // Send account deletion confirmation email
        Mail::to($user->email)->send(new AccountDeletionMail($user));
    
        return redirect()->back()->with('success', 'A confirmation email has been sent to your email. Please check it to complete account deletion.');
    }
    
 

public function confirmDelete(Request $request)
{
    $user = User::where('id', $request->user)
                ->where('delete_token', $request->token)
                ->firstOrFail();

    // Delete profile picture if exists
    if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
        Storage::disk('public')->delete($user->profile_picture);
    }

    Auth::logout();
    $user->delete();

    return redirect(env('APP_URL'))->with('success', 'Your account has been deleted.');
}

}
