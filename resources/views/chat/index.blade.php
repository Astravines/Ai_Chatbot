@extends('layouts.app')
@section('title', 'chatbot')
@section('content')
<div class="flex flex-col h-screen ">
   <div class="container mx-auto px-4 py-6 flex-1 overflow-y-auto ">
    <div class="max-w-4xl mx-auto h-full"> <!-- Added h-full to make it expand -->
        <div class="rounded-xl h-full"> <!-- Removed p-6 to shift padding to LoadMessage -->
            <div id="LoadMessage" class="space-y-4 bg-gray-100 p-6 rounded-2xl min-h-full">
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
@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        let currentConversationId = null;
        console.log('Current Conversation ID:', currentConversationId);
      $('#message').on('keypress', function(e) {
            if (e.which === 13) {  // Enter key ကို စစ်တယ်
                $('#send-btn').click();  // Send button ကို click လုပ်တယ်
            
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
                        $('#LoadMessage').append(response.answer.value);  
                        $('#LoadMessage').scrollTop($('#LoadMessage')[0].scrollHeight);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                    }
            });
    }
    })
})
</script>
@endsection