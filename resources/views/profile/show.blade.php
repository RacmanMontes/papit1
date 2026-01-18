@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">My Profile</h1>
        <p class="text-gray-600 mt-2">Manage your personal information</p>
    </div>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Profile Picture -->
        <div class="lg:col-span-1">
            @livewire('profile-picture-upload')
        </div>

        <!-- Right Column - Profile Information -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Personal Information</h3>
                
                <div class="space-y-6">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-gray-900">{{ auth()->user()->name }}</p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-gray-900">{{ auth()->user()->email }}</p>
                        </div>
                    </div>

                    <!-- Role -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Account Type</label>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-gray-900 capitalize">{{ auth()->user()->role }}</p>
                        </div>
                    </div>

                    <!-- Verification Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Verification Status</label>
                        <div class="p-3 rounded-lg 
                            @if(auth()->user()->is_verified) bg-green-50 text-green-800
                            @elseif(auth()->user()->verification_status === 'pending') bg-yellow-50 text-yellow-800
                            @else bg-red-50 text-red-800 @endif">
                            <div class="flex items-center">
                                <i class="fas 
                                    @if(auth()->user()->is_verified) fa-check-circle 
                                    @elseif(auth()->user()->verification_status === 'pending') fa-clock 
                                    @else fa-times-circle @endif 
                                    mr-2"></i>
                                <span class="capitalize">{{ auth()->user()->verification_status ?? 'Not verified' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Member Since -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Member Since</label>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-gray-900">{{ auth()->user()->created_at->format('F j, Y') }}</p>
                        </div>
                    </div>

                    <!-- Edit Profile Button -->
                    <div class="pt-4">
                        <a href="{{ route('profile.edit') }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-edit mr-2"></i>Edit Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection