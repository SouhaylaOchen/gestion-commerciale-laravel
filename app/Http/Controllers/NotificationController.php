<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * حساب إجمالي عدد المحادثات التي تحتوي على رسائل غير مقروءة للمستخدم الحالي.
     */
    public static function getUnreadMessagesCount()
    {
        if (!Auth::check()) {
            return 0;
        }

        $userId = Auth::id();

        // جلب المحادثات الخاصة بالمستخدم وحساب ما لم يتم قراءته بناءً على الوقت (Pivot table)
        return Conversation::whereHas('participants', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->get()
        ->filter(function ($conversation) use ($userId) {
            return $conversation->unreadCount($userId) > 0;
        })
        ->count();
    }
}