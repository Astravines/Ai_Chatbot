<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;
    protected $fillable = ['name', 'email', 'password'];

    public function history()
    {
        return $this->hasMany(History::class);
    }

    public function agentConversations()
    {
        return $this->hasMany(agent_conversations::class, 'user_id');
    }

    // Relationship to AgentConversationMessage (if needed directly)
    public function agentMessages()
    {
        return $this->hasManyThrough(
            agent_conversation_messages::class,
            agent_conversations::class,
            'user_id',
            'conversation_id'
        );
    }
    /*
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
