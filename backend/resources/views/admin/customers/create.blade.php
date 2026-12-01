<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800">
      Add Customer
    </h2>
  </x-slot>

  <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white shadow rounded p-6">
      <form method="POST" action="{{ route('admin.customers.store') }}">
        @csrf

        @include('admin.customers.form')

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
          Create Customer
        </button>
      </form>
    </div>
  </div>
</x-app-layout>
