<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\Department;
use App\Models\Position;
use App\Models\PerformanceReview;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerformanceReviewTest extends TestCase
{
    use RefreshDatabase;

    private Shift $shift;
    private Department $deptIT;
    private Department $deptHRD;
    private Position $positionDev;
    private Position $positionMgr;
    private User $karyawanUser1;
    private User $karyawanUser2;
    private User $managerUser;
    private User $hrdUser;
    
    private Employee $empKaryawan1;
    private Employee $empKaryawan2;
    private Employee $empManager;
    private Employee $empHrd;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Setup Shift
        $this->shift = Shift::create([
            'name' => 'Regular Shift',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
        ]);

        // 2. Setup Departments
        $this->deptIT = Department::create([
            'name' => 'IT Division',
            'description' => 'Information Technology'
        ]);

        $this->deptHRD = Department::create([
            'name' => 'HRD Division',
            'description' => 'Human Resources Department'
        ]);

        // 3. Setup Positions
        $this->positionDev = Position::create([
            'name' => 'Developer',
            'basic_salary' => 6000000.00,
            'allowance' => 1000000.00
        ]);

        $this->positionMgr = Position::create([
            'name' => 'IT Manager',
            'basic_salary' => 12000000.00,
            'allowance' => 3000000.00
        ]);

        // 4. Setup Karyawan 1 (IT Department)
        $this->karyawanUser1 = User::create([
            'name' => 'Karyawan IT Satu',
            'email' => 'karyawan1@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
        $this->empKaryawan1 = Employee::create([
            'user_id' => $this->karyawanUser1->id,
            'department_id' => $this->deptIT->id,
            'position_id' => $this->positionDev->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-IT-001',
            'name' => $this->karyawanUser1->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // 5. Setup Karyawan 2 (HRD Department)
        $this->karyawanUser2 = User::create([
            'name' => 'Karyawan HRD Dua',
            'email' => 'karyawan2@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
        $this->empKaryawan2 = Employee::create([
            'user_id' => $this->karyawanUser2->id,
            'department_id' => $this->deptHRD->id,
            'position_id' => $this->positionDev->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-HRD-001',
            'name' => $this->karyawanUser2->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // 6. Setup Manager (IT Department)
        $this->managerUser = User::create([
            'name' => 'Manager IT',
            'email' => 'manager@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
        ]);
        $this->empManager = Employee::create([
            'user_id' => $this->managerUser->id,
            'department_id' => $this->deptIT->id,
            'position_id' => $this->positionMgr->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-IT-MGR',
            'name' => $this->managerUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // 7. Setup HRD Admin
        $this->hrdUser = User::create([
            'name' => 'Admin HRD',
            'email' => 'admin@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'admin_hrd',
        ]);
        $this->empHrd = Employee::create([
            'user_id' => $this->hrdUser->id,
            'department_id' => $this->deptHRD->id,
            'position_id' => $this->positionMgr->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-HRD-MGR',
            'name' => $this->hrdUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);
    }

    /**
     * Guest cannot access performance reviews
     */
    public function test_guests_cannot_access_performance_reviews(): void
    {
        $this->get(route('performance-reviews.index'))->assertRedirect(route('login'));
        $this->get(route('performance-reviews.create'))->assertRedirect(route('login'));
        $this->post(route('performance-reviews.store'))->assertRedirect(route('login'));
    }

    /**
     * Karyawan can only see their own performance review
     */
    public function test_karyawan_can_only_see_own_reviews(): void
    {
        // Review for Karyawan 1 (IT)
        $review1 = PerformanceReview::create([
            'employee_id' => $this->empKaryawan1->id,
            'reviewer_id' => $this->hrdUser->id,
            'period' => '2026-06',
            'kpi_score' => 92.5,
            'notes' => 'Sangat memuaskan.'
        ]);

        // Review for Karyawan 2 (HRD)
        $review2 = PerformanceReview::create([
            'employee_id' => $this->empKaryawan2->id,
            'reviewer_id' => $this->hrdUser->id,
            'period' => '2026-06',
            'kpi_score' => 75.0,
            'notes' => 'Butuh peningkatan.'
        ]);

        // Access index page as Karyawan 1
        $response = $this->actingAs($this->karyawanUser1)
            ->get(route('performance-reviews.index'));

        $response->assertStatus(200)
            ->assertSee('Sangat memuaskan.')
            ->assertDontSee('Butuh peningkatan.');
    }

    /**
     * Manager can only see department staff reviews
     */
    public function test_manager_can_only_see_department_staff_reviews(): void
    {
        // Review for Karyawan 1 (IT - same dept as Manager)
        $review1 = PerformanceReview::create([
            'employee_id' => $this->empKaryawan1->id,
            'reviewer_id' => $this->hrdUser->id,
            'period' => '2026-06',
            'kpi_score' => 88.0,
            'notes' => 'Performa IT Bagus.'
        ]);

        // Review for Karyawan 2 (HRD - different dept)
        $review2 = PerformanceReview::create([
            'employee_id' => $this->empKaryawan2->id,
            'reviewer_id' => $this->hrdUser->id,
            'period' => '2026-06',
            'kpi_score' => 65.0,
            'notes' => 'Performa HRD Kurang.'
        ]);

        // Access index page as Manager
        $response = $this->actingAs($this->managerUser)
            ->get(route('performance-reviews.index'));

        $response->assertStatus(200)
            ->assertSee('Performa IT Bagus.')
            ->assertDontSee('Performa HRD Kurang.');
    }

    /**
     * Admin HRD can see all reviews
     */
    public function test_hrd_can_see_all_reviews(): void
    {
        $review1 = PerformanceReview::create([
            'employee_id' => $this->empKaryawan1->id,
            'reviewer_id' => $this->managerUser->id,
            'period' => '2026-06',
            'kpi_score' => 88.0,
            'notes' => 'Review 1'
        ]);

        $review2 = PerformanceReview::create([
            'employee_id' => $this->empKaryawan2->id,
            'reviewer_id' => $this->hrdUser->id,
            'period' => '2026-06',
            'kpi_score' => 65.0,
            'notes' => 'Review 2'
        ]);

        $response = $this->actingAs($this->hrdUser)
            ->get(route('performance-reviews.index'));

        $response->assertStatus(200)
            ->assertSee('Review 1')
            ->assertSee('Review 2');
    }

    /**
     * Karyawan cannot create or edit reviews
     */
    public function test_karyawan_cannot_create_or_edit_reviews(): void
    {
        // 1. Try create form
        $this->actingAs($this->karyawanUser1)
            ->get(route('performance-reviews.create'))
            ->assertStatus(403);

        // 2. Try store review
        $this->actingAs($this->karyawanUser1)
            ->post(route('performance-reviews.store'), [
                'employee_id' => $this->empKaryawan2->id,
                'period' => '2026-06',
                'kpi_score' => 80.0,
            ])
            ->assertStatus(403);

        // 3. Setup a review
        $review = PerformanceReview::create([
            'employee_id' => $this->empKaryawan1->id,
            'reviewer_id' => $this->hrdUser->id,
            'period' => '2026-06',
            'kpi_score' => 75.0,
            'notes' => 'Review'
        ]);

        // 4. Try edit form
        $this->actingAs($this->karyawanUser1)
            ->get(route('performance-reviews.edit', $review))
            ->assertStatus(403);

        // 5. Try update review
        $this->actingAs($this->karyawanUser1)
            ->put(route('performance-reviews.update', $review), [
                'kpi_score' => 90.0,
            ])
            ->assertStatus(403);

        // 6. Try delete review
        $this->actingAs($this->karyawanUser1)
            ->delete(route('performance-reviews.destroy', $review))
            ->assertStatus(403);
    }

    /**
     * Manager can evaluate department staff but not themselves or outside department
     */
    public function test_manager_authorization_rules(): void
    {
        // 1. Manager can evaluate IT staff
        $response = $this->actingAs($this->managerUser)
            ->post(route('performance-reviews.store'), [
                'employee_id' => $this->empKaryawan1->id,
                'period' => '2026-06',
                'kpi_score' => 85.0,
                'notes' => 'Good job.'
            ]);

        $response->assertRedirect(route('performance-reviews.index'));
        $this->assertDatabaseHas('performance_reviews', [
            'employee_id' => $this->empKaryawan1->id,
            'kpi_score' => 85.0
        ]);

        // 2. Manager cannot evaluate themselves
        $responseSelf = $this->actingAs($this->managerUser)
            ->post(route('performance-reviews.store'), [
                'employee_id' => $this->empManager->id,
                'period' => '2026-06',
                'kpi_score' => 95.0,
                'notes' => 'Self praise'
            ]);

        $responseSelf->assertSessionHas('error');
        $this->assertDatabaseMissing('performance_reviews', [
            'employee_id' => $this->empManager->id,
        ]);

        // 3. Manager cannot evaluate HRD staff (outside department)
        $responseOutside = $this->actingAs($this->managerUser)
            ->post(route('performance-reviews.store'), [
                'employee_id' => $this->empKaryawan2->id,
                'period' => '2026-06',
                'kpi_score' => 85.0,
                'notes' => 'Unauthorized review'
            ]);

        $responseOutside->assertSessionHas('error');
        $this->assertDatabaseMissing('performance_reviews', [
            'employee_id' => $this->empKaryawan2->id,
        ]);
    }

    /**
     * Prevents duplicate reviews for the same period
     */
    public function test_prevents_duplicate_reviews_per_period(): void
    {
        // First review
        PerformanceReview::create([
            'employee_id' => $this->empKaryawan1->id,
            'reviewer_id' => $this->hrdUser->id,
            'period' => '2026-06',
            'kpi_score' => 80.0,
            'notes' => 'First review'
        ]);

        // Second review (duplicate period)
        $response = $this->actingAs($this->hrdUser)
            ->post(route('performance-reviews.store'), [
                'employee_id' => $this->empKaryawan1->id,
                'period' => '2026-06',
                'kpi_score' => 85.0,
                'notes' => 'Second review'
            ]);

        $response->assertSessionHas('error');
        $this->assertEquals(1, PerformanceReview::count());
    }

    /**
     * Validates KPI range (0 - 100)
     */
    public function test_validates_kpi_score_range(): void
    {
        $responseTooHigh = $this->actingAs($this->hrdUser)
            ->post(route('performance-reviews.store'), [
                'employee_id' => $this->empKaryawan1->id,
                'period' => '2026-06',
                'kpi_score' => 105.0,
            ]);

        $responseTooHigh->assertSessionHasErrors(['kpi_score']);

        $responseTooLow = $this->actingAs($this->hrdUser)
            ->post(route('performance-reviews.store'), [
                'employee_id' => $this->empKaryawan1->id,
                'period' => '2026-06',
                'kpi_score' => -5.0,
            ]);

        $responseTooLow->assertSessionHasErrors(['kpi_score']);
    }

    /**
     * Automatically calculates correct grade and badge class
     */
    public function test_automatically_calculates_grades(): void
    {
        $reviewA = new PerformanceReview(['kpi_score' => 95.0]);
        $reviewB = new PerformanceReview(['kpi_score' => 85.0]);
        $reviewC = new PerformanceReview(['kpi_score' => 75.0]);
        $reviewD = new PerformanceReview(['kpi_score' => 65.0]);
        $reviewE = new PerformanceReview(['kpi_score' => 50.0]);

        $this->assertEquals('A (Sangat Baik)', $reviewA->grade);
        $this->assertEquals('B (Baik)', $reviewB->grade);
        $this->assertEquals('C (Cukup)', $reviewC->grade);
        $this->assertEquals('D (Kurang)', $reviewD->grade);
        $this->assertEquals('E (Buruk)', $reviewE->grade);

        $this->assertStringContainsString('emerald', $reviewA->grade_badge_class);
        $this->assertStringContainsString('blue', $reviewB->grade_badge_class);
        $this->assertStringContainsString('amber', $reviewC->grade_badge_class);
        $this->assertStringContainsString('orange', $reviewD->grade_badge_class);
        $this->assertStringContainsString('rose', $reviewE->grade_badge_class);
    }

    /**
     * Verifies dashboard integration metrics
     */
    public function test_dashboard_integration(): void
    {
        // 1. Setup reviews
        PerformanceReview::create([
            'employee_id' => $this->empKaryawan1->id,
            'reviewer_id' => $this->hrdUser->id,
            'period' => '2026-05',
            'kpi_score' => 80.0,
            'notes' => 'May review'
        ]);

        PerformanceReview::create([
            'employee_id' => $this->empKaryawan1->id,
            'reviewer_id' => $this->hrdUser->id,
            'period' => '2026-06',
            'kpi_score' => 90.0,
            'notes' => 'June review'
        ]);

        // Karyawan dashboard shows latest review (June - 90.0)
        $responseKaryawan = $this->actingAs($this->karyawanUser1)
            ->get(route('dashboard'));

        $responseKaryawan->assertStatus(200)
            ->assertSee('90.0')
            ->assertSee('June review')
            ->assertDontSee('May review'); // Since it's older

        // Manager dashboard shows average KPI of department
        // IT department has employee1 (90.0 and 80.0 review)
        // Average KPI of IT department should be 85.0
        $responseManager = $this->actingAs($this->managerUser)
            ->get(route('dashboard'));

        $responseManager->assertStatus(200)
            ->assertSee('85.0')
            ->assertSee('2'); // Total evaluations
    }
}
