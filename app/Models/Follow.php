<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Follow extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'follows';
    protected $primaryKey = 'idfollow';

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
        'idfollowed',
        'idfollower',
    ];

    public function getId(): int
    {
        log::info($this);
        return $this->idfollow;
    }

    public function getIdFollowed(): int
    {
        return $this->idfollowed;
    }

    public function getIdFollower(): int
    {
        return $this->idfollower;
    }

    public function getFollowed()
    {
        return User::findOrFail($this->idfollowed);
    }

    public function getFollower()
    {
        return User::findOrFail($this->idfollower);
    }
}
