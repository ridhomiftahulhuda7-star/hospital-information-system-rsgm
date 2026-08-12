<?php
declare(strict_types=1); namespace App\Models;
use Illuminate\Database\Eloquent\Model;use Illuminate\Database\Eloquent\SoftDeletes;use Illuminate\Database\Eloquent\Relations\HasMany;
final class Patient extends Model{use SoftDeletes;protected $guarded=[];protected function casts():array{return ['birth_date'=>'date'];}public function outpatientVisits():HasMany{return $this->hasMany(OutpatientVisit::class);}public function admissions():HasMany{return $this->hasMany(InpatientAdmission::class);}public function getAgeAttribute():int{return $this->birth_date->age;}}
