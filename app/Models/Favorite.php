<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'favoriteprojects';
    protected $primaryKey = 'idfavorite';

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
        'iduser',
        'idproject',
    ];

    public function getId(): int
    {
        return $this->idfavorite;
    }

    public function getIdUser(): int
    {
        return $this->iduser;
    }

    public function getIdProject(): int
    {
        return $this->idproject;
    }
}
