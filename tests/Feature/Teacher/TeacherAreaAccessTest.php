<?php

namespace Tests\Feature\Teacher;

use App\Enums\RoleName;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsSchool;
use Tests\TestCase;

class TeacherAreaAccessTest extends TestCase
{
    use RefreshDatabase, BuildsSchool;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seedRoles();
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/teacher')->assertRedirect(route('login'));
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_admins_and_teachers_cannot_enter_each_others_areas(): void
    {
        $this->actingAs($this->admin())->get('/teacher')->assertForbidden();

        $teacher = $this->primaryTeacher();
        foreach (['/admin', '/admin/teachers', '/admin/students', '/admin/students/import', '/admin/assignments', '/admin/class-teachers'] as $url) {
            $this->actingAs($teacher)->get($url)->assertForbidden();
        }
    }

    public function test_primary_teacher_page_access(): void
    {
        $own = $this->primaryClass('Primary 1');
        $other = $this->primaryClass('Primary 2');
        $jss = $this->secondaryClass();
        $teacher = $this->primaryTeacher($own);
        $mathP = $this->subject('MTH-P', 'primary');
        $physics = $this->subject('PHY-S', 'secondary');

        $this->actingAs($teacher);

        $this->get(route('teacher.classes.show', $own))->assertOk();
        $this->get(route('teacher.classes.show', $other))->assertForbidden();
        $this->get(route('teacher.classes.show', $jss))->assertForbidden();

        $this->get(route('teacher.classes.subject', [$own, $mathP]))->assertOk();
        $this->get(route('teacher.classes.subject', [$own, $physics]))->assertForbidden();
        $this->get(route('teacher.classes.subject', [$other, $mathP]))->assertForbidden();
    }

    public function test_secondary_teacher_page_access(): void
    {
        $jss1 = $this->secondaryClass('JSS 1');
        $jss2 = $this->secondaryClass('JSS 2');
        $primary = $this->primaryClass();
        $teacher = $this->secondaryTeacher();
        $physics = $this->subject('PHY-S', 'secondary');
        $chemistry = $this->subject('CHM-S', 'secondary');
        $this->assign($teacher, $jss1, $physics);

        $this->actingAs($teacher);

        $this->get(route('teacher.classes.subject', [$jss1, $physics]))->assertOk();
        $this->get(route('teacher.classes.subject', [$jss1, $chemistry]))->assertForbidden();
        $this->get(route('teacher.classes.subject', [$jss2, $physics]))->assertForbidden();
        $this->get(route('teacher.classes.subject', [$primary, $physics]))->assertForbidden();

        $this->get(route('teacher.classes.show', $jss1))->assertOk();
        $this->get(route('teacher.classes.show', $jss2))->assertForbidden();
        $this->get(route('teacher.classes.show', $primary))->assertForbidden();
    }

    public function test_dashboard_shows_only_the_teachers_own_classes(): void
    {
        $own = $this->primaryClass('Primary 1');
        $this->primaryClass('Primary 2');
        $teacher = $this->primaryTeacher($own);

        $this->actingAs($teacher)->get('/teacher')
            ->assertOk()
            ->assertSee('Primary 1')
            ->assertDontSee('Primary 2');

        $jss1 = $this->secondaryClass('JSS 1');
        $this->secondaryClass('JSS 2');
        $secondary = $this->secondaryTeacher();
        $this->assign($secondary, $jss1, $this->subject('PHY-S', 'secondary'));

        $this->actingAs($secondary)->get('/teacher')
            ->assertOk()
            ->assertSee('JSS 1')
            ->assertDontSee('JSS 2');

        $nobody = $this->primaryTeacher();
        $this->actingAs($nobody)->get('/teacher')->assertOk()->assertSee('not been assigned');
    }

    public function test_dashboard_redirects_each_role_to_its_own_area(): void
    {
        $this->actingAs($this->admin())->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($this->primaryTeacher())->get('/dashboard')->assertRedirect(route('teacher.dashboard'));
    }

    public function test_disabled_teacher_is_signed_out(): void
    {
        $class = $this->primaryClass();
        $teacher = $this->primaryTeacher($class);
        $teacher->update(['is_active' => false]);

        $this->actingAs($teacher)->get('/teacher')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_teacher_with_a_temporary_password_must_change_it_first(): void
    {
        $teacher = $this->makeUser(RoleName::PrimaryClassTeacher, ['must_change_password' => true]);

        $this->actingAs($teacher)->get('/teacher')->assertRedirect(route('profile.edit'));
        $this->actingAs($teacher)->get(route('profile.edit'))->assertOk();
    }
}