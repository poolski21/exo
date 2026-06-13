<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Message;
use App\Models\Notification;
use App\Models\User;

class MessagesAndNotificationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer quelques messages de test
        $users = User::all();

        if ($users->count() >= 2) {
            // Message entre deux utilisateurs
            Message::create([
                'sender_id' => $users->first()->id,
                'receiver_id' => $users->skip(1)->first()->id,
                'subject' => 'Bienvenue sur SportShop',
                'content' => 'Bonjour ! Je suis ravi de vous accueillir sur notre plateforme. N\'hésitez pas si vous avez des questions.',
                'is_read' => false,
            ]);

            Message::create([
                'sender_id' => $users->skip(1)->first()->id,
                'receiver_id' => $users->first()->id,
                'subject' => 'Merci pour l\'accueil',
                'content' => 'Merci beaucoup pour votre message de bienvenue. Je vais explorer les produits disponibles.',
                'is_read' => true,
            ]);
        }

        // Créer quelques notifications de test
        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'type' => 'welcome',
                'title' => 'Bienvenue sur SportShop',
                'message' => 'Bienvenue sur SportShop ! Découvrez nos produits sportifs de qualité.',
                'is_read' => false,
            ]);

            if ($user->role === 'vendeur') {
                Notification::create([
                    'user_id' => $user->id,
                    'type' => 'vendor_info',
                    'title' => 'Guide du vendeur',
                    'message' => 'Consultez notre guide pour optimiser vos ventes sur la plateforme.',
                    'is_read' => false,
                ]);
            }
        }
    }
}