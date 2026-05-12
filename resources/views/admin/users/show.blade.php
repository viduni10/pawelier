<x-admin-layout>
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('users.index') }}" class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition shadow-sm">
                <i class="fa fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">User Details</h1>
                <p class="text-sm text-gray-500 mt-1">Viewing information for {{ $user->name }}.</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('users.edit', $user) }}" class="px-4 py-2 bg-blue-50 text-blue-700 font-medium rounded-lg hover:bg-blue-100 transition shadow-sm flex items-center">
                <i class="fa fa-edit mr-2"></i> Edit
            </a>
            @if(auth()->id() !== $user->id)
            <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-50 text-red-700 font-medium rounded-lg hover:bg-red-100 transition shadow-sm flex items-center">
                    <i class="fa fa-trash-alt mr-2"></i> Delete
                </button>
            </form>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden max-w-4xl">
        <div class="p-6 md:p-8">
            <div class="flex items-start mb-8 pb-8 border-b border-gray-100">
                <div class="flex-shrink-0 h-24 w-24 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-bold border border-orange-200 text-4xl mr-6">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-gray-500 text-lg mb-2">{{ $user->email }}</p>
                    <div class="flex gap-2">
                        @if($user->role === 'admin')
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800 border border-purple-200">
                                <i class="fa fa-shield-alt mr-1 mt-0.5"></i> Administrator
                            </span>
                        @else
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 border border-blue-200">
                                <i class="fa fa-user mr-1 mt-0.5"></i> Customer
                            </span>
                        @endif
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 border border-gray-200">
                            ID: {{ $user->id }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Account Information</h3>
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Joined Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('F d, Y \a\t h:i A') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->updated_at->format('F d, Y \a\t h:i A') }}</dd>
                        </div>
                        @if($user->email_verified_at)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email Verification</dt>
                            <dd class="mt-1 text-sm text-green-600 flex items-center">
                                <i class="fa fa-check-circle mr-1"></i> Verified on {{ $user->email_verified_at->format('M d, Y') }}
                            </dd>
                        </div>
                        @else
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email Verification</dt>
                            <dd class="mt-1 text-sm text-amber-600 flex items-center">
                                <i class="fa fa-exclamation-circle mr-1"></i> Not verified
                            </dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
