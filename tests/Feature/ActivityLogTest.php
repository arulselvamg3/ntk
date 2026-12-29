<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    private function log(string $action, int $daysAgo = 0): ActivityLog
    {
        $l = ActivityLog::create(['action' => $action, 'user_name' => 'X', 'ip' => '127.0.0.1']);
        $l->forceFill(['created_at' => now()->subDays($daysAgo)])->save();

        return $l;
    }

    public function test_super_admin_can_delete_entries_and_clear_the_log_permanently(): void
    {
        $super = User::create(['name' => 'Super', 'email' => 's@test.local', 'password' => 'secret123', 'is_admin' => true, 'is_active' => true]);
        $one = $this->log('login');
        $this->log('login', 40);
        $this->log('update', 100);
        $this->log('update', 5);

        $this->actingAs($super, 'web')->get('/admin/activity')->assertOk()->assertSee('Delete permanently');

        $this->delete(route('admin.activity.purge', $one))->assertRedirect();
        $this->assertDatabaseMissing('activity_logs', ['id' => $one->id]);

        // Older than 30 days: removes the 40- and 100-day-old entries only
        $this->delete(route('admin.activity.clear'), ['scope' => '30'])->assertRedirect(route('admin.activity'));
        $this->assertSame(['update', 'log cleared'], ActivityLog::orderBy('id')->pluck('action')->all());

        // Filtered clear: only the matching action
        $this->delete(route('admin.activity.clear', ['action' => 'update']), ['scope' => 'filtered']);
        $this->assertSame(0, ActivityLog::where('action', 'update')->count());

        // Clear everything: only the line recording the clear remains
        $this->delete(route('admin.activity.clear'), ['scope' => 'filtered']);
        $this->assertSame(['log cleared'], ActivityLog::pluck('action')->all());
        $this->assertStringContainsString('deleted', ActivityLog::first()->subject);
    }

    public function test_staff_who_can_view_the_log_cannot_delete_it(): void
    {
        $role = Role::create(['name' => 'Auditor', 'permissions' => ['activity.view']]);
        $staff = User::create(['name' => 'Aud', 'email' => 'a@test.local', 'password' => 'secret123', 'is_active' => true, 'role_id' => $role->id]);
        $l = $this->log('login');

        $this->actingAs($staff, 'web')->get('/admin/activity')->assertOk()->assertDontSee('Delete permanently');
        $this->delete(route('admin.activity.purge', $l))->assertForbidden();
        $this->delete(route('admin.activity.clear'), ['scope' => 'filtered'])->assertForbidden();
        $this->assertDatabaseHas('activity_logs', ['id' => $l->id]);
    }
}
