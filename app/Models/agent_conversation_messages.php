<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class agent_conversation_messages extends Model
{
    protected $guarded = [];

    public function conversation()
    {
        return $this->belongsTo(agent_conversations::class, 'conversation_id');
    }
}
