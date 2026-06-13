<?php

namespace App\Models;

use App\Models\{Order, Product, Follow, Message, Notification};
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'vendor_phone',
        'whatsapp_phone',
        'payment_account',
        'ville',
        'adresse',
        'role',
        'profile_photo',
        'password',
        'verification_code',
    ];

    /**
     * Les attributs qui doivent être cachés pour la sérialisation.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'vendor_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Les vendeurs que cet utilisateur suit (pour les clients)
     */
    public function following()
    {
        return $this->belongsToMany(User::class, 'follows', 'user_id', 'vendor_id');
    }

    /**
     * Les clients qui suivent cet utilisateur (pour les vendeurs)
     */
    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'vendor_id', 'user_id');
    }

    /**
     * Vérifie si cet utilisateur suit un vendeur spécifique
     */
    public function isFollowing(User $vendor)
    {
        return $this->following()->where('vendor_id', $vendor->id)->exists();
    }

    /**
     * Messages envoyés par cet utilisateur
     */
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Messages reçus par cet utilisateur
     */
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    /**
     * Notifications de cet utilisateur
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Messages non lus reçus
     */
    public function unreadMessages()
    {
        return $this->receivedMessages()->unread();
    }

    /**
     * Notifications non lues
     */
    public function unreadNotifications()
    {
        return $this->notifications()->unread();
    }
}