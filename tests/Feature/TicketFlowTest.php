<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TicketFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_tickets_and_filter_by_category(): void
    {
        $user = User::create([
            "name" => "Alya Demo",
            "email" => "alya@example.test",
            "password" => Hash::make("Latihan-123!"),
        ]);

        $jaringan = Category::create(["name" => "Jaringan"]);
        $akun = Category::create(["name" => "Akun"]);

        Ticket::create([
            "user_id" => $user->id,
            "category_id" => $jaringan->id,
            "title" => "WiFi Lab Terputus",
            "description" => "Detail gangguan jaringan.",
            "priority" => "high",
            "status" => "open",
        ]);

        Ticket::create([
            "user_id" => $user->id,
            "category_id" => $akun->id,
            "title" => "Reset Password Portal",
            "description" => "Detail gangguan akun.",
            "priority" => "low",
            "status" => "open",
        ]);

        $response = $this->get("/tickets?category_id=" . $jaringan->id);

        $response->assertStatus(200);
        $response->assertSee("WiFi Lab Terputus");
        $response->assertDontSee("Reset Password Portal");
    }

    public function test_guest_is_redirected_to_login_when_creating_ticket(): void
    {
        $this->get("/tickets/create")->assertRedirect("/login");
    }

    public function test_other_user_cannot_edit_own_ticket_and_gets_403(): void
    {
        $alya = User::create([
            "name" => "Alya Demo",
            "email" => "alya@example.test",
            "password" => Hash::make("Latihan-123!"),
        ]);

        $bima = User::create([
            "name" => "Bima Demo",
            "email" => "bima@example.test",
            "password" => Hash::make("Latihan-123!"),
        ]);

        $category = Category::create(["name" => "Perangkat"]);

        $ticket = Ticket::create([
            "user_id" => $alya->id,
            "category_id" => $category->id,
            "title" => "PC Lab Error",
            "description" => "Layar blank.",
            "priority" => "medium",
            "status" => "open",
        ]);

        $this->actingAs($bima)
            ->get("/tickets/" . $ticket->id . "/edit")
            ->assertStatus(403);
    }

    public function test_owner_can_update_and_delete_own_ticket(): void
    {
        $alya = User::create([
            "name" => "Alya Demo",
            "email" => "alya@example.test",
            "password" => Hash::make("Latihan-123!"),
        ]);

        $category = Category::create(["name" => "Perangkat"]);

        $ticket = Ticket::create([
            "user_id" => $alya->id,
            "category_id" => $category->id,
            "title" => "PC Lab Error",
            "description" => "Layar blank.",
            "priority" => "medium",
            "status" => "open",
        ]);

        $this->actingAs($alya)
            ->put("/tickets/" . $ticket->id, [
                "title" => "PC Lab Diperbaiki",
                "category_id" => $category->id,
                "priority" => "medium",
                "status" => "closed",
                "description" => "Sudah normal kembali.",
            ])
            ->assertRedirect("/tickets/" . $ticket->id);

        $this->assertDatabaseHas("tickets", [
            "id" => $ticket->id,
            "title" => "PC Lab Diperbaiki",
            "status" => "closed",
        ]);

        $this->actingAs($alya)
            ->delete("/tickets/" . $ticket->id)
            ->assertRedirect("/tickets");

        $this->assertDatabaseMissing("tickets", ["id" => $ticket->id]);
    }
}
