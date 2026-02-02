<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Total Accounts</h2>
    </x-slot>

    <div class="p-6">
        <div class="grid grid-cols-2 gap-6">

            <div class="bg-blue-100 p-6 rounded">
                <h3>Total Users</h3>
                <p class="text-3xl font-bold">{{ $totalUsers }}</p>
            </div>

            <div class="bg-red-100 p-6 rounded">
                <h3>Total Admins</h3>
                <p class="text-3xl font-bold">{{ $totalAdmins }}</p>
            </div>

        </div>
    </div>
</x-app-layout>
