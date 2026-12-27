<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_students(): void
    {
        $student = Student::create([
            'name' => 'Taylor Student',
            'email' => 'taylor@example.test',
            'phone' => '555-0101',
        ]);

        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee($student->name)
            ->assertSee($student->email);
    }

    public function test_create_renders_the_reusable_student_form(): void
    {
        $this->get(route('students.create'))
            ->assertOk()
            ->assertSee('name="email"', false)
            ->assertSee('name="date_of_birth"', false);
    }

    public function test_store_creates_a_student_and_flashes_success(): void
    {
        $response = $this->post(route('students.store'), $this->validStudentAttributes());

        $response->assertRedirectToRoute('students.index')
            ->assertSessionHas('success', 'Student Morgan Student created successfully.');

        $this->assertDatabaseHas('students', [
            'name' => 'Morgan Student',
            'email' => 'morgan@example.test',
        ]);

        $this->withSession(['success' => 'Student Morgan Student created successfully.'])
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Student Morgan Student created successfully.');
    }

    public function test_show_and_edit_render_the_bound_student(): void
    {
        $student = Student::create($this->validStudentAttributes());

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee($student->name);

        $this->get(route('students.edit', $student))
            ->assertOk()
            ->assertSee('value="'.$student->email.'"', false);
    }

    public function test_missing_student_binding_returns_not_found(): void
    {
        $this->get(route('students.show', 999))
            ->assertNotFound();
    }

    public function test_update_accepts_the_current_email_and_persists_changes(): void
    {
        $student = Student::create($this->validStudentAttributes());
        $updatedAttributes = [
            ...$this->validStudentAttributes(),
            'name' => 'Updated Student',
        ];

        $this->put(route('students.update', $student), $updatedAttributes)
            ->assertRedirectToRoute('students.show', ['student' => $student->getKey()])
            ->assertSessionHas('success', 'Student updated successfully.');

        $this->assertDatabaseHas('students', [
            'id' => $student->getKey(),
            'name' => 'Updated Student',
            'email' => 'morgan@example.test',
        ]);
    }

    public function test_update_rejects_another_students_email_without_changing_the_student(): void
    {
        $student = Student::create($this->validStudentAttributes());
        Student::create([
            'name' => 'Other Student',
            'email' => 'other@example.test',
            'phone' => '555-0102',
        ]);

        $this->put(route('students.update', $student), [
            ...$this->validStudentAttributes(),
            'name' => 'Should Not Be Saved',
            'email' => 'other@example.test',
        ])->assertInvalid(['email']);

        $this->assertDatabaseHas('students', [
            'id' => $student->getKey(),
            'name' => 'Morgan Student',
            'email' => 'morgan@example.test',
        ]);
    }

    public function test_store_renders_validation_errors_and_old_input(): void
    {
        $response = $this->from(route('students.create'))->post(route('students.store'), [
            'name' => 'Draft Student',
            'email' => 'not-an-email',
            'phone' => '',
        ]);

        $response->assertRedirectToRoute('students.create')
            ->assertInvalid(['email', 'phone'])
            ->assertSessionHasInput('name', 'Draft Student');

        $sessionCookie = $response->getCookie(config('session.cookie'), false);
        $this->assertNotNull($sessionCookie);

        $this->withUnencryptedCookie(config('session.cookie'), $sessionCookie->getValue())
            ->get(route('students.create'))
            ->assertOk()
            ->assertSee('Please correct the following errors:')
            ->assertSee('value="Draft Student"', false);

        $this->assertDatabaseMissing('students', [
            'email' => 'not-an-email',
        ]);
    }

    public function test_destroy_deletes_the_student(): void
    {
        $student = Student::create($this->validStudentAttributes());

        $this->delete(route('students.destroy', $student))
            ->assertRedirectToRoute('students.index')
            ->assertSessionHas('success', 'Student deleted successfully.');

        $this->assertDatabaseMissing('students', [
            'id' => $student->getKey(),
        ]);
    }

    private function validStudentAttributes(): array
    {
        return [
            'name' => 'Morgan Student',
            'email' => 'morgan@example.test',
            'phone' => '555-0100',
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-01-15',
        ];
    }
}
