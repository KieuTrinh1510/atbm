<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">
            Xin chào {{ auth()->user()->name }}
        </h1>

        <p class="text-gray-600">
            Vai trò: {{ auth()->user()->role }}
        </p>
    </div>
</x-app-layout>
