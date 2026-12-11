<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::with('user')->orderBy('created_at', 'desc')->paginate(20);
        $users = User::where('role', 'user')->where('status', 'active')->orderBy('name')->get();

        return view('admin.notifications.index', compact('notifications', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'target_type' => 'required|in:all,single',
            'user_id' => 'required_if:target_type,single|nullable|exists:users,id',
            'title' => 'required|string|max:150',
            'message' => 'required|string',
        ]);

        if ($request->target_type === 'all') {
            $users = User::where('role', 'user')->where('status', 'active')->get();
            foreach ($users as $u) {
                Notification::create([
                    'user_id' => $u->id,
                    'title' => $request->title,
                    'message' => $request->message,
                    'is_read' => false,
                ]);
            }

            ActivityLog::record(
                Auth::id(),
                'ADMIN_BROADCAST_NOTIFICATION',
                "Admin mengirimkan notifikasi broadcast ke {$users->count()} pengguna: {$request->title}"
            );

            return back()->with('success', "Notifikasi broadcast berhasil dikirim ke {$users->count()} pengguna!");
        } else {
            $user = User::findOrFail($request->user_id);
            Notification::create([
                'user_id' => $user->id,
                'title' => $request->title,
                'message' => $request->message,
                'is_read' => false,
            ]);

            ActivityLog::record(
                Auth::id(),
                'ADMIN_SEND_NOTIFICATION',
                "Admin mengirimkan notifikasi ke {$user->email}: {$request->title}"
            );

            return back()->with('success', "Notifikasi berhasil dikirim ke {$user->name}!");
        }
    }
}
