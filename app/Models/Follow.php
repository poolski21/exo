<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Follow extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vendor_id',
    ];

    /**
     * L'utilisateur qui suit (follower)
     */
    public function follower()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Le vendeur suivi (followed)
     */
    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
}
