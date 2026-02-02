<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">
            User Management
        </h2>
    </x-slot>

    <div class="p-6">
        <table class="border w-full">
            <tr class="bg-gray-200">
                <th class="p-2">ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
            </tr>

            @foreach($users as $u)
                <tr>
                    <td class="p-2">{{ $u->id }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->role }}</td>
                </tr>
            @endforeach
        </table>
    </div>
</x-app-layout>
