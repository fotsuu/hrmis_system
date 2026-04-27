<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'address_type', 'street', 'city', 
        'barangay', 'province', 'postal_code', 'country'
    ];

    public function employee() { return $this->belongsTo(Employee::class); }
}
