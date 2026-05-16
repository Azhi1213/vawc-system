<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangayOfficial extends Model
{
    protected $table = 'barangay_officials'; // Optional if table name follows Laravel conventions
    
    protected $fillable = [
        'name', 'position', 'contact_number', 'email'
    ];
    
    // Your model methods here
}