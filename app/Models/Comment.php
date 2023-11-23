<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;

class Comment extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'comments';
    protected $primaryKey = 'idcomment';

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
        'iduser',
        'idtask',
    ];

    public function get_id() : int 
    {
        return $this->idtask;   
    }

    public function get_user() : string
    {
        $user = User::findOrFail($this->iduser);
        return $user->getName();
    }
}
