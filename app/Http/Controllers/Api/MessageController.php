<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $messages = Message::where('user_id', $request->user()->id)
            ->orderBy('created_at')
            ->get();

        return response()->json([
            'data' => $messages,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        $user = $request->user();

        $userMessage = Message::create([
            'user_id' => $user->id,
            'content' => $data['content'],
            'direction' => 'sent',
        ]);

        $botMessage = Message::create([
            'user_id' => $user->id,
            'content' => $this->generateAutoReply($data['content']),
            'direction' => 'received',
        ]);

        return response()->json([
            'message' => 'Message sent.',
            'data' => [
                'user_message' => $userMessage,
                'bot_message' => $botMessage,
            ],
        ], 201);
    }

    private function generateAutoReply(string $userMessage): string
    {
        $message = mb_strtolower(trim($userMessage));

        if (str_contains($message, 'موعد') || str_contains($message, 'حجز')) {
            return 'يمكنك حجز موعد من خلال قسم الحجوزات داخل التطبيق.';
        }

        if (str_contains($message, 'سعر') || str_contains($message, 'تكلفة')) {
            return 'الأسعار تختلف حسب التخصص ونوع الكشف. نقدر نوضح لك بعد اختيار التخصص.';
        }

        if (str_contains($message, 'طوارئ') || str_contains($message, 'emergency')) {
            return 'في الحالات الطارئة اتصل بخدمات الطوارئ فورًا.';
        }

        return 'شكرًا لتواصلك معنا. كيف يمكننا مساعدتك أكثر؟';
    }
}
