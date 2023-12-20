<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Project;

class Membership extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'projectmemberships';
    protected $fillable = [
        'iduser', 'idproject', 'is_coordinator'
    ];
    protected $primaryKey = 'idmembership';

    public function user()
    {
        return User::find($this->user_id);
    }

    public function project()
    {
        return Project::find($this->project_id);
    }

    public function getId()
    {
        return $this->idmembership;
    }

    public function getIdUser()
    {
        return $this->iduser;
    }
    public function getUser()
{
    return User::findOrFail($this->iduser);
}
}
