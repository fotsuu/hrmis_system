<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name', 'middle_name', 'last_name', 'gender', 'birthdate', 
        'place_of_birth', 'nationality', 'email', 'phone_number', 
        'emergency_contact_name', 'emergency_contact_phone', 
        'position_id', 'status', 'photo'
    ];

    public function position() { return $this->belongsTo(Position::class); }
    public function addresses() { return $this->hasMany(Address::class); }
    public function attendance() { return $this->hasMany(Attendance::class); }
    public function dailyWages() { return $this->hasMany(DailyWage::class); }
    public function payslips() { return $this->hasMany(Payslip::class); }
    public function deductions() { return $this->hasMany(Deduction::class); }
    public function allowances() { return $this->hasMany(Allowance::class); }
}
