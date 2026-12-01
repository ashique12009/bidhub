<div class="mb-4">
  <label for="name">Name</label>
  <input id="name" type="text" name="name" value="{{ old('name', $customer->name) }}"
    required class="w-full border-gray-300 rounded mt-1">
  @error('name')
    <p class="text-red-500">{{ $message }}</p>
  @enderror
</div>

<div class="mb-4">
  <label for="email">Email</label>
  <input id="email" type="email" name="email" value="{{ old('email', $customer->email) }}"
    required class="w-full border-gray-300 rounded mt-1">
  @error('email')
    <p class="text-red-500">{{ $message }}</p>
  @enderror
</div>

<div class="mb-4">
  <label for="password">
    Password{{ !empty($editing) ? ' (leave blank to keep current password)' : '' }}
  </label>
  <input id="password" type="password" name="password"
    {{ empty($editing) ? 'required' : '' }}
    class="w-full border-gray-300 rounded mt-1">
  @error('password')
    <p class="text-red-500">{{ $message }}</p>
  @enderror
</div>

<div class="mb-4">
  <label for="password_confirmation">Confirm Password</label>
  <input id="password_confirmation" type="password" name="password_confirmation"
    {{ empty($editing) ? 'required' : '' }}
    class="w-full border-gray-300 rounded mt-1">
</div>
