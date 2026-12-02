<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * A superadmin is an admin with every extra right, and the only one who may
 * make or unmake another superadmin or touch a superadmin's account.
 */
class SuperadminTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, string $name): User
    {
        return User::create([
            'name' => $name,
            'email' => Str::slug($name).'@pilot.local',
            'password' => 'password',
            'role' => $role,
        ]);
    }

    public function test_a_superadmin_is_an_admin_with_every_right_descript_included(): void
    {
        $super = $this->user(User::ROLE_SUPERADMIN, 'Super One');

        $this->assertTrue($super->isAdmin());
        $this->assertTrue($super->isSuperadmin());
        $this->assertTrue($super->hasPermission(User::PERMISSION_DESCRIPT_TRANSLATE));
        $this->assertTrue($super->canUseRecycleBin());
        $this->assertTrue($super->canDeleteCertificates());
        $this->assertTrue($super->canViewSecurityLog());

        $admin = $this->user(User::ROLE_ADMIN, 'Plain Admin');
        $this->assertFalse($admin->isSuperadmin());
        $this->assertFalse($admin->hasPermission(User::PERMISSION_DESCRIPT_TRANSLATE));
        $this->assertFalse($admin->canViewSecurityLog());
    }

    public function test_an_admin_cannot_see_or_open_a_superadmins_account(): void
    {
        $super = $this->user(User::ROLE_SUPERADMIN, 'Super One');
        $other = $this->user(User::ROLE_LEARNER, 'Some Learner');
        $admin = $this->user(User::ROLE_ADMIN, 'Plain Admin');

        Livewire::actingAs($admin)
            ->test(ListUsers::class)
            ->assertCanSeeTableRecords([$other, $admin])
            ->assertCanNotSeeTableRecords([$super]);

        $this->actingAs($admin)
            ->get(route('filament.admin.resources.users.edit', $super))
            ->assertNotFound();

        $this->assertFalse($admin->can('delete', $super));
        $this->assertFalse($admin->can('update', $super));
    }

    public function test_only_a_superadmin_is_offered_the_superadmin_role(): void
    {
        $admin = $this->user(User::ROLE_ADMIN, 'Plain Admin');

        $this->assertArrayNotHasKey(User::ROLE_SUPERADMIN, $admin->assignableRoleLabels());
        $this->assertArrayHasKey(User::ROLE_SUPERADMIN, $this->user(User::ROLE_SUPERADMIN, 'Super One')->assignableRoleLabels());

        // A forged request is refused all the same.
        Livewire::actingAs($admin)
            ->test(CreateUser::class)
            ->fillForm([
                'name' => 'Sneaky',
                'email' => 'sneaky@pilot.local',
                'password' => 'password123',
                'role' => User::ROLE_SUPERADMIN,
            ])
            ->call('create')
            ->assertHasFormErrors(['role']);

        $this->assertDatabaseMissing('users', ['email' => 'sneaky@pilot.local']);
    }

    public function test_a_superadmin_can_make_another_superadmin(): void
    {
        $super = $this->user(User::ROLE_SUPERADMIN, 'Super One');
        $admin = $this->user(User::ROLE_ADMIN, 'Plain Admin');

        Livewire::actingAs($super)
            ->test(EditUser::class, ['record' => $admin->getRouteKey()])
            ->fillForm(['role' => User::ROLE_SUPERADMIN])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue($admin->fresh()->isSuperadmin());
    }

    public function test_a_superadmin_cannot_take_the_role_off_themselves(): void
    {
        $super = $this->user(User::ROLE_SUPERADMIN, 'Super One');

        Livewire::actingAs($super)
            ->test(EditUser::class, ['record' => $super->getRouteKey()])
            ->assertFormFieldDisabled('role')
            ->fillForm(['name' => 'Super Renamed', 'role' => User::ROLE_LEARNER])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(User::ROLE_SUPERADMIN, $super->fresh()->role);
        $this->assertSame('Super Renamed', $super->fresh()->name);
    }

    public function test_the_update_makes_mathias_a_superadmin_by_email(): void
    {
        $mathias = User::create([
            'name' => 'Mathias',
            'email' => 'Mathias@Pilot-Telematics.com',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);
        $other = $this->user(User::ROLE_ADMIN, 'Someone Else');

        (require database_path('migrations/2026_12_02_000002_make_first_superadmin.php'))->up();

        $this->assertTrue($mathias->fresh()->isSuperadmin());
        $this->assertFalse($other->fresh()->isSuperadmin());
    }

    public function test_admin_lists_and_alerts_include_superadmins(): void
    {
        $super = $this->user(User::ROLE_SUPERADMIN, 'Super One');
        $admin = $this->user(User::ROLE_ADMIN, 'Plain Admin');
        $this->user(User::ROLE_LEARNER, 'Some Learner');

        $this->assertEqualsCanonicalizing([$super->id, $admin->id], User::query()->admins()->pluck('id')->all());
    }
}
