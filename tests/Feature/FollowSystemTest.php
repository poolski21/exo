<?php

use App\Models\User;
use App\Models\Follow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FollowSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_follow_record_can_be_created_directly()
    {
        // Créer un client et un vendeur
        $client = User::factory()->create(['role' => 'client']);
        $vendor = User::factory()->create(['role' => 'vendeur']);

        // Créer directement un follow record
        Follow::create([
            'user_id' => $client->id,
            'vendor_id' => $vendor->id,
        ]);

        // Vérifier que le record existe en base de données
        $this->assertDatabaseHas('follows', [
            'user_id' => $client->id,
            'vendor_id' => $vendor->id,
        ]);

        // Vérifier que isFollowing fonctionne
        $client->refresh();
        $this->assertTrue($client->isFollowing($vendor));
    }

    public function test_user_can_follow_vendor()
    {
        // Créer un client et un vendeur
        $client = User::factory()->create(['role' => 'client']);
        $vendor = User::factory()->create(['role' => 'vendeur']);

        // Vérifier que les utilisateurs sont créés
        $this->assertNotNull($client->id);
        $this->assertNotNull($vendor->id);
        $this->assertEquals('client', $client->role);
        $this->assertEquals('vendeur', $vendor->role);

        // Le client suit le vendeur
        $response = $this->actingAs($client)
            ->withSession(['_token' => 'test_csrf_token'])
            ->post(route('follow.vendor', $vendor), ['_token' => 'test_csrf_token']);

        // Vérifier la réponse
        $response->assertRedirect();
        
        // Vérifier directement en base de données
        $this->assertDatabaseHas('follows', [
            'user_id' => $client->id,
            'vendor_id' => $vendor->id,
        ]);

        // Rafraîchir les modèles pour obtenir les données à jour de la base de données
        $client->refresh();
        $vendor->refresh();

        // Vérifier que la relation de suivi existe
        $this->assertTrue($client->isFollowing($vendor));

        // Vérifier le nombre de followers
        $this->assertEquals(1, $vendor->followers()->count());
        $this->assertEquals(1, $client->following()->count());
    }

    public function test_user_can_unfollow_vendor()
    {
        // Créer un client et un vendeur
        $client = User::factory()->create(['role' => 'client']);
        $vendor = User::factory()->create(['role' => 'vendeur']);

        // Créer une relation de suivi
        Follow::create([
            'user_id' => $client->id,
            'vendor_id' => $vendor->id,
        ]);

        // Le client ne suit plus le vendeur
        $response = $this->actingAs($client)
            ->withSession(['_token' => 'test_csrf_token'])
            ->delete(route('unfollow.vendor', $vendor), ['_token' => 'test_csrf_token']);

        // Rafraîchir les modèles pour obtenir les données à jour de la base de données
        $client->refresh();
        $vendor->refresh();

        $response->assertRedirect();

        // Vérifier que la relation de suivi n'existe plus
        $this->assertFalse($client->isFollowing($vendor));
        $this->assertDatabaseMissing('follows', [
            'user_id' => $client->id,
            'vendor_id' => $vendor->id,
        ]);

        // Vérifier le nombre de followers
        $this->assertEquals(0, $vendor->followers()->count());
        $this->assertEquals(0, $client->following()->count());
    }

    public function test_vendor_can_see_follower_count()
    {
        // Créer un vendeur et plusieurs clients
        $vendor = User::factory()->create(['role' => 'vendeur']);
        $clients = User::factory()->count(3)->create(['role' => 'client']);

        // Les clients suivent le vendeur
        foreach ($clients as $client) {
            Follow::create([
                'user_id' => $client->id,
                'vendor_id' => $vendor->id,
            ]);
        }

        // Vérifier le nombre de followers
        $this->assertEquals(3, $vendor->followers()->count());
    }
}