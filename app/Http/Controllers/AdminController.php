<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Business;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // 1. ADMIN DASHBOARD
    public function index()
    {
        // General Stats
        $stats = [
            'total_users' => User::count(),
            'total_businesses' => Business::count(),
            'today_users' => User::whereDate('created_at', today())->count(),
        ];

        // Tier Stats (For Charts/Cards)
        $tiers = [
            'free' => Business::where('tier', 'free')->count(),
            'regular' => Business::where('tier', 'regular')->count(),
            'premium' => Business::where('tier', 'premium')->count(),
        ];

        // Recent Activity
        $recentUsers = User::with('business')->latest()->take(5)->get();
        $recentBusiness = Business::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'tiers', 'recentUsers', 'recentBusiness'));
    }

    // 2. USER MANAGEMENT
    public function usersIndex(Request $request)
    {
        $query = User::with('business');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        $users = $query->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    // 3. BAN / UNBAN USER
    public function toggleBan($id)
    {
        $user = User::findOrFail($id);

        // Prevent banning yourself
        if ($user->role === 'super_admin') {
            return back()->with('error', 'You cannot ban a Super Admin.');
        }

        if ($user->banned_at) {
            $user->update(['banned_at' => null]);
            $msg = 'User activated successfully.';
        } else {
            $user->update(['banned_at' => now()]);
            $msg = 'User has been banned.';
        }

        return back()->with('success', $msg);
    }

    // 4. ANNOUNCEMENTS
    public function announcementsIndex()
    {
        $announcements = Announcement::latest()->get();
        return view('admin.announcements.index', compact('announcements'));
    }

    public function storeAnnouncement(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'message' => 'required'
        ]);

        Announcement::create([
            'title' => $request->title,
            'message' => $request->message,
            'type' => $request->type ?? 'info',
            'is_active' => true
        ]);

        return back()->with('success', 'Announcement broadcasted!');
    }

    public function destroyAnnouncement($id)
    {
        Announcement::findOrFail($id)->delete();
        return back()->with('success', 'Announcement deleted.');
    }

    // 5. GLOBAL SEARCH (Redirects logic)
    public function search(Request $request) {
        // Simple redirect to users index with search param
        return redirect()->route('admin.users.index', ['search' => $request->query('q')]);
    }

    // 6. SHOW USER DETAILS & BUSINESS INFO
    public function showUser($id)
    {
        // Get User with Business and Invoice stats
        $user = User::with(['business', 'business.invoices'])->findOrFail($id);

        // Calculate usage if business exists
        $usage = 0;
        if($user->business) {
            $usage = $user->business->invoices()
                        ->whereMonth('created_at', now()->month)
                        ->count();
        }

        return view('admin.users.show', compact('user', 'usage'));
    }

    // 7. UPDATE BUSINESS PLAN (TIER)
    public function updatePlan(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if (!$user->business) {
            return back()->with('error', 'This user has not set up a business yet.');
        }

        $request->validate([
            'tier' => 'required|in:free,regular,premium'
        ]);

        $user->business->update([
            'tier' => $request->tier
        ]);

        return back()->with('success', "Plan updated to " . ucfirst($request->tier));
    }
}
