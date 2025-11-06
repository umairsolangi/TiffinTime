<?php
namespace App\Http\Controllers;

use App\Models\Seller;
use App\Models\User;
// Removed Service and Order features
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// Removed Feedback feature


class SellerController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register-seller');
    }
    public function register(Request $request)
    {
        // Custom validation messages
        $customMessages = [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered. Please use a different email.',
            'email.max' => 'Email cannot exceed 255 characters.',
        ];
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email:rfc,dns|max:255|unique:sellers',
            'password' => 'required|string|min:8|confirmed',
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'city' => 'required|string|max:255',
            'area' => 'required|string|max:255',
            'terms' => 'required',
        ], $customMessages);
    
        try {
            // Additional custom email validation
            $email = $request->email;
            $errors = [];
            
            // Check for suspicious domains
            $suspiciousDomains = ['example.com', 'test.com', 'sample.com', 'temp-mail.org', 'fakeemail.com'];
            foreach ($suspiciousDomains as $domain) {
                if (strpos($email, $domain) !== false) {
                    $errors['email'] = 'Please use a real email address, not a temporary or test email.';
                    break;
                }
            }
            
            // Check for valid email format beyond Laravel's validation
            $parts = explode('@', $email);
            if (count($parts) == 2) {
                $domain = $parts[1];
                // Check domain has at least one dot
                if (!str_contains($domain, '.') || substr_count($domain, '.') > 3) {
                    $errors['email'] = 'Please provide an email with a valid domain format.';
                }
            }
            
            // Return with errors if any additional validations fail
            if (!empty($errors)) {
                return back()->withInput()->withErrors($errors);
            }
            
            if ($request->hasFile('profile_image')) {
                $imagePath = $request->file('profile_image')->store('profile_images', 'public');
            } else {
                $imagePath = null;
            }
        
            $seller = Seller::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password, // Don't use bcrypt here - the model's mutator will handle it
                'profile_image' => $imagePath,
                'city' => $request->city,
                'area' => $request->area,
                'accountIsApproved' => 0,
            ]);
        
            // Return to registration page with success parameter
            return redirect()->route('register.seller', ['registration' => 'success']);
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Registration failed: ' . $e->getMessage()]);
        }
    }
    
    public function showLoginForm()
    {
        return view('auth.login-seller');
    }

    public function login(Request $request)
    {
        // Custom validation messages for login
        $customMessages = [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Password is required.',
        ];

        $request->validate([
            'email' => 'required|string|email:rfc',
            'password' => 'required|string',
        ], $customMessages);

        // Additional email validation for common mistakes
        $email = $request->email;
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->withErrors(['email' => 'The email format is invalid. Please check for typos.']);
        }

        $seller = Seller::where('email', $request->email)->first();

        if (!$seller) {
            return back()->withErrors(['email' => 'No account found with this email. Please register first.']);
        }

        if ($seller->accountIsApproved==0) {
            return back()->withErrors(['email' => 'Your account is pending approval. Please wait for admin approval.']);
        }
        
        // First, try normal authentication
        $credentials = $request->only('email', 'password');
        if (Auth::guard('seller')->attempt($credentials, $request->filled('remember'))) {
            return redirect()->intended(route('seller.panel'));
        }
        
        // If regular auth fails, try manually checking for double-hashed legacy passwords
        $plainPassword = $request->password;
        $hashedOnce = bcrypt($plainPassword);
        
        // Check if the stored password might be a legacy double-hashed password
        if (password_verify($hashedOnce, $seller->password)) {
            // If legacy password matches, log the user in manually
            Auth::guard('seller')->login($seller, $request->filled('remember'));
            
            // Update the password to the new hashing method
            $seller->password = $plainPassword; // This will use the model's mutator
            $seller->save();
            
            return redirect()->intended(route('seller.panel'));
        }
        
        // If both auth methods fail, return an error
        return back()->withInput()->withErrors(['email' => 'The password you entered is incorrect. Please try again.']);
    }
 
    
    // Removed showServices and feedback-related functionality
    
    
    
    
    
    
    
public function sellerPanel()
{
    $seller = auth()->guard('seller')->user();
    return view('seller.panel', compact('seller'));
}



    public function logout(Request $request)
{
    Auth::guard('seller')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login.seller');
}

/**
 * Show the seller's earnings dashboard
 * 
 * @param Request $request
 * @return \Illuminate\View\View
 */
// Removed earnings feature
}