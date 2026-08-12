<?php
declare(strict_types=1); namespace App\Models;use Illuminate\Database\Eloquent\Model;use Illuminate\Database\Eloquent\Relations\HasMany;final class FacilityCatalog extends Model{protected $guarded=[];protected function casts():array{return ['is_active'=>'boolean'];}public function roomFacilities():HasMany{return $this->hasMany(RoomFacility::class);}}
