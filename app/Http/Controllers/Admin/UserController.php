<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users', [
            'users' => User::withSum('testResults as questions_attempted', 'total_questions')->orderByDesc('joined_at')->get(),
        ]);
    }

    public function toggleStatus(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('toast', ["You can't suspend your own account.", 'error']);
        }
        if ($user->isAdmin() && $user->status === 'Active') {
            return back()->with('toast', ["{$user->name} is an admin. Admin accounts can't be suspended from here.", 'error']);
        }
        $user->update(['status' => $user->status === 'Active' ? 'Suspended' : 'Active']);
        $verb = $user->status === 'Suspended' ? 'suspended' : 'reactivated';

        return back()->with('toast', ["{$user->name} {$verb}.", 'success']);
    }

    public function memberships()
    {
        $users = User::orderByDesc('joined_at')->get();

        return view('admin.memberships', [
            'proMembers' => $users->where('membership', 'Pro')->values(),
            'freeCount' => $users->where('membership', '!=', 'Pro')->count(),
        ]);
    }

    public function payments()
    {
        $payments = Payment::with('user')->orderByDesc('created_at')->get();

        return view('admin.payments', [
            'payments' => $payments,
            'revenue' => $payments->where('status', 'Paid')->sum('amount'),
            'paidCount' => $payments->where('status', 'Paid')->count(),
            'refundCount' => $payments->where('status', 'Refunded')->count(),
        ]);
    }
}
