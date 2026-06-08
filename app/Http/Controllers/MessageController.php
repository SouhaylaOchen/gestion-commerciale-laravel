<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    // عرض صندوق الوارد الرئيسي (الفهرس)
    public function index()
    {
        $userId = Auth::id();

        $conversations = Conversation::whereHas('participants', fn($q) => $q->where('user_id', $userId))
            ->with(['latestMessage.sender', 'participants', 'creator'])
            ->latest('updated_at')
            ->get()
            ->map(function ($conv) use ($userId) {
                $conv->unread = $conv->unreadCount($userId);
                return $conv;
            });

        // جلب المستخدمين لعرضهم عند الحاجة في الشاشات
        $users = User::where('id', '!=', $userId)->orderBy('name')->get();

        return view('messages.index', compact('conversations', 'users'));
    }

    // 💡 الإضافة الاحترافية: فتح صفحة مستقلة بالكامل لإنشاء المحادثة
    public function create()
    {
        $userId = Auth::id();
        $users = User::where('id', '!=', $userId)->orderBy('name')->get();
        
        return view('messages.create', compact('users'));
    }

    // تخزين المحادثة الجديدة والتحويل الفوري لصفحة العرض
    public function store(Request $request)
    {
        $request->validate([
            'users'   => 'required|array|min:1',
            'users.*' => 'exists:users,id',
            'subject' => 'required|string|max:255',
            'body'    => 'required|string|max:2000',
        ]);

        $userId = Auth::id();
        $participantIds = array_merge($request->users, [$userId]);

        // إنشاء المحادثة
        $conversation = Conversation::create([
            'subject'    => $request->subject,
            'created_by' => $userId,
        ]);

        // ربط المشاركين
        $conversation->participants()->sync($participantIds);

        // إرسال الرسالة الأولى
        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => $userId,
            'body'            => $request->body,
        ]);

        // إعادة التوجيه لصفحة العرض الخاصة بالمحادثة المنشأة حديثاً
        return redirect()->route('messages.show', $conversation)
            ->with('success', 'Conversation initialisée avec succès.');
    }

    // عرض المحادثة والرسائل والردود
    public function show(Conversation $conversation)
    {
        $userId = Auth::id();

        abort_unless(
            $conversation->participants()->where('user_id', $userId)->exists(),
            403
        );

        // تحديث حالة القراءة
        $conversation->participants()->updateExistingPivot($userId, ['last_read_at' => now()]);

        $conversations = Conversation::whereHas('participants', fn($q) => $q->where('user_id', $userId))
            ->with(['latestMessage.sender', 'participants', 'creator'])
            ->latest('updated_at')
            ->get()
            ->map(function ($conv) use ($userId) {
                $conv->unread = $conv->unreadCount($userId);
                return $conv;
            });

        $users = User::where('id', '!=', $userId)->orderBy('name')->get();

        return view('messages.show', compact('conversation', 'conversations', 'users'));
    }

    // الرد على محادثة
    public function reply(Request $request, Conversation $conversation)
    {
        $userId = Auth::id();
        abort_unless($conversation->participants()->where('user_id', $userId)->exists(), 403);

        $request->validate(['body' => 'required|string|max:2000']);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => $userId,
            'body'            => $request->body,
        ]);

        $conversation->touch(); // تحديث updated_at لرفع المحادثة للأعلى

        return redirect()->route('messages.show', $conversation);
    }

    // تعديل رسالة
    public function updateMessage(Request $request, Message $message)
    {
        abort_unless($message->sender_id === Auth::id(), 403);
        $request->validate(['body' => 'required|string|max:2000']);
        $message->update(['body' => $request->body]);

        return redirect()->route('messages.show', $message->conversation_id)
            ->with('success', 'Message modifié.');
    }

    // حذف المحادثة بالكامل
    public function destroy(Conversation $conversation)
    {
        $userId = Auth::id();
        abort_unless($conversation->created_by === $userId || auth()->user()->hasRole('admin'), 403);

        $conversation->delete();

        return redirect()->route('messages.index')
            ->with('success', 'Conversation supprimée définitivement.');
    }

    // حذف رسالة فردية
    public function destroyMessage(Message $message)
    {
        abort_unless($message->sender_id === Auth::id(), 403);
        $conversationId = $message->conversation_id;
        $message->delete();

        return redirect()->route('messages.show', $conversationId)
            ->with('success', 'Message supprimé.');
    }
}