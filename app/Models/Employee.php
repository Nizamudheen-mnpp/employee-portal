<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use SoftDeletes;
    protected $fillable = ['first_name','last_name','willing_to_work'];
    protected $appends = ['name'];


    protected function firstName(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => ucfirst($value),
            set: fn (string $value) => ucfirst($value),
        );
    }
    protected function lastName(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => ucfirst($value),
            set: fn (string $value) => ucfirst($value),
        );
    }
    public function getNameAttribute()
    {
    return $this->first_name . " " . $this->last_name;
    }
    public function getWillingToWorkAttribute()
    {
        $value = $this->attributes['willing_to_work'] ?? false;

        return $value == true ? 'Yes' : 'No';
    }

    public function languages(){
        return $this->belongsToMany(Language::class);
    }

}
