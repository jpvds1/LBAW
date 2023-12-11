<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;

class Logbook extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'logbooks';
    protected $primaryKey = 'idlogbook';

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
        'action',
        'idproject',
        'idauthor',
        'description'
    ];

    public function getId(): int
    {
        return $this->idlogbook;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function getIdProject(): int
    {
        return $this->idproject;
    }

    public function getIdAuthor(): int
    {
        return $this->idauthor;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getProject(): Project
    {
        return Project::findOrFail($this->idproject);
    }

    public function getAuthor(): User
    {
        return User::findOrFail($this->idauthor);
    }
}
