@extends('layout.add')

@section('title', 'Users List')

@section('content')

@auth

    @if(auth()->user()->is_admin)

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">All Users</h2>

            {{-- Bouton créer un utilisateur --}}
            <a href="{{ route('users.create') }}" 
               class="bg-pink-300 hover:bg-pink-400 text-black px-4 py-2 rounded-lg shadow">
               + Create User
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 bg-white rounded shadow">
                <thead class="text-xs text-gray-700 bg-gray-50">
                    <tr>
                        <th class="px-6 py-3">#</th>
                        <th class="px-6 py-3">Username</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Phone</th>
                        <th class="px-6 py-3">Admin</th>
                        <th class="px-6 py-3">Verified At</th>
                        <th class="px-6 py-3">Created At</th>
                        <th class="px-6 py-3">Updated At</th>
                        <th class="px-6 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-3">{{ $loop->iteration }}</td>
                            <td class="px-6 py-3">{{ $user->name }}</td>
                            <td class="px-6 py-3">{{ $user->email }}</td>
                            <td class="px-6 py-3">{{ $user->phone_number }}</td>
                            <td class="px-6 py-3">{{ $user->is_admin ? 'Yes' : 'No' }}</td>
                            <td class="px-6 py-3">{{ $user->email_verified_at ?? 'N/A' }}</td>
                            <td class="px-6 py-3">{{ $user->created_at }}</td>
                            <td class="px-6 py-3">{{ $user->updated_at }}</td>
                            <td class="px-6 py-3 flex gap-2">
                                <a href="{{ route('users.edit', $user->id) }}" 
                                   class="bg-blue-300 hover:bg-blue-400 text-black px-2 py-1 rounded">Edit</a>

                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-300 hover:bg-red-400 text-black px-2 py-1 rounded">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            <div class="mt-6">
                <footer class="card-footer justify-center items-center">
                    {{ $users->links() }}
                </footer>
            </div>
        </div>

 @else
        {{-- Message pour les non-admin et non propriétaire du compte--}}
        <div class="text-center py-10 text-red-600 font-bold">
            Oops! It seems you can't perfom this action.Please check if you have permission to view this page.
        </div>
@endif
@else
    {{-- Message pour les visiteurs non connectés --}}
    <div class="text-center py-10 text-red-600 font-bold">
        Oops! It seems you can't perfom this action.Please check if you're logged in.
    </div>
@endauth

@endsection