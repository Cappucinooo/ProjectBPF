<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminNotificationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_marking_a_notification_as_read_removes_it_from_the_unread_list(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $notification = $this->createNotification($administrator, 'Pengantaran selesai');

        $this->actingAs($administrator)
            ->patch(route('admin.notifications.read', $notification->id))
            ->assertRedirect(route('admin.transactions.index'))
            ->assertSessionHas('status', 'Notifikasi ditandai sudah dibaca.');

        $this->assertNotNull($administrator->notifications()->findOrFail($notification->id)->read_at);
        $this->assertSame(0, $administrator->unreadNotifications()->count());
        $this->get(route('admin.transactions.index'))
            ->assertOk()
            ->assertDontSee('Pengantaran selesai')
            ->assertSee('Tidak ada notifikasi belum dibaca.');
    }

    public function test_administrator_can_mark_all_their_unread_notifications_as_read(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $otherAdministrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $unreadNotification = $this->createNotification($administrator, 'Belum dibaca');
        $readNotification = $this->createNotification($administrator, 'Sudah dibaca', now());
        $otherNotification = $this->createNotification($otherAdministrator, 'Milik admin lain');

        $this->actingAs($administrator)
            ->patch(route('admin.notifications.read-all'))
            ->assertRedirect(route('admin.transactions.index'))
            ->assertSessionHas('status', 'Semua notifikasi ditandai sudah dibaca.');

        $this->assertNotNull($administrator->notifications()->findOrFail($unreadNotification->id)->read_at);
        $this->assertSame(
            $readNotification->read_at->toDateTimeString(),
            $administrator->notifications()->findOrFail($readNotification->id)->read_at->toDateTimeString(),
        );
        $this->assertNull($otherAdministrator->notifications()->findOrFail($otherNotification->id)->read_at);
        $this->assertSame(0, $administrator->unreadNotifications()->count());
        $this->assertSame(1, $otherAdministrator->unreadNotifications()->count());
    }

    public function test_administrator_can_delete_only_their_own_notification(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $otherAdministrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $ownNotification = $this->createNotification($administrator, 'Notifikasi saya');
        $otherNotification = $this->createNotification($otherAdministrator, 'Notifikasi admin lain');

        $this->actingAs($administrator)
            ->delete(route('admin.notifications.destroy', $otherNotification->id))
            ->assertNotFound();

        $this->assertDatabaseHas('notifications', ['id' => $ownNotification->id]);
        $this->assertDatabaseHas('notifications', ['id' => $otherNotification->id]);

        $this->delete(route('admin.notifications.destroy', $ownNotification->id))
            ->assertRedirect(route('admin.transactions.index'))
            ->assertSessionHas('status', 'Notifikasi berhasil dihapus.');

        $this->assertDatabaseMissing('notifications', ['id' => $ownNotification->id]);
        $this->assertDatabaseHas('notifications', ['id' => $otherNotification->id]);
    }

    public function test_administrator_can_delete_all_their_notifications_without_deleting_another_users(): void
    {
        $administrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $otherAdministrator = User::factory()->create([
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $unreadNotification = $this->createNotification($administrator, 'Belum dibaca');
        $readNotification = $this->createNotification($administrator, 'Sudah dibaca', now());
        $otherNotification = $this->createNotification($otherAdministrator, 'Milik admin lain');

        $this->actingAs($administrator)
            ->delete(route('admin.notifications.destroy-all'))
            ->assertRedirect(route('admin.transactions.index'))
            ->assertSessionHas('status', 'Semua notifikasi berhasil dihapus.');

        $this->assertDatabaseMissing('notifications', ['id' => $unreadNotification->id]);
        $this->assertDatabaseMissing('notifications', ['id' => $readNotification->id]);
        $this->assertDatabaseHas('notifications', ['id' => $otherNotification->id]);
    }

    public function test_customer_cannot_manage_admin_notifications(): void
    {
        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
        ]);
        $notification = $this->createNotification($customer, 'Notifikasi pelanggan');

        $this->actingAs($customer)
            ->patch(route('admin.notifications.read-all'))
            ->assertForbidden();

        $this->assertNull($customer->notifications()->findOrFail($notification->id)->read_at);
    }

    private function createNotification(
        User $user,
        string $title,
        ?Carbon $readAt = null,
    ): DatabaseNotification {
        return $user->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => 'App\\Notifications\\DeliveryWorkflowNotification',
            'data' => [
                'title' => $title,
                'message' => 'Isi notifikasi pengujian.',
                'url' => route('admin.transactions.index'),
            ],
            'read_at' => $readAt,
        ]);
    }
}
