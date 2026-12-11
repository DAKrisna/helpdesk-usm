<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TicketApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_requires_authentication(): void
    {
        $this->getJson("/api/tickets")->assertStatus(401);
        $this->postJson("/api/tickets", [])->assertStatus(401);
    }

    public function test_authenticated_user_can_list_and_show_tickets(): void
    {
        $user = User::create([
            "name" => "Alya Demo",
            "email" => "alya@example.test",
            "password" => Hash::make("Latihan-123!"),
        ]);

        $category = Category::create(["name" => "Jaringan"]);

        $ticket = Ticket::create([
            "user_id" => $user->id,
            "category_id" => $category->id,
            "title" => "WiFi Gedung Utama Lambat",
            "description" => "Latensi tinggi saat jam sibuk.",
            "priority" => "high",
            "status" => "open",
        ]);

        $this->actingAs($user)
            ->getJson("/api/tickets")
            ->assertStatus(200)
            ->assertSee("WiFi Gedung Utama Lambat");

        $this->actingAs($user)
            ->getJson("/api/tickets/" . $ticket->id)
            ->assertStatus(200)
            ->assertSee("WiFi Gedung Utama Lambat");
    }

    public function test_authenticated_user_can_store_ticket_and_validates_payload(): void
    {
        $user = User::create([
            "name" => "Alya Demo",
            "email" => "alya@example.test",
            "password" => Hash::make("Latihan-123!"),
        ]);

        $category = Category::create(["name" => "Akun"]);

        $this->actingAs($user)
            ->postJson("/api/tickets", [])
            ->assertStatus(422);

        $this->actingAs($user)
            ->postJson("/api/tickets", [
                "title" => "Reset Akun SIAKAD",
                "category_id" => $category->id,
                "priority" => "medium",
                "description" => "Lupa password akun mahasiswa.",
            ])
            ->assertStatus(201);

        $this->assertDatabaseHas("tickets", [
            "title" => "Reset Akun SIAKAD",
            "status" => "open",
        ]);
    }
}
