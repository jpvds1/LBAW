<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;

class Post extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'posts';
    protected $primaryKey = 'idpost';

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
        'media',
        'idauthor',
        'idproject'
    ];

    public function getId(): int
    {
        return $this->idpost;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function getMedia(): string
    {
        return $this->media;
    }

    public function getIdAuthor(): int
    {
        return $this->idauthor;
    }

    public function getIdProject(): int
    {
        return $this->idproject;
    }

    public function author(): User
    {
        return User::findOrFail($this->idauthor);
    }
}
