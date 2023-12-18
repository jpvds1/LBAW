<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Notification extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'notifications';
    protected $primaryKey = 'idnotification';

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
        'date',
        'notification_type',
        'idsender',
        'idreceiver',
        'idproject',
        'idother'
    ];

    public function getId()
    {
        return $this->idnotification;
    }
    public function getDate()
    {
        return $this->date;
    }
    public function getNotificationType()
    {
        return $this->notification_type;
    }
    public function getIdSender()
    {
        return $this->idsender;
    }
    public function getIdReceiver()
    {
        return $this->idreceiver;
    }
    public function getIdProject()
    {
        return $this->idproject;
    }
    public function getIdOther()
    {
        return $this->idother;
    }
    public function getSender()
    {
        return User::findOrFail($this->idsender);
    }
    public function getReceiver()
    {
        return User::findOrFail($this->idreceiver);
    }
    public function getProject()
    {
        return Project::findOrFail($this->idproject);
    }

    public function getTask()
    {
        return Task::findOrFail($this->idother);
    }

    public function getOtherUser()
    {
        return User::findOrFail($this->idother);
    }
}
