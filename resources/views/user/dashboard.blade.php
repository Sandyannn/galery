<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard User') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-900 text-lg font-bold">Total Album</div>
                    <div class="text-3xl font-extrabold text-blue-600">{{ $total_album }}</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-900 text-lg font-bold">Total Foto</div>
                    <div class="text-3xl font-extrabold text-indigo-600">{{ $total_foto }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>