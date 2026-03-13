<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-indigo-100">
                    <p class="text-sm font-medium text-gray-500 uppercase">Total Pengguna</p>
                    <p class="text-3xl font-bold text-indigo-600">{{ $total_user }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-emerald-100">
                    <p class="text-sm font-medium text-gray-500 uppercase">Total Foto</p>
                    <p class="text-3xl font-bold text-emerald-600">{{ $total_foto }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-orange-100">
                    <p class="text-sm font-medium text-gray-500 uppercase">Total Album</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $total_album }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="font-bold text-gray-700">User yang Baru Bergabung</h3>
                </div>
                <div class="p-6">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-gray-400 text-xs uppercase tracking-widest border-b">
                                <th class="pb-3 italic">Nama</th>
                                <th class="pb-3 italic">Email</th>
                                <th class="pb-3 italic text-right">Tanggal Join</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($latest_users as $u)
                            <tr class="text-sm">
                                <td class="py-4 font-semibold text-gray-900">{{ $u->name }}</td>
                                <td class="py-4 text-gray-600">{{ $u->email }}</td>
                                <td class="py-4 text-gray-500 text-right">{{ $u->created_at->format('d M Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>