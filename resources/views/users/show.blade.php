@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">User Details</h1>
            <p class="text-gray-600">View user information and roles</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('users.edit', $user) }}" 
               class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit User
            </a>
            <a href="{{ route('users.index') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Users
            </a>
        </div>
    </div>

    <!-- User Information -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Basic Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Basic Information</h3>
            <div class="space-y-4">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-blue-600 text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="text-xl font-semibold text-gray-900">{{ $user->name }}</h4>
                        <p class="text-gray-600">{{ $user->email }}</p>
                    </div>
                </div>
                
                <div class="border-t pt-4 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">User ID:</span>
                        <span class="font-medium text-gray-900">#{{ $user->id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Created:</span>
                        <span class="font-medium text-gray-900">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Last Updated:</span>
                        <span class="font-medium text-gray-900">{{ $user->updated_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Roles -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Assigned Roles</h3>
            @if($user->roles->count() > 0)
                <div class="space-y-3">
                    @foreach($user->roles as $role)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <h4 class="font-medium text-gray-900">{{ $role->display_name }}</h4>
                            <p class="text-sm text-gray-600">{{ $role->description }}</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $role->name }}
                        </span>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-user-shield text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">No roles assigned</p>
                </div>
            @endif
        </div>

        <!-- Permissions Summary -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Permissions Summary</h3>
            @php
                $permissions = $user->getAllPermissions();
                $permissionGroups = $permissions->groupBy('module');
            @endphp
            
            @if($permissions->count() > 0)
                <div class="space-y-4">
                    @foreach($permissionGroups as $module => $modulePermissions)
                    <div>
                        <h4 class="font-medium text-gray-900 capitalize mb-2">{{ $module }}</h4>
                        <div class="space-y-1">
                            @foreach($modulePermissions as $permission)
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                {{ $permission->display_name }}
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-4 pt-4 border-t">
                    <div class="text-center">
                        <span class="text-2xl font-bold text-blue-600">{{ $permissions->count() }}</span>
                        <p class="text-sm text-gray-600">Total Permissions</p>
                    </div>
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-lock text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">No permissions available</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
