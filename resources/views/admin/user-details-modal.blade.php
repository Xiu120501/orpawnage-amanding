<div class="space-y-6">
  <!-- User Info Section -->
  <div class="flex items-start space-x-4">
    <div class="flex-shrink-0 h-16 w-16">
      <img class="h-16 w-16 rounded-full" src="{{ asset('images/profile_pic.png') }}" alt="Avatar">
    </div>
    <div class="flex-1">
      <div class="flex items-center justify-between">
        <h3 class="text-lg font-medium text-gray-900">{{ $user->username ?? 'No Name' }}</h3>
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
          @if($user->is_banned) bg-red-100 text-red-800
          @elseif($user->is_temporarily_banned) bg-orange-100 text-orange-800
          @elseif($user->isSuperAdmin) bg-orange-100 text-orange-800
          @elseif($user->isAdmin) bg-purple-100 text-purple-800
          @elseif($user->email_verified_at) bg-green-100 text-green-800
          @else bg-yellow-100 text-yellow-800 @endif">
          @if($user->is_banned) Banned
          @elseif($user->is_temporarily_banned) Temporarily Banned
          @elseif($user->isSuperAdmin) SuperAdmin
          @elseif($user->isAdmin) Admin
          @elseif($user->email_verified_at) Active
          @else Unverified @endif
        </span>
      </div>
      <p class="text-sm text-gray-500">{{ $user->email }}</p>
      <p class="text-sm text-gray-500 mt-1">Joined: {{ $user->created_at->format('M d, Y') }}</p>

      @if($user->is_banned)
      <div class="mt-3 p-3 bg-red-50 border-l-4 border-red-500 rounded">
        <div class="flex items-start">
          <i class="ph-fill ph-warning-circle text-red-600 text-lg mt-0.5 mr-2"></i>
          <div class="flex-1">
            <p class="text-sm font-medium text-red-800">Permanently Banned</p>
            <p class="text-sm text-red-700 mt-1">{{ $user->ban_reason ?? 'No reason provided' }}</p>
            <p class="text-xs text-red-600 mt-1">Banned on {{ $user->banned_at->format('M d, Y') }}</p>
          </div>
        </div>
      </div>
      @endif

      @if($user->is_temporarily_banned)
      <div class="mt-3 p-3 bg-orange-50 border-l-4 border-orange-500 rounded">
        <div class="flex items-start">
          <i class="ph-fill ph-clock text-orange-600 text-lg mt-0.5 mr-2"></i>
          <div class="flex-1">
            <p class="text-sm font-medium text-orange-800">Temporarily Banned</p>
            <p class="text-sm text-orange-700 mt-1">{{ $user->temporary_ban_reason ?? 'No reason provided' }}</p>
            <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1 text-xs text-orange-600">
              <span>Banned: {{ $user->temporarily_banned_at->format('M d, Y') }}</span>
              <span>Expires: {{ $user->temporary_ban_expires_at->format('M d, Y \a\t g:i A') }}</span>
            </div>
          </div>
        </div>
      </div>
      @endif
    </div>
  </div>

  <!-- Action Buttons -->
  <div class="border-t border-b border-gray-200 py-4">
    @if($user->is_banned)
      <!-- Unban Action -->
      <button type="button" onclick="window.parent.openUnbanModal('{{ $user->id }}', '{{ route('admin.users.unban', $user) }}')"
        class="w-full flex items-center justify-center gap-2 bg-green-600 px-4 py-3 text-white hover:bg-green-700 rounded-lg transition-colors font-medium">
        <i class="ph-fill ph-arrow-counter-clockwise text-lg"></i>
        <span>Unban User</span>
      </button>
    @elseif($user->is_temporarily_banned)
      <!-- Lift Temporary Ban Action -->
      <button type="button" onclick="window.parent.openLiftTempBanModal('{{ $user->id }}', '{{ route('admin.users.unban', $user) }}')"
        class="w-full flex items-center justify-center gap-2 bg-green-600 px-4 py-3 text-white hover:bg-green-700 rounded-lg transition-colors font-medium">
        <i class="ph-fill ph-arrow-counter-clockwise text-lg"></i>
        <span>Lift Temporary Ban</span>
      </button>
    @elseif(!$user->email_verified_at)
      <!-- Delete Unverified User -->
      <button type="button" onclick="window.parent.openDeleteUserModal('{{ $user->id }}', '{{ route('admin.users.delete', $user) }}')"
        class="w-full flex items-center justify-center gap-2 bg-red-600 px-4 py-3 text-white hover:bg-red-700 rounded-lg transition-colors font-medium">
        <i class="ph-fill ph-trash text-lg"></i>
        <span>Delete Unverified User</span>
      </button>
    @else
      <div class="space-y-3">
        <!-- Admin Privileges Controls (Only for SuperAdmin) -->
        @if(auth()->user()->isSuperAdmin && !$user->isSuperAdmin)
          @if($user->isAdmin)
            <button onclick="window.parent.openRevokeAdminModal('{{ $user->id }}', '{{ route('admin.users.revoke-admin', $user) }}')"
              class="w-full flex items-center justify-center gap-2 bg-purple-600 px-4 py-3 text-white hover:bg-purple-700 rounded-lg transition-colors font-medium">
              <i class="ph-fill ph-shield-slash text-lg"></i>
              <span>Revoke Admin Privileges</span>
            </button>
          @else
            <button onclick="window.parent.openGrantAdminModal('{{ $user->id }}', '{{ route('admin.users.grant-admin', $user) }}')"
              class="w-full flex items-center justify-center gap-2 bg-purple-600 px-4 py-3 text-white hover:bg-purple-700 rounded-lg transition-colors font-medium">
              <i class="ph-fill ph-shield-check text-lg"></i>
              <span>Grant Admin Privileges</span>
            </button>
          @endif
        @endif

        @if (!$user->isSuperAdmin)
        <!-- Ban Actions -->
        <div class="grid grid-cols-2 gap-3">
          <button type="button" onclick="window.parent.showBanModal('{{ $user->id }}')"
            class="flex items-center justify-center gap-2 bg-red-600 px-4 py-3 text-white hover:bg-red-700 rounded-lg transition-colors font-medium">
            <i class="ph-fill ph-prohibit text-lg"></i>
            <span>Ban User</span>
          </button>

          <button type="button" onclick="window.parent.showTemporaryBanModal('{{ $user->id }}')"
            class="flex items-center justify-center gap-2 bg-orange-600 px-4 py-3 text-white hover:bg-orange-700 rounded-lg transition-colors font-medium">
            <i class="ph-fill ph-clock text-lg"></i>
            <span>Temp Ban</span>
          </button>
        </div>
        @endif

        <!-- Password Reset -->
        <button type="button" onclick="window.parent.openPasswordResetModal('{{ $user->id }}', '{{ route('admin.users.password-reset', $user) }}')"
          class="w-full flex items-center justify-center gap-2 bg-blue-600 px-4 py-3 text-white hover:bg-blue-700 rounded-lg transition-colors font-medium">
          <i class="ph-fill ph-key text-lg"></i>
          <span>Send Password Reset Email</span>
        </button>
      </div>
    @endif
  </div>

  <!-- User Activity Sections -->
  <div class="grid grid-cols-2 gap-4">
    <!-- Adoption Applications -->
    <div class="bg-gray-50 p-4 rounded-lg">
      <h4 class="font-medium text-gray-900 mb-2">Adoption Applications</h4>
      @if($user->adoptionApplications->isEmpty())
      <p class="text-sm text-gray-500">No applications</p>
      @else
      <div class="text-sm">
        <div class="font-medium">{{ $user->adoptionApplications->first()->transaction_number }}</div>
        <div class="text-gray-500">{{ $user->adoptionApplications->first()->previous_status ?:
          $user->adoptionApplications->first()->status }}</div>
        <div class="text-xs text-gray-400">{{ $user->adoptionApplications->first()->created_at->format('M d, Y') }}
        </div>
      </div>
      <button onclick="window.parent.showApplicationsModal('adoption', {{ json_encode($user->adoptionApplications) }})"
        class="text-blue-500 text-sm mt-2 inline-block">View all ({{ $user->adoptionApplications->count() }})</button>
      @endif
    </div>

    <!-- Surrender Applications -->
    <div class="bg-gray-50 p-4 rounded-lg">
      <h4 class="font-medium text-gray-900 mb-2">Surrender Applications</h4>
      @if($user->surrenderApplications->isEmpty())
      <p class="text-sm text-gray-500">No applications</p>
      @else
      <div class="text-sm">
        <div class="font-medium">{{ $user->surrenderApplications->first()->transaction_number }}</div>
        <div class="text-gray-500">{{ $user->surrenderApplications->first()->previous_status ?:
          $user->surrenderApplications->first()->status }}</div>
        <div class="text-xs text-gray-400">{{ $user->surrenderApplications->first()->created_at->format('M d, Y') }}
        </div>
      </div>
      <button onclick="window.parent.showApplicationsModal('surrender', {{ json_encode($user->surrenderApplications) }})"
        class="text-blue-500 text-sm mt-2 inline-block">View all ({{ $user->surrenderApplications->count() }})</button>
      @endif
    </div>

    <!-- Abuse Reports -->
    <div class="bg-gray-50 p-4 rounded-lg">
      <h4 class="font-medium text-gray-900 mb-2">Abuse Reports</h4>
      @if($user->animalAbuseReports->isEmpty())
      <p class="text-sm text-gray-500">No reports</p>
      @else
      <div class="text-sm">
        <div class="font-medium">{{ $user->animalAbuseReports->first()->report_number }}</div>
        <div class="text-gray-500">{{ $user->animalAbuseReports->first()->previous_status ?:
          $user->animalAbuseReports->first()->previous_status }}</div>
        <div class="text-xs text-gray-400">{{ $user->animalAbuseReports->first()->created_at->format('M d, Y') }}</div>
      </div>
      <button onclick="window.parent.showApplicationsModal('abuse', {{ json_encode($user->animalAbuseReports) }})"
        class="text-blue-500 text-sm mt-2 inline-block">View all ({{ $user->animalAbuseReports->count() }})</button>
      @endif
    </div>

    <!-- Missing Pet Reports -->
    <div class="bg-gray-50 p-4 rounded-lg">
      <h4 class="font-medium text-gray-900 mb-2">Missing Pet Reports</h4>
      @if($user->missingPetReports->isEmpty())
      <p class="text-sm text-gray-500">No reports</p>
      @else
      <div class="text-sm">
        <div class="font-medium">{{ $user->missingPetReports->first()->report_number }}</div>
        <div class="text-gray-500">{{ $user->missingPetReports->first()->previous_status ?:
          $user->missingPetReports->first()->status }}</div>
        <div class="text-xs text-gray-400">{{ $user->missingPetReports->first()->created_at->format('M d, Y') }}</div>
      </div>
      <button onclick="window.parent.showApplicationsModal('missing', {{ json_encode($user->missingPetReports) }})"
        class="text-blue-500 text-sm mt-2 inline-block">View all ({{ $user->missingPetReports->count() }})</button>
      @endif
    </div>
  </div>
</div>