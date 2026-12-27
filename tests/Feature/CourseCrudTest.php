<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_courses(): void
    {
        $course = Course::create($this->validCourseAttributes());

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee($course->name)
            ->assertSee($course->difficulty);
    }

    public function test_create_renders_the_reusable_course_form(): void
    {
        $this->get(route('courses.create'))
            ->assertOk()
            ->assertSee('name="duration"', false)
            ->assertSee('name="difficulty"', false)
            ->assertSee('name="is_active"', false);
    }

    public function test_store_creates_a_course_and_flashes_success(): void
    {
        $response = $this->post(route('courses.store'), $this->validCourseAttributes());

        $response->assertRedirectToRoute('courses.index')
            ->assertSessionHas('success', 'Course Web Development created successfully.');

        $this->assertDatabaseHas('courses', [
            'name' => 'Web Development',
            'difficulty' => 'Medium',
            'is_active' => 1,
        ]);

        $this->withSession(['success' => 'Course Web Development created successfully.'])
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Course Web Development created successfully.');
    }

    public function test_show_and_edit_render_the_bound_course(): void
    {
        $course = Course::create($this->validCourseAttributes());

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee($course->name);

        $this->get(route('courses.edit', $course))
            ->assertOk()
            ->assertSee('value="'.$course->name.'"', false);
    }

    public function test_missing_course_binding_returns_not_found(): void
    {
        $this->get(route('courses.show', 999))
            ->assertNotFound();
    }

    public function test_update_persists_course_changes(): void
    {
        $course = Course::create($this->validCourseAttributes());

        $this->put(route('courses.update', $course), [
            ...$this->validCourseAttributes(),
            'name' => 'Updated Course',
            'is_active' => '0',
        ])->assertRedirectToRoute('courses.show', ['course' => $course->getKey()])
            ->assertSessionHas('success', 'Course updated successfully.');

        $this->assertDatabaseHas('courses', [
            'id' => $course->getKey(),
            'name' => 'Updated Course',
            'is_active' => 0,
        ]);
    }

    public function test_store_renders_validation_errors_and_old_input(): void
    {
        $response = $this->from(route('courses.create'))->post(route('courses.store'), [
            'name' => 'Draft Course',
            'description' => str_repeat('x', 5001),
            'duration' => 0,
            'fee' => -1,
            'difficulty' => 'Expert',
            'is_active' => 'invalid',
        ]);

        $response->assertRedirectToRoute('courses.create')
            ->assertInvalid(['description', 'duration', 'fee', 'difficulty', 'is_active'])
            ->assertSessionHasInput('name', 'Draft Course');

        $sessionCookie = $response->getCookie(config('session.cookie'), false);
        $this->assertNotNull($sessionCookie);

        $this->withUnencryptedCookie(config('session.cookie'), $sessionCookie->getValue())
            ->get(route('courses.create'))
            ->assertOk()
            ->assertSee('Please correct the following errors:')
            ->assertSee('value="Draft Course"', false);

        $this->assertDatabaseMissing('courses', [
            'name' => 'Draft Course',
        ]);
    }

    public function test_destroy_deletes_the_course(): void
    {
        $course = Course::create($this->validCourseAttributes());

        $this->delete(route('courses.destroy', $course))
            ->assertRedirectToRoute('courses.index')
            ->assertSessionHas('success', 'Course deleted successfully.');

        $this->assertDatabaseMissing('courses', [
            'id' => $course->getKey(),
        ]);
    }

    private function validCourseAttributes(): array
    {
        return [
            'name' => 'Web Development',
            'description' => 'An introductory web development course.',
            'duration' => 12,
            'fee' => '1500.00',
            'difficulty' => 'Medium',
            'is_active' => '1',
        ];
    }
}
