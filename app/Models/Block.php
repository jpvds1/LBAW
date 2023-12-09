<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'blocks';
    protected $primaryKey = 'idblock';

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
        'reason',
        'date',
        'iduser',
    ];

    public function getId(): int
    {
        return $this->idblock;
    }

    public function getIdUser(): int
    {
        return $this->iduser;
    }

    public function getDate(): int
    {
        return $this->date;
    }

    public function getReason(): int
    {
        return $this->reason;
    }

    public function getUser()
    {
        return User::findOrFail($this->iduser);
    }
}
