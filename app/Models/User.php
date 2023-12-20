<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Http\Request;
use App\Http\Controllers\FileController;
use App\Models\Block;
use App\Models\Appeal;
use App\Models\Follow;
use App\Models\DirectMessage;

use Illuminate\Support\Facades\URL;


// Added to define Eloquent relationships.
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Needed so that Laravel can use the User_Table;
    protected $table = 'users';

    // Needed so that Laravel can recognize the id;
    protected $primaryKey = 'iduser';

    // Don't add create and update timestamps in database.
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'description',
        'date_of_entry',
        'date_of_birth',
        'private',
        'admin',
        'image',
        'idgoogle',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function getId()
    {
        return $this->iduser;
    }
    public function getName()
    {
        if ($this->getBlocked() == 1)
            return "Blocked User";
        if ($this->name == null)
            return $this->getUsername();
        else
            return $this->name;
    }

    public function getUsername()
    {
        if ($this->getBlocked() == 1)
            return "Blocked User";
        else
            return $this->username;
    }

    public function getEmail()
    {
        if ($this->getBlocked() == 1)
            return "Blocked User";
        else
            return $this->email;
    }

    public function getDescription()
    {
        if ($this->getBlocked() == 1)
            return "Blocked User";
        if ($this->description == null)
            return "No description";
        else
            return $this->description;
    }

    public function getDateOfEntry()
    {
        if ($this->getBlocked() == 1)
            return "Blocked User";
        else
            return $this->date_of_entry;
    }

    public function getDateOfBirth()
    {
        if ($this->getBlocked() == 1)
            return "Blocked User";
        else
            return $this->date_of_birth;
    }

    public function getImage()
    {
        if ($this->getBlocked() == 1 || $this->image == null)
            return URL::asset('storage/profile/default.png');
        else
            return URL::asset('storage/profile/'.$this->image);
    }

    public function getBlocked()
    {
        return Block::where('iduser', $this->iduser)->exists();
    }
    public function getAdmin()
    {
        return $this->admin;
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'projectmemberships', 'iduser', 'idproject');
    }

    public function belongsToProject(Project $project)
    {
        return Membership::where('iduser', $this->iduser)->where('idproject', $project->idproject)->exists();
    }

    public function followers()
    {
        return $this->hasMany(Follow::class, 'idfollowed', 'iduser');
    }

    public function following()
    {
        return $this->hasMany(Follow::class, 'idfollower', 'iduser');
    }

    public function follows(string $userid)
    {
        return Follow::where('idfollower', $this->iduser)->where('idfollowed', $userid)->exists();
    }

    public function sender()
    {
        return $this->hasMany(DirectMessage::class, 'sender', 'iduser');

    }

    public function receiver()
    {
        return $this->hasMany(DirectMessage::class, 'receiver', 'iduser');

    }

    public function messages()
    {
        return DirectMessage::where('sender', $this->iduser)->orWhere('receiver', $this->iduser)->get();
    }

    public function Favorites()
    {
        return $this->hasMany(Favorite::class, 'iduser', 'iduser');
    }

    public function hasAppeal()
    {
        return Appeal::where('iduser', $this->iduser)->exists();
    }

    public function getAppeal()
    {
        return Appeal::findOrFail($this->iduser);
    }

    public function isCoordinator(string $idproject)
    {
        return Membership::where('idproject', $idproject)->where('iduser', $this->iduser)->where('is_coordinator', true)->exists();
    }
}