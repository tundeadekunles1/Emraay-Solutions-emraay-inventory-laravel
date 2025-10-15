@extends('layouts.app')

@section('title', 'Role Details')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center">
                <a href="{{ route('roles.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                    <i class="fas fa-arrow-left"></i> Back to Roles
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Role Details</h1>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('roles.edit', $role) }}" 
                   class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit Role
                </a>
            </div>
        </div>

        <!-- Role Information -->
        <div class="bg-white shadow-lg rounded-lg p-6 mb-6">
            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0">
                    <div class="h-16 w-16 rounded-full bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-user-shield text-2xl text-blue-600"></i>
                    </div>
                </div>
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $role->display_name }}</h2>
                    <p class="text-gray-600 mb-2">
                        <span class="font-medium">Role ID:</span> {{ $role->name }}
                    </p>
                    <p class="text-gray-600 mb-4">
                        <span class="font-medium">Description:</span> 
                        {{ $role->description ?: 'No description provided' }}
                    </p>
                    <div class="flex items-center space-x-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $role->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $role->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        <span class="text-sm text-gray-500">
                            Created {{ $role->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Permissions -->
            <div class="bg-white shadow-lg rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-shield-alt text-blue-500 mr-2"></i>
                    Permissions ({{ $role->permissions->count() }})
                </h3>
                
                @if($role->permissions->count() > 0)
                    <div class="space-y-3">
                        @foreach($role->permissions->groupBy('module') as $module => $permissions)
                            <div class="border border-gray-200 rounded-lg p-3">
                                <h4 class="font-medium text-gray-700 mb-2 capitalize">
                                    <i class="fas fa-folder text-blue-500 mr-2"></i>
                                    {{ $module }}
                                </h4>
                                <div class="space-y-1">
                                    @foreach($permissions as $permission)
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm text-gray-600">{{ $permission->display_name }}</span>
                                            <span class="text-xs text-gray-500">{{ $permission->name }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">No permissions assigned to this role.</p>
                @endif
            </div>

            <!-- Assigned Users -->
            <div class="bg-white shadow-lg rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-users text-green-500 mr-2"></i>
                    Assigned Users ({{ $role->users->count() }})
                </h3>
                
                @if($role->users->count() > 0)
                    <div class="space-y-3">
                        @foreach($role->users as $user)
                            <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center">
                                        <i class="fas fa-user text-gray-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $user->created_at->diffForHumans() }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">No users assigned to this role.</p>
                @endif
            </div>
        </div>

        <!-- Role Statistics -->
        <div class="bg-white shadow-lg rounded-lg p-6 mt-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Role Statistics</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="text-center p-4 bg-blue-50 rounded-lg">
                    <div class="text-2xl font-bold text-blue-600">{{ $role->permissions->count() }}</div>
                    <div class="text-sm text-gray-600">Total Permissions</div>
                </div>
                <div class="text-center p-4 bg-green-50 rounded-lg">
                    <div class="text-2xl font-bold text-green-600">{{ $role->users->count() }}</div>
                    <div class="text-sm text-gray-600">Assigned Users</div>
                </div>
                <div class="text-center p-4 bg-purple-50 rounded-lg">
                    <div class="text-2xl font-bold text-purple-600">{{ $role->permissions->groupBy('module')->count() }}</div>
                    <div class="text-sm text-gray-600">Modules Access</div>
                </div>
                <div class="text-center p-4 bg-orange-50 rounded-lg">
                    <div class="text-2xl font-bold text-orange-600">{{ $role->created_at->diffInDays(now()) }}</div>
                    <div class="text-sm text-gray-600">Days Active</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
