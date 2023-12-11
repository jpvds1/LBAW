<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Block;
use App\Models\User;

class Appeal extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'appeals';
    protected $primaryKey = 'iduser';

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
        'date'
    ];

    public function getId(): int
    {
        return $this->iduser;
    }

    public function getIdBlock(): int
    {
        return Block::where('iduser', $this->iduser)->first()->idblock;
    }

    public function getBlock()
    {
        return Block::findOrFail($this->getIdBlock());
    }

    public function getIdUser(): int
    {
        return $this->iduser;
    }

    public function getDate()
    {
        return $this->date;
    }

    public function getReason()
    {
        return $this->reason;
    }

    public function getUser()
    {
        return User::findOrFail($this->getIdUser());
    }
}