<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MessageController extends Controller
{
    public function index()
    {
        // جلب الرسائل مع تنسيق الوقت
        $messages = Message::where('user_id', Auth::id() ?? 1)
                          ->orderBy('created_at', 'asc')
                          ->get()
                          ->map(function ($message) {
                              return [
                                  'id' => $message->id,
                                  'content' => $message->content,
                                  'direction' => $message->direction,
                                  'time' => $message->created_at->format('h:i A'),
                                  'date' => $message->created_at->format('Y-m-d')
                              ];
                          });

        return view('messages.index', compact('messages'));
    }

    public function store(Request $request)
    {
        // تحقق من البيانات
        $request->validate([
            'content' => 'required|string|max:1000'
        ]);

        try {
            // حفظ رسالة المستخدم
            $userMessage = Message::create([
                'user_id' => Auth::id() ?? 1,
                'content' => $request->content,
                'direction' => 'sent',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // رد تلقائي بعد ثانيتين (محاكاة)
            $autoReply = $this->generateAutoReply($request->content);

            // حفظ الرد التلقائي
            $botMessage = Message::create([
                'user_id' => Auth::id() ?? 1,
                'content' => $autoReply,
                'direction' => 'received',
                'created_at' => now()->addSeconds(2),
                'updated_at' => now()->addSeconds(2)
            ]);

            return response()->json([
                'success' => true,
                'user_message' => [
                    'id' => $userMessage->id,
                    'content' => $userMessage->content,
                    'direction' => $userMessage->direction,
                    'time' => $userMessage->created_at->format('h:i A')
                ],
                'bot_message' => [
                    'id' => $botMessage->id,
                    'content' => $botMessage->content,
                    'direction' => $botMessage->direction,
                    'time' => $botMessage->created_at->format('h:i A')
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إرسال الرسالة'
            ], 500);
        }
    }

    /**
     * توليد رد تلقائي ذكي بناءً على محتوى الرسالة
     */
    private function generateAutoReply($userMessage)
    {
        $message = strtolower(trim($userMessage));
        
        // ردود ذكية بناءً على محتوى الرسالة
        if (str_contains($message, 'موعد') || str_contains($message, 'حجز')) {
            return 'يمكنك حجز موعد من خلال الضغط على "حجز موعد" في الأعلى. هل تريد مساعدة في اختيار التخصص المناسب؟';
        }
        
        if (str_contains($message, 'سعر') || str_contains($message, 'تكلفة') || str_contains($message, 'ثمن')) {
            return 'الأسعار تختلف حسب التخصص ونوع الكشف. يرجى حجز موعد للاستفسار عن الأسعار الدقيقة.';
        }
        
        if (str_contains($message, 'طوارئ') || str_contains($message, '紧急') || str_contains($message, 'emergency')) {
            return 'في حالات الطوارئ يرجى الاتصال على ٩١١ فوراً. للرعاية العاجلة يمكنك الحضور إلى أقرب فرع طوارئ.';
        }
        
        if (str_contains($message, 'شكر') || str_contains($message, 'thank')) {
            return 'شكراً لك! نحن هنا لخدمتك. هل هناك أي شيء آخر يمكنني مساعدتك فيه؟';
        }
        
        if (str_contains($message, 'صباح') || str_contains($message, 'مساء') || str_contains($message, 'hello') || str_contains($message, 'hi')) {
            return 'أهلاً وسهلاً! كيف يمكنني مساعدتك اليوم؟';
        }
        
        // ردود عامة
        $generalReplies = [
            'شكراً لتواصلكم مع عيادتي. كيف يمكنني مساعدتك اليوم؟',
            'أهلاً بك! هل تريد حجز موعد أو الاستفسار عن شيء محدد؟',
            'نحن هنا لمساعدتك. هل يمكنك توضيح استفسارك أكثر؟',
            'هل تريد معلومات عن التخصصات الطبية المتاحة أو حجز موعد مع طبيب معين؟',
            'يمكنني مساعدتك في حجز المواعيد أو الإجابة على استفساراتك الطبية العامة.'
        ];
        
        return $generalReplies[array_rand($generalReplies)];
    }

    /**
     * جلب الرسائل الجديدة (للتحديث التلقائي)
     */
    public function getNewMessages(Request $request)
    {
        $lastMessageId = $request->get('last_message_id', 0);
        
        $messages = Message::where('user_id', Auth::id() ?? 1)
                          ->where('id', '>', $lastMessageId)
                          ->orderBy('created_at', 'asc')
                          ->get()
                          ->map(function ($message) {
                              return [
                                  'id' => $message->id,
                                  'content' => $message->content,
                                  'direction' => $message->direction,
                                  'time' => $message->created_at->format('h:i A')
                              ];
                          });

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }
}