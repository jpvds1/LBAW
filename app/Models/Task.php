<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\Comment;
use App\Models\Assigned;
use App\Models\Project;

class Task extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tasks';
    protected $primaryKey = 'idtask';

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
        'name',
        'description',
        'status',
        'date',
        'priority',
        'idproject',
        'idauthor',
    ];

    public function getId(): int
    {
        return $this->idtask;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getIdAuthor(): int
    {
        return $this->idauthor;
    }

    public function getIdProject(): int
    {
        return $this->idproject;
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'idtask', 'idtask');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assigned::class, 'idtask', 'idtask');
    }

    public function isUserAssigned($userId): bool
    {
        return $this->assignments()->where('iduser', $userId)->exists();
    }

    public function getAuthorName(): string
    {
        $user = User::findOrFail($this->idauthor);
        return $user->getName();
    }

    public function getTaskFromId(): Task
    {
        return Task::findOrFail($this->idtask);
    }

    public function getProject(): Project
    {
        return Project::findOrFail($this->idproject);
    }
}
