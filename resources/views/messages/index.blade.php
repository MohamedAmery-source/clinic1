@extends('layouts.app')

@section('title', 'الدردشة - عيادتي')

@section('content')
<div class="section">
    <div class="container">
        <div class="section-title">
            <h2>الدردشة مع العيادة</h2>
            <p>تواصل معنا للحصول على المساعدة والإجابة على استفساراتك</p>
        </div>

        <div class="chat-container">
            <div class="chat-header">
                <div class="chat-info">
                    <div class="chat-avatar">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div class="chat-details">
                        <h3>دعم العيادة</h3>
                        <span class="status online">متصل الآن</span>
                    </div>
                </div>
                <div class="chat-actions">
                    <button class="btn btn-outline btn-sm" onclick="clearChat()">
                        <i class="fas fa-trash"></i>
                        مسح المحادثة
                    </button>
                </div>
            </div>

            <div class="chat-messages" id="chatMessages">
                @foreach($messages as $message)
                    <div class="message {{ $message['direction'] === 'sent' ? 'sent' : 'received' }}">
                        <div class="message-content">
                            <p>{{ $message['content'] }}</p>
                            <span class="message-time">{{ $message['time'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="chat-input">
                <form id="messageForm">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="content" id="messageInput" 
                               placeholder="اكتب رسالتك هنا..." required maxlength="1000">
                        <button type="submit" id="sendButton" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i>
                            إرسال
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.chat-container {
    background: white;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    overflow: hidden;
    max-width: 800px;
    margin: 0 auto;
}

.chat-header {
    padding: 1.5rem;
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chat-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.chat-avatar {
    width: 50px;
    height: 50px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.chat-details h3 {
    margin: 0 0 0.25rem 0;
}

.status {
    font-size: 0.9rem;
    opacity: 0.9;
}

.status.online::before {
    content: '';
    display: inline-block;
    width: 8px;
    height: 8px;
    background: #28a745;
    border-radius: 50%;
    margin-left: 0.5rem;
}

.chat-messages {
    height: 400px;
    overflow-y: auto;
    padding: 1.5rem;
    background: #f8f9fa;
}

.message {
    margin-bottom: 1rem;
    display: flex;
}

.message.sent {
    justify-content: flex-end;
}

.message.received {
    justify-content: flex-start;
}

.message-content {
    max-width: 70%;
    padding: 0.75rem 1rem;
    border-radius: 1rem;
    position: relative;
}

.message.sent .message-content {
    background: var(--primary);
    color: white;
    border-bottom-right-radius: 0.25rem;
}

.message.received .message-content {
    background: white;
    color: var(--dark);
    border: 1px solid #e9ecef;
    border-bottom-left-radius: 0.25rem;
}

.message-content p {
    margin: 0 0 0.5rem 0;
    line-height: 1.4;
}

.message-time {
    font-size: 0.75rem;
    opacity: 0.7;
}

.chat-input {
    padding: 1.5rem;
    border-top: 1px solid #e9ecef;
}

.input-group {
    display: flex;
    gap: 0.5rem;
}

.input-group input {
    flex: 1;
    padding: 0.75rem;
    border: 1px solid #ced4da;
    border-radius: var(--border-radius);
    transition: var(--transition);
}

.input-group input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(44, 127, 184, 0.1);
}

/* التمرير */
.chat-messages::-webkit-scrollbar {
    width: 6px;
}

.chat-messages::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.chat-messages::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.chat-messages::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* التجاوب */
@media (max-width: 768px) {
    .chat-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .message-content {
        max-width: 85%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const messageForm = document.getElementById('messageForm');
    const messageInput = document.getElementById('messageInput');
    const sendButton = document.getElementById('sendButton');
    const chatMessages = document.getElementById('chatMessages');
    
    // تمرير لآخر رسالة
    scrollToBottom();
    
    // إرسال الرسالة
    messageForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const content = messageInput.value.trim();
        if (!content) return;
        
        // تعطيل الزر أثناء الإرسال
        sendButton.disabled = true;
        sendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الإرسال...';
        
        try {
            const response = await fetch('{{ route("messages.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ content: content })
            });
            
            const data = await response.json();
            
            if (data.success) {
                // إضافة الرسائل الجديدة
                addMessage(data.user_message);
                setTimeout(() => {
                    addMessage(data.bot_message);
                }, 1000);
                
                // تفريغ حقل الإدخال
                messageInput.value = '';
            } else {
                alert('حدث خطأ أثناء إرسال الرسالة');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('حدث خطأ في الاتصال');
        } finally {
            // إعادة تمكين الزر
            sendButton.disabled = false;
            sendButton.innerHTML = '<i class="fas fa-paper-plane"></i> إرسال';
        }
    });
    
    // إضافة رسالة جديدة
    function addMessage(message) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${message.direction}`;
        messageDiv.innerHTML = `
            <div class="message-content">
                <p>${message.content}</p>
                <span class="message-time">${message.time}</span>
            </div>
        `;
        
        chatMessages.appendChild(messageDiv);
        scrollToBottom();
    }
    
    // التمرير لآخر رسالة
    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    // مسح المحادثة
    window.clearChat = function() {
        if (confirm('هل تريد مسح كل المحادثة؟')) {
            chatMessages.innerHTML = '';
            // هنا يمكن إضافة استدعاء API لمسح الرسائل من قاعدة البيانات
        }
    };
    
    // تحديث تلقائي للرسائل (اختياري)
    setInterval(async () => {
        // يمكن إضافة تحديث تلقائي هنا إذا needed
    }, 5000);
});
</script>
@endsection