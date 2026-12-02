<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Queue;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class QueueFlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_public_home_page_is_accessible_without_login(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('QueueFlow');
        $response->assertSee('A-002');
        $response->assertSee('Siti Aminah');
    }

    public function test_public_queue_status_endpoint_returns_json(): void
    {
        $response = $this->getJson('/queues/status');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'current_queue' => ['id', 'queue_number', 'patient_name', 'status'],
                'queues' => [
                    '*' => ['id', 'queue_number', 'patient_name', 'status'],
                ],
                'updated_at',
            ]);
    }

    public function test_admin_dashboard_requires_authentication(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_and_logout(): void
    {
        $loginResponse = $this->post('/admin/login', [
            'email' => 'admin@queueflow.test',
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();

        $dashboardResponse = $this->get('/admin/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Dashboard Admin');

        $logoutResponse = $this->post('/admin/logout');
        $logoutResponse->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_admin_login_fails_with_wrong_password(): void
    {
        $response = $this->from('/admin/login')->post('/admin/login', [
            'email' => 'admin@queueflow.test',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/admin/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_next_and_previous_buttons_update_queue_statuses_with_max_one_called(): void
    {
        $admin = Admin::where('email', 'admin@queueflow.test')->firstOrFail();
        $this->actingAs($admin);

        // Awal dari seeder: A-001 (passed), A-002 (called), A-003 (waiting)
        $this->post('/admin/queues/next')->assertRedirect('/admin/dashboard');

        $this->assertSame('passed', Queue::where('queue_number', 'A-002')->value('status'));
        $this->assertSame('called', Queue::where('queue_number', 'A-003')->value('status'));
        $this->assertSame(1, Queue::where('status', 'called')->count());
        $this->assertSame($admin->id, Queue::where('queue_number', 'A-003')->value('admin_id'));

        // Kembali ke antrian sebelumnya dengan PREVIOUS
        $this->post('/admin/queues/previous')->assertRedirect('/admin/dashboard');

        $this->assertSame('waiting', Queue::where('queue_number', 'A-003')->value('status'));
        $this->assertSame('called', Queue::where('queue_number', 'A-002')->value('status'));
        $this->assertSame(1, Queue::where('status', 'called')->count());
    }
}
