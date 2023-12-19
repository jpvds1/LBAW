<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\User;
use App\Models\Task;
use App\Models\Logbook;
use App\Models\Favorite;
use App\Models\Membership;
use App\Models\Post;

class Project extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'projects';
    protected $primaryKey = 'idproject';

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
        'archived',
        'category',
        'description',
        'date_of_creation',
        'idauthor',
    ];

    public function getId()
    {
        return $this->idproject;
    }

    public function getArchived()
    {
        return $this->archived;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getCategory()
    {
        return $this->category;
    }

    public function getAuthor()
    {
        return User::where('iduser', $this->idauthor)->firstOrFail();
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'projectmemberships', 'idproject', 'iduser');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'idproject', 'idproject');
    }

    public function logbooks(): HasMany
    {
        return $this->hasMany(Logbook::class, 'idproject', 'idproject');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'idproject', 'idproject');
    }

    public function postsOrdered()
    {
        return $this->posts()->orderBy('date', 'desc')->get();
    }

    public function logbooksOrdered()
    {
        return $this->logbooks()->orderBy('date', 'desc')->get();
    }

    public function isCoordinator(string $iduser)
    {
        return $this->users()->where('users.iduser', $iduser)->where('projectmemberships.is_coordinator', true)->exists();
    }

    public function isMember(string $iduser)
    {
        return $this->users()->where('users.iduser', $iduser)->exists();
    }

    public function isAuthor(string $iduser)
    {
        return $this->idauthor == $iduser;
    }

    public function getCoordinators()
    {
        return Membership::where('idproject', $this->idproject)->where('is_coordinator', true)->get();
    }

    public function isFavorite()
    {
        return Favorite::where('idproject', $this->idproject)->where('iduser', auth()->user()->getId())->exists();
    }

    public function deletethis()
    {
        foreach ($this->tasks()->get() as $task) {
            foreach ($task->assignments()->get() as $assignment) {
                $assignment->delete();
            }
            foreach ($task->comments()->get() as $comment) {
                $comment->delete();
            }
            $task->delete();
        }
        foreach ($this->users()->get() as $user) {
            $membership = Membership::where('idproject', $this->idproject)->where('iduser', $user->getId())->firstOrFail();
            $membership->delete();
        }
        $favorite = Favorite::where('idproject', $this->idproject)->get();
        foreach ($favorite as $fav) {
            $fav->delete();
        }
        $this->delete();
    }
}
