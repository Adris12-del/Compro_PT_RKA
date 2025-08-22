<?

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminLoginController extends Controller
{
    /**
     * Show admin login form
     */
    public function showLoginForm()
    {
        // If already logged in as admin, redirect to admin dashboard
        if (Auth::check() && (Auth::user()->role_id === 1 || Auth::user()->role_id === 2)) {
            return redirect()->route('admin.dashboard');
        }

        // If logged in as regular user, show error
        if (Auth::check()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Silakan login sebagai admin.');
        }

        return view('admin.auth.login');
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt login
        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $user = Auth::user();

            // Check if user is admin or moderator
            if ($user->role_id === 1 || $user->role_id === 2) {
                $request->session()->regenerate();

                // Update last login


                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat datang di Admin Panel, ' . $user->nama_lengkap . '!');
            } else {
                // User is not admin/moderator, logout and show error
                Auth::logout();

                throw ValidationException::withMessages([
                    'email' => 'Akses ditolak. Hanya admin dan moderator yang diizinkan.',
                ]);
            }
        }

        throw ValidationException::withMessages([
            'email' => 'Email atau password salah.',
        ]);
    }

    /**
     * Handle admin logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Logout berhasil!');
    }
}