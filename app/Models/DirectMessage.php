<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;

class DirectMessage extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'directmessages';
    protected $primaryKey = "iddirect_message"; 

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'content',
        'date',
        'read',
        'sender',
        'receiver'
    ];

    public function getId(): int
    {
        return $this->iddirect_message;
    }

    public function getSenderId()
    {
        return $this->sender;
    }

    public function getReceiverId()
    {
        return $this->receiver;
    }

    public function getSender()
    {
        return User::findOrFail($this->sender);
    }

    public function getReceiver()
    {
        return User::findOrFail($this->receiver);
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getDate()
    {
        return $this->date;
    }

    public function getRead()
    {
        return $this->read;
    }

}
