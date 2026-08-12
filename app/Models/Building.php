<?php
declare(strict_types=1); namespace App\Models;use Illuminate\Database\Eloquent\Model;use Illuminate\Database\Eloquent\SoftDeletes;use Illuminate\Database\Eloquent\Relations\HasMany;final class Building extends Model{use SoftDeletes;protected $guarded=[];protected function casts():array{return ['is_active'=>'boolean'];}public function floors():HasMany{return $this->hasMany(Floor::class);}}
