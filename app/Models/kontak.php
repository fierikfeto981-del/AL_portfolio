<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    protected $table = 'tbl_kontak';
    public $timestamps = false;
    protected $fillable = ['nama', 'email', 'subjek', 'pesan'];
}