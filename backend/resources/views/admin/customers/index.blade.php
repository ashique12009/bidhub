<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800">
      Customers
    </h2>
  </x-slot>

  <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
    @if(session('success'))
      <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
        {{ session('success') }}
      </div>
    @endif

    <a href="{{ route('admin.customers.create') }}"
      class="bg-blue-600 text-white px-4 py-2 rounded">
      Add Customer
    </a>

    <div class="bg-white shadow rounded mt-5 p-5">
      <table class="w-full text-left">
        <thead>
          <tr class="border-b">
            <th class="p-3">Name</th>
            <th class="p-3">Email</th>
            <th class="p-3">Joined</th>
            <th class="p-3">Actions</th>
          </tr>
        </thead>

        <tbody>
          @forelse($customers as $customer)
            <tr class="border-b">
              <td class="p-3">{{ $customer->name }}</td>
              <td class="p-3">{{ $customer->email }}</td>
              <td class="p-3">{{ $customer->created_at->format('M j, Y') }}</td>
              <td class="p-3">
                <a href="{{ route('admin.customers.edit', $customer->id) }}"
                  class="text-blue-600">Edit</a>

                <form action="{{ route('admin.customers.destroy', $customer->id) }}"
                  method="POST" class="inline">
                  @csrf
                  @method('DELETE')

                  <button class="text-red-600 ml-3"
                    onclick="return confirm('Delete this customer?')">
                    Delete
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="p-3">No customers found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <div class="mt-5">
        {{ $customers->links() }}
      </div>
    </div>
  </div>
</x-app-layout>
