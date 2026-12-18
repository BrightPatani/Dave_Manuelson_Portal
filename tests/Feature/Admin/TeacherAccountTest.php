<?php

namespace Tests\Feature\Admin;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\BuildsSchool;
use Tests\TestCase;

class TeacherAccountTest extends TestCase
{
    use RefreshDatabase, BuildsSchool;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRoles();
    }

    public function test_admin_creates_a_teacher_with_a_dma_temporary_password(): void
    {
        $response = $this->actingAs($this->admin())->post(route('admin.teachers.store'), [
            'name' => 'Ada Obi',
            'email' => 'ada@school.test',
            'role' => RoleName::PrimaryClassTeacher->value,
        ]);

        $response->assertRedirect(route('admin.teachers.index'))->assertSessionHas('credentials');

        $teacher = User::where('email', 'ada@school.test')->firstOrFail();
        $this->assertTrue($teacher->hasRole(RoleName::PrimaryClassTeacher->value));
        $this->assertTrue($teacher->is_active);
        $this->assertTrue($teacher->must_change_password);

        $password = session('credentials')['password'];
        $this->assertMatchesRegularExpression('/^DMA-[A-HJ-NP-Z2-9]{8}$/', $password);
        $this->assertTrue(Hash::check($password, $teacher->password));
    }

    public function test_duplicate_emails_are_rejected(): void
    {
        $existing = $this->primaryTeacher();

        $this->actingAs($this->admin())->post(route('admin.teachers.store'), [
            'name' => 'Someone Else',
            'email' => $existing->email,
            'role' => RoleName::SecondarySubjectTeacher->value,
        ])->assertSessionHasErrors('email');
    }

    public function test_resetting_a_password_forces_a_change_and_issues_a_new_one(): void
    {
        $teacher = $this->primaryTeacher();
        $before = $teacher->password;

        $this->actingAs($this->admin())
            ->post(route('admin.teachers.reset-password', $teacher))
            ->assertSessionHas('credentials');

        $teacher->refresh();
        $this->assertTrue($teacher->must_change_password);
        $this->assertNotSame($before, $teacher->password);
        $this->assertMatchesRegularExpression('/^DMA-/', session('credentials')['password']);
    }

    public function test_a_teacher_can_be_disabled_and_enabled(): void
    {
        $teacher = $this->primaryTeacher();
        $this->actingAs($this->admin());

        $this->post(route('admin.teachers.toggle-active', $teacher));
        $this->assertFalse($teacher->fresh()->is_active);

        $this->post(route('admin.teachers.toggle-active', $teacher));
        $this->assertTrue($teacher->fresh()->is_active);
    }

    public function test_role_cannot_change_while_the_teacher_has_a_class(): void
    {
        $class = $this->primaryClass();
        $teacher = $this->primaryTeacher($class);

        $this->actingAs($this->admin())->put(route('admin.teachers.update', $teacher), [
            'name' => $teacher->name,
            'email' => $teacher->email,
            'role' => RoleName::SecondarySubjectTeacher->value,
        ])->assertSessionHas('error');

        $this->assertTrue($teacher->fresh()->hasRole(RoleName::PrimaryClassTeacher->value));
    }

    public function test_the_teacher_screens_cannot_touch_an_admin_account(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.teachers.toggle-active', $admin))->assertNotFound();
        $this->assertTrue($admin->fresh()->is_active);
    }
}