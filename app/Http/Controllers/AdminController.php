<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    // ── AUTHENTICATION ────────────────────────────────────────
    
    public function loginForm()
    {
        // Jika sudah login, redirect ke dashboard
        if (session('admin_email')) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('admin.login');
    }

    public function loginSubmit(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Simulasi login - password harus "admin123"
        if ($request->password === 'admin123') {
            session(['admin_email' => $request->email]);
            return response()->json(['success' => true]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Password salah. Gunakan "admin123" untuk demo.'
        ], 401);
    }

    public function logout()
    {
        session()->forget('admin_email');
        return redirect()->route('admin.login');
    }

    // ── DASHBOARD ─────────────────────────────────────────────
    
    public function dashboard()
    {
        $stats = [
            'members' => 0,
            'news' => 0,
            'agenda' => 0,
            'registrations' => 0
        ];

        $chartData = [
            'members' => [0, 0, 0, 0, 0, 0], // Jan-Jun
            'activities' => [0, 0, 0, 0, 0, 0], // per bulan
            'divisions' => []
        ];

        $recentLogs = [];

        $recentRegistrations = [];

        return view('admin.dashboard', compact('stats', 'chartData', 'recentLogs', 'recentRegistrations'));
    }

    // ── KELOLA DATA ──────────────────────────────────────────
    
    public function adminUsers()
    {
        $admins = [];

        return view('admin.admin-users', compact('admins'));
    }

    public function members()
    {
        $members = [];

        return view('admin.members', compact('members'));
    }

    public function officers()
    {
        $officers = [];

        return view('admin.officers', compact('officers'));
    }

    public function divisions()
    {
        $divisions = [];

        return view('admin.divisions', compact('divisions'));
    }

    public function programs()
    {
        $programs = [];

        return view('admin.programs', compact('programs'));
    }

    // ── KELOLA KONTEN ────────────────────────────────────────
    
    public function news()
    {
        $news = [];

        return view('admin.news', compact('news'));
    }

    public function agenda()
    {
        $agenda = [];

        return view('admin.agenda', compact('agenda'));
    }

    public function gallery()
    {
        $photos = [];

        return view('admin.gallery', compact('photos'));
    }

    public function documents()
    {
        $documents = [];

        return view('admin.documents', compact('documents'));
    }

    public function announcements()
    {
        $announcements = [];

        return view('admin.announcements', compact('announcements'));
    }

    public function registrations()
    {
        $registrations = [];

        $summary = [
            'pending' => 0,
            'approved' => 0,
            'rejected' => 0
        ];

        return view('admin.registrations', compact('registrations', 'summary'));
    }

    // ── SISTEM ───────────────────────────────────────────────
    
    public function contacts()
    {
        $contacts = [];

        return view('admin.contacts', compact('contacts'));
    }

    public function sliders()
    {
        $sliders = [];

        return view('admin.sliders', compact('sliders'));
    }

    public function socialMedia()
    {
        $socialData = [
            'instagram' => '@aowasiangko',
            'facebook' => 'AOWASIANGKO',
            'youtube' => 'AOWASIANGKO TV',
            'twitter' => '@aowasiangko_id',
            'email' => 'aowasiangko@gmail.com',
            'phone' => '+62 812-3456-7890'
        ];

        return view('admin.social-media', compact('socialData'));
    }

    public function backup()
    {
        $backupHistory = [];

        return view('admin.backup', compact('backupHistory'));
    }

    public function logs()
    {
        $logs = [];

        return view('admin.logs', compact('logs'));
    }

    // ── MIDDLEWARE CHECK ─────────────────────────────────────
    
    public function __construct()
    {
        // Middleware akan ditangani di routes, bukan di controller
    }
}