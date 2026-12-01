<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'group_id',
        'firstName',
        'middleName',
        'lastName',
        'email',
        'phone',
        'birthDate',
        'isActive',
    ];

    protected function casts():array
    {
        return[
            'isActive'=>'boolean',
            'birthDate'=>'date',

        ];
    }

        public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    protected function fullName(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            get: fn() => "{$this->firstName} {$this->secondName}",
        );
    }
}
