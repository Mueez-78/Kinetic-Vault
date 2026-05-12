@extends('layouts.admin')

@section('content')
<div class="p-6">
    <div class="flex bg-gray-100 p-1 rounded-xl mb-6 border border-gray-200">
        <button class="flex-1 py-2 bg-white rounded-lg text-sm font-bold">All ({{ $totalUsers }})</button>
        <button class="flex-1 py-2 text-sm font-semibold text-gray-500">Active ({{ $activeUsers }})</button>
        <button class="flex-1 py-2 text-sm font-semibold text-gray-500">Suspended ({{ $suspendedUsers }})</button>
    </div>

    <div class="space-y-4">
        @foreach($users as $user)
        <div class="bg-white p-4 rounded-2xl border border-gray-100 flex justify-between items-center shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-bold uppercase">
                    {{ substr($user->name, 0, 2) }}
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="font-bold text-gray-900">{{ $user->name }}</h3>
                        @if($user->status === 'suspended')
                            <span class="bg-red-600 text-white text-[10px] px-2 py-0.5 rounded-full">Suspended</span>
                        @endif
                    </div>
                    <p class="text-xs text-gray-500">{{ $user->email }} • {{ $user->rentals_count }} rentals</p>
                </div>
            </div>

            <div class="relative">
                <button onclick="document.getElementById('drop-{{ $user->id }}').classList.toggle('hidden')" class="text-gray-400 p-2">
                    <i class="fa-solid fa-ellipsis-vertical"></i>
                </button>
                <div id="drop-{{ $user->id }}" class="hidden absolute right-0 mt-2 w-40 bg-white rounded-xl shadow-lg border border-gray-100 z-50">
                    <a href="{{ route('admin.users.show', $user->id) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">View Details</a>
                    <form action="{{ route('admin.users.suspend', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                            {{ $user->status === 'active' ? 'Suspend User' : 'Unsuspend User' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection