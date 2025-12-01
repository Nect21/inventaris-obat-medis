<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRoleUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_user_role()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create(['role' => 'petugas']);

        $response = $this->actingAs($admin)->put(route('admin.users.update', $petugas), [
            'name' => $petugas->name,
            'email' => $petugas->email,
            'role' => 'admin', // Change from petugas to admin
        ]);

        $response->assertRedirect(route('admin.users.index'));
        
        // Verify the role was actually updated
        $this->assertEquals('admin', $petugas->fresh()->role);
    }

    public function test_admin_can_downgrade_admin_to_petugas()
    {
        $admin1 = User::factory()->create(['role' => 'admin']);
        $admin2 = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin1)->put(route('admin.users.update', $admin2), [
            'name' => $admin2->name,
            'email' => $admin2->email,
            'role' => 'petugas', // Change from admin to petugas
        ]);

        $response->assertRedirect(route('admin.users.index'));
        
        // Verify the role was actually updated
        $this->assertEquals('petugas', $admin2->fresh()->role);
    }
}
