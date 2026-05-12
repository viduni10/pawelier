<x-admin-layout>
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('users.index') }}" class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition shadow-sm">
                <i class="fa fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Edit User: {{ $user->name }}</h1>
                <p class="text-sm text-gray-500 mt-1">Update user account information and roles.</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden max-w-3xl">
        <div class="p-6 md:p-8">
            
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-start shadow-sm">
                    <i class="fa fa-exclamation-circle mt-1 mr-3"></i>
                    <ul class="list-disc pl-5 font-medium text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="name">Full Name *</label>
                        <input class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition" type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="email">Email Address *</label>
                        <input class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition" type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="password">Password</label>
                        <input class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition" type="password" name="password" id="password" placeholder="Leave blank to keep current password">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="role">User Role *</label>
                        <select class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 transition bg-white" name="role" id="role" required>
                            <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>Customer (User)</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                        @if(auth()->id() === $user->id)
                            <p class="text-xs text-red-500 mt-2"><i class="fa fa-exclamation-triangle mr-1"></i> Warning: If you change your own role, you may lose access to the admin dashboard.</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center justify-end mt-8 pt-6 border-t border-gray-100">
                    <a href="{{ route('users.index') }}" class="px-6 py-2.5 text-gray-700 bg-white border border-gray-300 rounded-lg font-medium hover:bg-gray-50 focus:outline-none transition shadow-sm mr-4">
                        Cancel
                    </a>
                    <button class="px-6 py-2.5 text-white bg-orange-600 rounded-lg font-medium hover:bg-orange-700 focus:outline-none transition shadow-sm flex items-center">
                        <i class="fa fa-sync-alt mr-2"></i> Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
