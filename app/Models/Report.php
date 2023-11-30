<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'reports';
    protected $primaryKey = 'idreport';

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
        'target',
        'idproject',
        'iduser',
        'idreporter',
    ];

    public function getId(): int
    {
        return $this->idreport;
    }

    public function getIdUser(): int
    {
        return $this->iduser;
    }

    public function getIdProject(): int
    {
        return $this->idproject;
    }

    public function getIdReporter(): int
    {
        return $this->idreporter;
    }
}
