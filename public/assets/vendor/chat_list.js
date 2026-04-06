// $(document).ready(function() {
//     console.log('Chat list script loaded');
//     $.ajax({
//         url: '/chat/list', // API endpoint to fetch conversations
//         method: 'GET',
//         headers: {
//                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//             },
//         success: function(response) {
//             $('#chatList').empty();
//             response.conversations.forEach(function(conversation) {
//                 $('#chatList').append(
//                        ` <li id="chatList" class="rounded-xl px-3 py-2  bg-gray-600 text-white
//                                       {{ request()->routeIs('chat.detail_page') ? 'bg-white text-black shadow-lg' : 'text-gray-300 hover:bg-slate-700 hover:text-white' }}">
                        
//                             <a href="/chat/message/${conversation.id}">
//                             ${conversation.title}
//                             </a>
//                          </li> `
//                 );
//             });
//         },
//         error: function(error) {
//             console.error('Error fetching conversations:', error);
//         }
//     });
// });
$(document).ready(function() {
    let currentPath = window.location.pathname;
    
    // RESTORE SCROLL POSITION ON PAGE LOAD
    let savedPosition = sessionStorage.getItem('chatScrollPosition');
    if (savedPosition) {
        setTimeout(function() {
            $('#chatList').scrollTop(parseInt(savedPosition));
            sessionStorage.removeItem('chatScrollPosition');
        }, 150); // Delay to ensure AJAX content is loaded
    }
    
    $.ajax({
        url: '/chat/list',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            $('#chatList').empty();
            
            response.conversations.forEach(function(conversation) {
                let isActive = (currentPath === `/chat/message/${conversation.id}`);
                
                let activeClasses = isActive 
                    ? 'bg-white text-black shadow-lg' 
                    : 'bg-gray-600 text-gray-300 hover:bg-slate-700 hover:text-white';
                
                $('#chatList').append(`
                    <li class="rounded-xl  px-3 py-2 ${activeClasses}">
                        <a class="chat-link" href="/chat/message/${conversation.id}" data-chat-id="${conversation.id}">
                            ${escapeHtml(conversation.title)}
                        </a>
                    </li>
                `);
            });
            
            // BIND CLICK HANDLER TO SAVE SCROLL POSITION
            $('.chat-link').on('click', function(e) {
                // Save current scroll position of the chat list container
                let scrollPosition = $('#chatList').scrollTop();
                sessionStorage.setItem('chatScrollPosition', scrollPosition);
                // Allow the link to work normally (page refresh)
                // No e.preventDefault() here - let the page refresh
            });
        },
        error: function(error) {
            console.error('Error fetching conversations:', error);
        }
    });
});

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}