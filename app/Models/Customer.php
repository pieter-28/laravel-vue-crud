<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
      'id_user',
      'id_card_number',
      'id_card_file',
      'date_of_birth',
      'gender',
      'status',
      'address',
      'verified_at'
    ];
}
