$(document).ready(function() {
    console.log('Chat list script loaded');
    $.ajax({
        url: '/chat/list', // API endpoint to fetch conversations
        method: 'GET',
        headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        success: function(response) {
            $('#chatList').empty();
            console.log('Conversationsid:', response.conversations[0].id);
            response.conversations.forEach(function(conversation) {
                $('#chatList').append(
                       ` <li id="chatList" class="rounded-xl px-3 py-2  bg-gray-600 text-white">
                            <a href="/chat/message/${conversation.id}">
                            ${conversation.title}
                            </a>
                         </li> `
                );
            });
        },
        error: function(error) {
            console.error('Error fetching conversations:', error);
        }
    });
});