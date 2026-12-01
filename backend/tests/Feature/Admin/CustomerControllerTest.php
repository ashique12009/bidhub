<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

describe('admin customer management', function () {
    it('lists customers without listing admin accounts', function () {
        $admin = User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);
        $customer = User::factory()->create([
            'name' => 'Customer One',
            'email' => 'customer@example.com',
            'role' => 'customer',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.customers.index'));

        $response->assertOk()
            ->assertViewIs('admin.customers.index')
            ->assertSee($customer->email)
            ->assertViewHas(
                'customers',
                fn ($customers) => $customers->getCollection()->modelKeys() === [$customer->id],
            );
    });

    it('creates a customer account with a hashed password', function () {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.customers.store'), [
            'name' => 'New Customer',
            'email' => 'new-customer@example.com',
            'password' => 'customer-password',
            'password_confirmation' => 'customer-password',
        ]);

        $response->assertRedirect(route('admin.customers.index'))
            ->assertSessionHasNoErrors();

        $customer = User::query()->where('email', 'new-customer@example.com')->firstOrFail();

        expect($customer->role)->toBe('customer')
            ->and(Hash::check('customer-password', $customer->password))->toBeTrue();
    });

    it('updates customer details without changing a blank password', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create([
            'email' => 'old-customer@example.com',
            'password' => 'old-password',
            'role' => 'customer',
        ]);

        $response = $this->actingAs($admin)->put(
            route('admin.customers.update', $customer->id),
            [
                'name' => 'Updated Customer',
                'email' => 'updated-customer@example.com',
                'password' => '',
                'password_confirmation' => '',
                'role' => 'admin',
            ],
        );

        $response->assertRedirect(route('admin.customers.index'))
            ->assertSessionHasNoErrors();

        $customer->refresh();

        expect($customer->name)->toBe('Updated Customer')
            ->and($customer->email)->toBe('updated-customer@example.com')
            ->and($customer->role)->toBe('customer')
            ->and(Hash::check('old-password', $customer->password))->toBeTrue();
    });

    it('deletes a customer account', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($admin)->delete(
            route('admin.customers.destroy', $customer->id),
        );

        $response->assertRedirect(route('admin.customers.index'));
        $this->assertDatabaseMissing('users', ['id' => $customer->id]);
    });

    it('forbids customers from accessing customer management', function () {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)
            ->get(route('admin.customers.index'))
            ->assertForbidden();
    });

    it('does not allow customer management actions against admin accounts', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        $anotherAdmin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->delete(route('admin.customers.destroy', $anotherAdmin->id))
            ->assertNotFound();

        $this->assertDatabaseHas('users', ['id' => $anotherAdmin->id]);
    });
});
