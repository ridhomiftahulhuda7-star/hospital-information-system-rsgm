<?php
declare(strict_types=1); namespace App\Models; use Illuminate\Database\Eloquent\Model;use Illuminate\Database\Eloquent\Relations\HasMany; final class Specialty extends Model{protected $guarded=[];protected function casts():array{return ['is_active'=>'boolean'];}public function doctors():HasMany{return $this->hasMany(Doctor::class);}}
