<div class="h-full flex flex-col w-64">
    @php
        $user = auth()->user();
        $isAdmin = $user?->role === 'admin';
        $isVerified = $user?->isVerified();
        $verificationStatus = $user?->verification_status;
        
        // Get profile picture URL
        $profilePictureUrl = null;
        
        if (!empty($user->profile_picture)) {
            $profilePictureUrl = $user->profile_picture;
        }
        
        if (!$profilePictureUrl && !empty($user->profile_picture_url)) {
            $profilePictureUrl = $user->profile_picture_url;
        }
        
        if (method_exists($user, 'hasCustomProfilePicture') && 
            $user->hasCustomProfilePicture() &&
            method_exists($user, 'getProfilePictureUrl')) {
            $profilePictureUrl = $user->getProfilePictureUrl();
        }
        
        if ($profilePictureUrl && !str_starts_with($profilePictureUrl, 'http')) {
            $profilePictureUrl = asset('storage/' . ltrim($profilePictureUrl, '/'));
        }
        
        // Get counts safely
        $jobPostsCount = 0;
        $applicationsCount = 0;
        
        try {
            $jobPostsCount = $user->jabs()->count() ?? 0;
        } catch (Exception $e) {
            $jobPostsCount = 0;
        }
        
        try {
            $applicationsCount = $user->jobApplications()->count() ?? 0;
        } catch (Exception $e) {
            $applicationsCount = 0;
        }
        
        // Generate initials
        $initials = '';
        if ($user->name) {
            $nameParts = explode(' ', $user->name);
            $initials = strtoupper(substr($nameParts[0], 0, 1));
            if (count($nameParts) > 1) {
                $initials .= strtoupper(substr($nameParts[1], 0, 1));
            }
        }
    @endphp

    <!-- User Profile Header -->
    <div class="px-4 py-6 border-b border-gray-200">
        <div class="flex items-center space-x-3">
            <!-- Profile Picture -->
            <div class="relative">
                @if($profilePictureUrl)
                    <img src="{{ $profilePictureUrl }}" 
                         alt="{{ $user->name }}"
                         class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-md sidebar-profile-img"
                         id="sidebar-profile-img"
                         onload="document.getElementById('sidebar-avatar-fallback').classList.add('hidden');"
                         onerror="this.style.display='none'; document.getElementById('sidebar-avatar-fallback').classList.remove('hidden');">
                @endif
                
                <!-- Default Avatar with Initials -->
                <div id="sidebar-avatar-fallback" 
                     class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center shadow-md">
                    <span class="text-white font-bold text-lg">
                        {{ $initials }}
                    </span>
                </div>
                
                <!-- Online Status Indicator -->
                <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></div>
            </div>
            
            <!-- User Info -->
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-gray-900 truncate">{{ $user->name }}</p>
                <div class="flex items-center space-x-2">
                    <span class="text-xs px-2 py-0.5 rounded-full capitalize 
                        @if($user->role === 'admin') bg-purple-100 text-purple-800 
                        @else bg-blue-100 text-blue-800 @endif">
                        {{ $user->role }}
                    </span>
                    
                    @if($user->is_verified)
                        <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-800">
                            <i class="fas fa-check-circle text-xs mr-1"></i>Verified
                        </span>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Quick Stats -->
        @if(!$isAdmin)
            <div class="mt-4 grid grid-cols-2 gap-2">
                <div class="text-center p-2 bg-gray-50 rounded-lg">
                    <p class="text-sm font-semibold text-gray-900">{{ $jobPostsCount }}</p>
                    <p class="text-xs text-gray-500">Jobs</p>
                </div>
                <div class="text-center p-2 bg-gray-50 rounded-lg">
                    <p class="text-sm font-semibold text-gray-900">{{ $applicationsCount }}</p>
                    <p class="text-xs text-gray-500">Apps</p>
                </div>
            </div>
        @endif
    </div>

    <!-- NAVIGATION -->
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
        @if($isAdmin)
            <!-- ================= ADMIN DASHBOARD ================= -->
            <div class="space-y-1">
                <!-- Dashboard -->
                <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 hover:bg-gray-50">
                        <i class="fas fa-tachometer-alt w-5 h-5 text-blue-500"></i>
                        <span class="text-gray-700 font-medium">Dashboard</span>
                    </span>
                </x-nav-link>

                <!-- User Management -->
                <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users.*')">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 hover:bg-gray-50">
                        <i class="fas fa-users w-5 h-5 text-purple-500"></i>
                        <span class="text-gray-700 font-medium">User Management</span>
                    </span>
                </x-nav-link>

                <!-- Verification Management -->
                <x-nav-link :href="route('admin.verification.requests')" :active="request()->routeIs('admin.verification.*')">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 hover:bg-gray-50">
                        <i class="fas fa-user-check w-5 h-5 text-green-500"></i>
                        <span class="text-gray-700 font-medium">Verification Requests</span>
                        @php
                            $pendingCount = \App\Models\User::where('verification_status', 'pending')->count();
                        @endphp
                        @if($pendingCount > 0)
                            <span class="ml-auto inline-flex items-center justify-center px-2 py-0.5 text-xs font-bold leading-none text-white bg-red-500 rounded-full">
                                {{ $pendingCount }}
                            </span>
                        @endif
                    </span>
                </x-nav-link>

                <!-- Job Management -->
                <x-nav-link :href="route('admin.jobs')" :active="request()->routeIs('admin.jobs.*')">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 hover:bg-gray-50">
                        <i class="fas fa-briefcase w-5 h-5 text-orange-500"></i>
                        <span class="text-gray-700 font-medium">Job Management</span>
                    </span>
                </x-nav-link>

                <!-- Application Management -->
                <x-nav-link :href="route('admin.applications')" :active="request()->routeIs('admin.applications.*')">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 hover:bg-gray-50">
                        <i class="fas fa-file-alt w-5 h-5 text-indigo-500"></i>
                        <span class="text-gray-700 font-medium">Application Review</span>
                    </span>
                </x-nav-link>

                <!-- Reports & Analytics -->
                <x-nav-link :href="route('admin.reports')" :active="request()->routeIs('admin.reports.*')">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 hover:bg-gray-50">
                        <i class="fas fa-chart-bar w-5 h-5 text-teal-500"></i>
                        <span class="text-gray-700 font-medium">Reports & Analytics</span>
                    </span>
                </x-nav-link>

                <!-- System Management -->
                <x-nav-link :href="route('admin.maintenance')" :active="request()->routeIs('admin.maintenance')">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 hover:bg-gray-50">
                        <i class="fas fa-cogs w-5 h-5 text-gray-600"></i>
                        <span class="text-gray-700 font-medium">System Maintenance</span>
                    </span>
                </x-nav-link>

                <!-- Login Logs -->
                <x-nav-link :href="route('admin.login-logs')" :active="request()->routeIs('admin.login-logs')">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 hover:bg-gray-50">
                        <i class="fas fa-history w-5 h-5 text-blue-400"></i>
                        <span class="text-gray-700 font-medium">Login Logs</span>
                    </span>
                </x-nav-link>
            </div>

        @else
            <!-- ================= USER DASHBOARD ================= -->
            <div class="space-y-1">
                <!-- Verification Status Banner (if not verified) -->
                @if(!$isVerified)
                    <div class="mb-3 px-3">
                        <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border border-yellow-200 p-3 rounded-lg">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 mt-0.5">
                                    <i class="fas fa-exclamation-circle h-5 w-5 text-yellow-500"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-yellow-800 font-medium">
                                        @if($verificationStatus === 'pending')
                                            ⏳ Verification Under Review
                                        @elseif($verificationStatus === 'rejected')
                                            ❌ Verification Required
                                        @else
                                            📋 Complete Verification
                                        @endif
                                    </p>
                                    <div class="mt-1">
                                        <a href="{{ route('verification.status') }}" class="text-sm text-yellow-600 hover:text-yellow-800 font-medium inline-flex items-center">
                                            Check Status
                                            <i class="fas fa-arrow-right ml-1 text-xs"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Home & Dashboard -->
                <x-nav-link :href="route('user.dashboard')" :active="request()->routeIs('user.dashboard')">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 hover:bg-gray-50">
                        <i class="fas fa-home w-5 h-5 text-blue-500"></i>
                        <span class="text-gray-700 font-medium">Home</span>
                    </span>
                </x-nav-link>

                <!-- Profile Section -->
                <x-nav-link :href="route('profile')" :active="request()->routeIs('profile')">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 hover:bg-gray-50">
                        <i class="fas fa-user w-5 h-5 text-purple-500"></i>
                        <span class="text-gray-700 font-medium">My Profile</span>
                        <!-- Profile Picture Indicator -->
                        @if($profilePictureUrl)
                            <span class="ml-auto">
                                <i class="fas fa-image text-green-500 text-sm"></i>
                            </span>
                        @endif
                    </span>
                </x-nav-link>

                <!-- Verification Section -->
                <x-nav-link :href="route('verification.status')" :active="request()->routeIs('verification.status')">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 hover:bg-gray-50">
                        <i class="fas fa-user-check w-5 h-5 {{ $isVerified ? 'text-green-500' : 'text-yellow-500' }}"></i>
                        <span class="text-gray-700 font-medium">Verification Status</span>
                        @if(!$isVerified)
                            @if($verificationStatus === 'pending')
                                <span class="ml-auto inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock mr-1 text-xs"></i>
                                    Pending
                                </span>
                            @elseif($verificationStatus === 'rejected')
                                <span class="ml-auto inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times mr-1 text-xs"></i>
                                    Rejected
                                </span>
                            @else
                                <span class="ml-auto inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-exclamation mr-1 text-xs"></i>
                                    Required
                                </span>
                            @endif
                        @else
                            <span class="ml-auto inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check mr-1 text-xs"></i>
                                Verified
                            </span>
                        @endif
                    </span>
                </x-nav-link>

                @if(!$isVerified)
                    <x-nav-link :href="route('verification.request')" :active="request()->routeIs('verification.request')">
                        <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 hover:bg-gray-50">
                            <i class="fas fa-clipboard-check w-5 h-5 text-green-500"></i>
                            <span class="text-gray-700 font-medium">
                                @if($verificationStatus === 'rejected')
                                    Resubmit Verification
                                @else
                                    Submit Verification
                                @endif
                            </span>
                        </span>
                    </x-nav-link>
                @endif

                <!-- Availability -->
                <x-nav-link :href="route('user.availability')" :active="request()->routeIs('user.availability')">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 hover:bg-gray-50">
                        <i class="fas fa-calendar-alt w-5 h-5 text-indigo-500"></i>
                        <span class="text-gray-700 font-medium">Availability</span>
                    </span>
                </x-nav-link>

                <!-- Job Posting Section -->
                <x-nav-link :href="route('user.job-post')" :active="request()->routeIs('user.job-post')" :disabled="!$isVerified">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 {{ $isVerified ? 'hover:bg-gray-50' : 'opacity-60' }}">
                        <i class="fas fa-plus-circle w-5 h-5 text-green-500"></i>
                        <span class="{{ $isVerified ? 'text-gray-700 font-medium' : 'text-gray-500 font-medium' }}">
                            Post New Job
                        </span>
                        @if(!$isVerified)
                            <span class="ml-auto">
                                <i class="fas fa-lock w-4 h-4 text-gray-400"></i>
                            </span>
                        @endif
                    </span>
                </x-nav-link>

                <!-- Job Browsing Section -->
                <x-nav-link :href="route('user.find-jobs')" :active="request()->routeIs('user.find-jobs')" :disabled="!$isVerified">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 {{ $isVerified ? 'hover:bg-gray-50' : 'opacity-60' }}">
                        <i class="fas fa-search w-5 h-5 text-blue-500"></i>
                        <span class="{{ $isVerified ? 'text-gray-700 font-medium' : 'text-gray-500 font-medium' }}">
                            Find Jobs
                        </span>
                        @if(!$isVerified)
                            <span class="ml-auto">
                                <i class="fas fa-lock w-4 h-4 text-gray-400"></i>
                            </span>
                        @endif
                    </span>
                </x-nav-link>

                <x-nav-link :href="route('user.my-job-posts')" :active="request()->routeIs('user.my-job-posts')" :disabled="!$isVerified">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 {{ $isVerified ? 'hover:bg-gray-50' : 'opacity-60' }}">
                        <i class="fas fa-list-alt w-5 h-5 text-orange-500"></i>
                        <span class="{{ $isVerified ? 'text-gray-700 font-medium' : 'text-gray-500 font-medium' }}">
                            My Job Posts
                        </span>
                        @if(!$isVerified)
                            <span class="ml-auto">
                                <i class="fas fa-lock w-4 h-4 text-gray-400"></i>
                            </span>
                        @endif
                    </span>
                </x-nav-link>

                <!-- Applications Section -->
                <x-nav-link :href="route('user.my-applications')" :active="request()->routeIs('user.my-applications')" :disabled="!$isVerified">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 {{ $isVerified ? 'hover:bg-gray-50' : 'opacity-60' }}">
                        <i class="fas fa-file-contract w-5 h-5 text-indigo-500"></i>
                        <span class="{{ $isVerified ? 'text-gray-700 font-medium' : 'text-gray-500 font-medium' }}">
                            My Applications
                        </span>
                        @if(!$isVerified)
                            <span class="ml-auto">
                                <i class="fas fa-lock w-4 h-4 text-gray-400"></i>
                            </span>
                        @endif
                    </span>
                </x-nav-link>

                <x-nav-link :href="route('user.hiring-management')" :active="request()->routeIs('user.hiring-management')" :disabled="!$isVerified">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 {{ $isVerified ? 'hover:bg-gray-50' : 'opacity-60' }}">
                        <i class="fas fa-user-tie w-5 h-5 text-teal-500"></i>
                        <span class="{{ $isVerified ? 'text-gray-700 font-medium' : 'text-gray-500 font-medium' }}">
                            Hiring Management
                        </span>
                        @if(!$isVerified)
                            <span class="ml-auto">
                                <i class="fas fa-lock w-4 h-4 text-gray-400"></i>
                            </span>
                        @endif
                    </span>
                </x-nav-link>

                <!-- Tracking Section -->
                <x-nav-link :href="route('user.job-status-tracking')" :active="request()->routeIs('user.job-status-tracking')" :disabled="!$isVerified">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 {{ $isVerified ? 'hover:bg-gray-50' : 'opacity-60' }}">
                        <i class="fas fa-chart-line w-5 h-5 text-purple-500"></i>
                        <span class="{{ $isVerified ? 'text-gray-700 font-medium' : 'text-gray-500 font-medium' }}">
                            Job Status Tracking
                        </span>
                        @if(!$isVerified)
                            <span class="ml-auto">
                                <i class="fas fa-lock w-4 h-4 text-gray-400"></i>
                            </span>
                        @endif
                    </span>
                </x-nav-link>

                <!-- Communication Section -->
                <x-nav-link :href="route('user.notifications')" :active="request()->routeIs('user.notifications')">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 hover:bg-gray-50">
                        <i class="fas fa-bell w-5 h-5 text-yellow-500"></i>
                        <span class="text-gray-700 font-medium">Notifications</span>
                    </span>
                </x-nav-link>

                <x-nav-link :href="route('user.messages')" :active="request()->routeIs('user.messages')">
                    <span class="flex items-center gap-3 py-2.5 px-3 rounded-lg transition-all duration-200 hover:bg-gray-50">
                        <i class="fas fa-envelope w-5 h-5 text-red-500"></i>
                        <span class="text-gray-700 font-medium">Messages</span>
                    </span>
                </x-nav-link>
            </div>
        @endif
    </nav>
</div>

<script>
function reloadSidebarImage() {
    const img = document.getElementById('sidebar-profile-img');
    if (img && img.src) {
        const url = new URL(img.src);
        url.searchParams.set('t', Date.now());
        img.src = url.toString();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Check if we have a profile image
    const img = document.getElementById('sidebar-profile-img');
    if (img) {
        // Auto-test after 1 second
        setTimeout(() => {
            if (img.complete && img.naturalWidth === 0) {
                img.style.display = 'none';
                const fallback = document.getElementById('sidebar-avatar-fallback');
                if (fallback) fallback.classList.remove('hidden');
            }
        }, 1000);
    }
    
    // Listen for Livewire updates
    if (typeof Livewire !== 'undefined') {
        Livewire.hook('response', ({ status }) => {
            if (status === 200) {
                setTimeout(reloadSidebarImage, 300);
            }
        });
    }
});

// Force reload sidebar image after profile update
window.addEventListener('profilePictureUpdated', function() {
    setTimeout(reloadSidebarImage, 500);
});
</script>