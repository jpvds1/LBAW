<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assigned extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'assigned';
    protected $primaryKey = 'idassignement';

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
        'idtask',
        'iduser'
    ];

    public function get_id() : int 
    {
        return $this->idassignement;;   
    }

    public function get_user() : string
    {
        $user = User::findOrFail($this->iduser);
        return $user->name;
    }
}
