<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_can_create_a_department_with_description(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/departments', [
                'name' => 'Cardiology',
                'slug' => 'cardiology',
                'description' => 'Heart care',
            ])
            ->assertRedirect(route('departments.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('departments', [
            'name' => 'Cardiology',
            'slug' => 'cardiology',
            'description' => 'Heart care',
        ]);
    }

    public function test_admin_can_create_a_department_without_description(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/departments', [
                'name' => 'Neurology',
                'slug' => 'neurology',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('departments', [
            'slug' => 'neurology',
            'description' => null,
        ]);
    }

    public function test_duplicate_slug_is_rejected(): void
    {
        Department::factory()->create(['slug' => 'cardiology']);

        $this->actingAs($this->admin)
            ->post('/admin/departments', [
                'name' => 'Cardiology 2',
                'slug' => 'cardiology',
            ])
            ->assertSessionHasErrors('slug');

        $this->assertDatabaseCount('departments', 1);
    }

    public function test_invalid_slug_format_is_rejected(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/departments', [
                'name' => 'Cardiology',
                'slug' => 'Cardiology Care!',
            ])
            ->assertSessionHasErrors('slug');

        $this->assertDatabaseCount('departments', 0);
    }

    public function test_admin_can_view_update_and_delete_a_department(): void
    {
        $department = Department::factory()->create([
            'name' => 'Cardiology',
            'slug' => 'cardiology',
            'description' => 'Old description',
        ]);

        $this->actingAs($this->admin)
            ->get("/admin/departments/{$department->id}")
            ->assertOk()
            ->assertSee('Cardiology');

        // Keeping the same slug on update must not trip the unique rule.
        $this->actingAs($this->admin)
            ->put("/admin/departments/{$department->id}", [
                'name' => 'Cardiology & Heart Care',
                'slug' => 'cardiology',
                'description' => 'New description',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'name' => 'Cardiology & Heart Care',
            'description' => 'New description',
        ]);

        $this->actingAs($this->admin)
            ->delete("/admin/departments/{$department->id}")
            ->assertRedirect(route('departments.index'));

        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    }

    public function test_updating_to_another_departments_slug_is_rejected(): void
    {
        Department::factory()->create(['slug' => 'cardiology']);
        $neurology = Department::factory()->create(['slug' => 'neurology']);

        $this->actingAs($this->admin)
            ->put("/admin/departments/{$neurology->id}", [
                'name' => 'Neurology',
                'slug' => 'cardiology',
            ])
            ->assertSessionHasErrors('slug');
    }

    public function test_missing_department_returns_404(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/departments/999999')
            ->assertNotFound();

        $this->actingAs($this->admin)
            ->get('/admin/departments/999999/edit')
            ->assertNotFound();
    }
}
