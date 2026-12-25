<?php

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FitTrackFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');
    }

    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('FitTrack');
    }

    public function test_register_page_renders_successfully(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('FitTrack');
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::first();
        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Total latihan minggu ini');
    }

    public function test_authenticated_user_can_view_workouts(): void
    {
        $user = User::first();
        $response = $this->actingAs($user)->get('/workouts');
        $response->assertStatus(200);
        $response->assertSee('Riwayat Sesi Latihan');
    }

    public function test_authenticated_user_can_view_routines(): void
    {
        $user = User::first();
        $response = $this->actingAs($user)->get('/routines');
        $response->assertStatus(200);
        $response->assertSee('Template Standar Gym');
    }

    public function test_authenticated_user_can_view_exercise_catalog(): void
    {
        $user = User::first();
        $response = $this->actingAs($user)->get('/exercises');
        $response->assertStatus(200);
        $response->assertSee('Katalog Latihan Gym');
    }

    public function test_authenticated_user_can_view_calculator(): void
    {
        $user = User::first();
        $response = $this->actingAs($user)->get('/calculator');
        $response->assertStatus(200);
        $response->assertSee('Kalkulator Indeks Massa Tubuh');
    }

    public function test_authenticated_user_can_view_progress(): void
    {
        $user = User::first();
        $response = $this->actingAs($user)->get('/progress');
        $response->assertStatus(200);
        $response->assertSee('Personal Records (PR) Hall of Fame');
    }

    public function test_completing_workouts_awards_xp_streak_and_levels_up(): void
    {
        $user = User::first();
        $exercise = Exercise::first();

        // Day 1 workout (2 working sets -> 100 base + 50 daily + 10 sets = 160 XP)
        $yesterday = Carbon::yesterday()->format('Y-m-d\TH:i');
        $res1 = $this->actingAs($user)->post('/workouts', [
            'title' => 'Push Day 1',
            'started_at' => $yesterday,
            'duration_minutes' => 45,
            'exercises' => [
                [
                    'id' => $exercise->id,
                    'sets' => [
                        ['weight_kg' => 60, 'reps' => 10, 'rpe' => 8],
                        ['weight_kg' => 60, 'reps' => 10, 'rpe' => 8],
                    ],
                ],
            ],
        ]);
        $res1->assertRedirect();

        $user->refresh();
        $this->assertEquals(160, $user->xp);
        $this->assertEquals(1, $user->level);
        $this->assertEquals(1, $user->current_streak);

        // Day 2 workout (consecutive day -> 100 base + 50 daily + 20 streak + 10 sets = 180 XP -> total 340 XP => Level 2!)
        $today = Carbon::now()->format('Y-m-d\TH:i');
        $res2 = $this->actingAs($user)->post('/workouts', [
            'title' => 'Pull Day 2',
            'started_at' => $today,
            'duration_minutes' => 50,
            'exercises' => [
                [
                    'id' => $exercise->id,
                    'sets' => [
                        ['weight_kg' => 70, 'reps' => 8, 'rpe' => 8],
                        ['weight_kg' => 70, 'reps' => 8, 'rpe' => 8],
                    ],
                ],
            ],
        ]);
        $res2->assertRedirect();

        $user->refresh();
        $this->assertEquals(340, $user->xp);
        $this->assertEquals(2, $user->level);
        $this->assertEquals(2, $user->current_streak);
        $this->assertEquals(2, $user->longest_streak);

        $dash = $this->actingAs($user)->get('/dashboard');
        $dash->assertStatus(200);
        $dash->assertSee('Level 2');
        $dash->assertSee('2 Hari Beruntun');
        $dash->assertSee('Target Harian Selesai');
    }
}
