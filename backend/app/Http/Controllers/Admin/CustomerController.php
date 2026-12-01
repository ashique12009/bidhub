<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller {
  public function index(): View {
    $customers = User::query()
        ->where('role', 'customer')
        ->latest()
        ->paginate(15);

    return view('admin.customers.index', compact('customers'));
  }

  public function create(): View {
    $customer = new User;

    return view('admin.customers.create', compact('customer'));
  }

  public function store(Request $request): RedirectResponse {
    $validated = $request->validate([
      'name'     => ['required', 'string', 'max:255'],
      'email'    => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
      'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    User::create([
      'name'     => $validated['name'],
      'email'    => $validated['email'],
      'password' => $validated['password'],
      'role'     => 'customer',
    ]);

    return redirect()
        ->route('admin.customers.index')
        ->with('success', 'Customer created successfully.');
  }

  public function edit(User $customer): View {
    $customer = $this->ensureCustomer($customer);

    return view('admin.customers.edit', compact('customer'));
  }

  public function update(Request $request, User $customer): RedirectResponse {
    $customer = $this->ensureCustomer($customer);

    $validated = $request->validate([
      'name'  => ['required', 'string', 'max:255'],
      'email' => [
        'required',
        'string',
        'email',
        'max:255',
        Rule::unique('users', 'email')->ignore($customer->id),
      ],
      'password' => ['nullable', 'string', 'min:8', 'confirmed'],
    ]);

    $attributes = [
      'name'  => $validated['name'],
      'email' => $validated['email'],
    ];

    if (filled($validated['password'] ?? null)) {
      $attributes['password'] = $validated['password'];
    }

    $customer->update($attributes);

    return redirect()
        ->route('admin.customers.index')
        ->with('success', 'Customer updated successfully.');
  }

  public function destroy(User $customer): RedirectResponse {
    $this->ensureCustomer($customer)->delete();

    return redirect()
        ->route('admin.customers.index')
        ->with('success', 'Customer deleted successfully.');
  }

  private function ensureCustomer(User $customer): User {
    abort_unless($customer->role === 'customer', 404);

    return $customer;
  }
}
