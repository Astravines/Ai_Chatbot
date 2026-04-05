<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class agent_conversations extends Model
{
    protected $guarded = [];

    public function messages()
    {
        return $this->hasMany(agent_conversation_messages::class, 'conversation_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
