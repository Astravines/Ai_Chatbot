@extends('layouts.app')
@section('title', 'chatbot')
@section('content')
<div class="flex flex-col bg-gray-50  h-screen ">
   <div id="container" class="container mx-auto px-4 py-6 flex-1 overflow-y-auto ">
        <div id="scrollControll" class="max-w-4xl mx-auto">
            <div class="rounded-xl  p-6 h-full">
                <div id="LoadMessage" class="space-y-4 ">
                    {{-- Messages will appear here --}}
                </div>
            </div>
        </div>
    </div>
      <div class="p-4 border-t border-gray-300">
            <div class="flex flex-col md:flex-row gap-4">
                 <input type="text" id="message" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" placeholder="Type your message...">
                 <button id="btn" class="bg-slate-800 hover:bg-blue-600 text-white py-2 px-4 rounded-lg transition">Send</button>
            </div>
      </div>
</div>
@endsection

@section('scripts')
{{-- <script>
    

    $(document).ready(function(){
        scrollToBottom();
        let currentConversationId = '{{ $conversation_id}}';
         
        $.ajax({
            url:`/api/chat/message/${currentConversationId}`,
            method: 'get',
             headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response){
                // console.log(typeof response.history[0].content);
                response.history.forEach(function(message){
                    let messageHtml = '';
                    if(message.role === 'user') {
                        messageHtml = `
                            <div class="flex justify-end">
                                <div class="bg-slate-600 rounded-xl px-4 py-2 m-2 text-white">
                                    ${message.content}
                                </div>
                            </div>
                        `;
                    } else {
                        let Ai_response = JSON.parse(message.content);
                        messageHtml = `
                            <div class="flex justify-start">
                                <div class="bg-gray-300 rounded-xl px-4 py-2 m-2 text-black">
                                    ${Ai_response.value}
                                </div>
                            </div>
                        `;
                    }
                    $('#LoadMessage').append(messageHtml);

                });
             },
             error: function(xhr, status, error) {
                console.error('Error fetching chat history:', error);
            }
        })

      $('#message').on('keypress', function(e) {
            if (e.which === 13) {  // Enter key ကို စစ်တယ်
                $('#btn').click();  // Send button ကို click လုပ်တယ်
            
            let message = $('#message').val();
            console.log(message);
            if(message.trim() === '') {
                e.preventDefault();  // Empty message မပို့နိုင်အောင် တားတယ်
            }
            $('#message').val(''); 

            $('#LoadMessage').append(`
                            <div class="flex justify-end">
                                <div class="bg-slate-600 rounded-xl px-4 py-2 m-2 text-white">
                                    ${message}
                                </div>
                            </div>
                        `);
                   
                $.ajax({
                    url: "{{ route('chat.message') }}",
                    method: 'POST',
                    data: {
                        message: message,
                        conversation_id: currentConversationId, 
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        console.log(response);
                           if (response.conversation_id) {
                                currentConversationId = response.conversation_id;
                                console.log('Conversation ID saved:', currentConversationId);
                         }
                        $('#message').val('');  // Input field ကို ရှင်းတယ်
                        $('#LoadMessage').append(  `<div class="flex justify-start">
                                <div class="bg-gray-300 rounded-xl px-4 py-2 m-2 text-black">
                                    ${response.answer.value}
                                </div>`
                        );
                        scrollToBottom();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                         console.log('Response:', xhr.responseText);
                    }
            });
    }
    })
    function scrollToBottom() { 
         const container = $('#container')[0];
    container.scrollTo({
        top: container.scrollHeight,
        behavior: 'smooth'  // ချောမွေ့စွာ ဆင်းပေး
    });
    }
})
</script> --}}

@section('scripts')
<script>
    $(document).ready(function(){
        let currentConversationId = '{{ $conversation_id ?? '' }}';
        
        // Load messages function
        function loadMessages() {
            if (!currentConversationId) return;
            
            $.ajax({
                url: `/api/chat/message/${currentConversationId}`,
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response){
                    $('#LoadMessage').empty();
                    
                    response.history.forEach(function(message){
                        let messageHtml = '';
                        if(message.role === 'user') {
                            messageHtml = `
                                <div class="flex justify-end">
                                    <div class="bg-slate-600 rounded-xl px-4 py-2 m-2 text-white">
                                        ${escapeHtml(message.content)}
                                    </div>
                                </div>
                            `;
                        } else {
                            let Ai_response = message.content;
                            try {
                                if (typeof message.content === 'string') {
                                    let parsed = JSON.parse(message.content);
                                    Ai_response = parsed.value || parsed.message || message.content;
                                }
                            } catch(e) {
                                Ai_response = message.content;
                            }
                            
                            messageHtml = `
                                <div class="flex justify-start">
                                    <div class="bg-gray-300 rounded-xl px-4 py-2 m-2 text-black">
                                        ${escapeHtml(Ai_response)}
                                    </div>
                                </div>
                            `;
                        }
                        $('#LoadMessage').append(messageHtml);
                    });
                    
                    scrollToBottom();
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching chat history:', error);
                }
            });
        }
        
        // Load messages on page load
        loadMessages();
        
        // Send message on Enter key
        $('#message').on('keypress', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                sendMessage();
            }
        });
        
        // Send message on button click
        $('#btn').on('click', function() {
            sendMessage();
        });
        
        function sendMessage() {
            let message = $('#message').val().trim();
            
            if(message === '') {
                return;
            }
            
            // Clear input
            $('#message').val('');
            
            // Add user message to chat
            $('#LoadMessage').append(`
                <div class="flex justify-end">
                    <div class="bg-slate-600 rounded-xl px-4 py-2 m-2 text-white">
                        ${escapeHtml(message)}
                    </div>
                </div>
            `);
            
            scrollToBottom();
            
            // Send AJAX request
            $.ajax({
                url: "{{ route('chat.message') }}",
                method: 'POST',
                data: {
                    message: message,
                    conversation_id: currentConversationId, 
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    console.log(response);
                    
                    // Update conversation ID if new conversation
                    if (response.conversation_id) {
                        currentConversationId = response.conversation_id;
                    }
                    
                    // Get answer from response
                    let answer = response.answer;
                    if (typeof answer === 'string') {
                        try {
                            let parsed = JSON.parse(answer);
                            answer = parsed.value || parsed.message || answer;
                        } catch(e) {}
                    } else if (typeof answer === 'object') {
                        answer = answer.value || answer.message || JSON.stringify(answer);
                    }
                    
                    // Add AI response to chat
                    $('#LoadMessage').append(`
                        <div class="flex justify-start">
                            <div class="bg-gray-300 rounded-xl px-4 py-2 m-2 text-black">
                                ${escapeHtml(answer)}
                            </div>
                        </div>
                    `);
                    
                    scrollToBottom();
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    console.log('Response:', xhr.responseText);
                    
                    $('#LoadMessage').append(`
                        <div class="flex justify-start">
                            <div class="bg-red-300 rounded-xl px-4 py-2 m-2 text-black">
                                Error: Could not send message
                            </div>
                        </div>
                    `);
                    scrollToBottom();
                }
            });
        }
        
        function scrollToBottom() {
            const container = $('#container')[0];
            if (container) {
                container.scrollTo({
                    top: container.scrollHeight,
                    behavior: 'smooth'
                });
            }
        }
        
        function escapeHtml(text) {
            if (!text) return '';
            return text
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }
    });
</script>
@endsection
