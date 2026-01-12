<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-lg flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                        Global Announcements
                    </h1>
                </div>
                <div class="text-sm text-gray-600">
                    Broadcast messages to all platform users
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="px-3 py-1.5 bg-white rounded-lg border border-gray-200/50">
                    <span class="text-sm text-gray-600">
                        {{ $announcements->count() }} announcements
                    </span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="px-3 sm:px-4 lg:px-6 py-4 sm:py-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
            <!-- Create Announcement Form -->
            <div class="lg:col-span-1">
                <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-gray-200/50">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-900">Create Announcement</h3>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1">Send a broadcast to all users</p>
                    </div>

                    <form action="{{ route('admin.announcement.store') }}" method="POST" class="p-4 sm:p-6 space-y-4">
                        @csrf

                        <!-- Title -->
                        <div class="space-y-1.5">
                            <label class="block text-xs sm:text-sm font-medium text-gray-700">Title</label>
                            <input type="text"
                                   name="title"
                                   required
                                   placeholder="Enter announcement title"
                                   class="w-full px-3 py-2.5 text-sm bg-white border border-gray-200/50 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors duration-200">
                        </div>

                        <!-- Type -->
                        <div class="space-y-1.5">
                            <label class="block text-xs sm:text-sm font-medium text-gray-700">Type</label>
                            <select name="type"
                                    class="w-full px-3 py-2.5 text-sm bg-white border border-gray-200/50 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors duration-200">
                                <option value="info">Info (Blue)</option>
                                <option value="warning">Warning (Yellow)</option>
                                <option value="danger">Urgent (Red)</option>
                                <option value="success">Success (Green)</option>
                            </select>
                        </div>

                        <!-- Message -->
                        <div class="space-y-1.5">
                            <label class="block text-xs sm:text-sm font-medium text-gray-700">Message</label>
                            <textarea name="message"
                                      rows="4"
                                      required
                                      placeholder="Enter announcement message"
                                      class="w-full px-3 py-2.5 text-sm bg-white border border-gray-200/50 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors duration-200"></textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg hover:shadow-lg transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <span>Broadcast Announcement</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Announcements List -->
            <div class="lg:col-span-2">
                @if($announcements->isEmpty())
                <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-gray-200/50 shadow-sm overflow-hidden">
                    <div class="p-8 text-center">
                        <div class="w-12 h-12 mx-auto bg-gray-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                            </svg>
                        </div>
                        <h4 class="mt-4 text-sm font-medium text-gray-900">No announcements yet</h4>
                        <p class="mt-1 text-xs text-gray-500">Create your first announcement to broadcast to all users</p>
                    </div>
                </div>
                @else
                <div class="space-y-3 sm:space-y-4">
                    @foreach($announcements as $announcement)
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl border border-gray-200/50 shadow-sm overflow-hidden hover:shadow-md transition-shadow duration-200">
                        <!-- Announcement Header -->
                        <div class="p-4 sm:p-6 border-b border-gray-200/50 flex items-start justify-between">
                            <div class="space-y-2 flex-1">
                                <!-- Type and Date -->
                                <div class="flex flex-wrap items-center gap-2">
                                    @php
                                        $typeConfig = [
                                            'danger' => ['bg' => 'bg-red-500/10', 'text' => 'text-red-700', 'dot' => 'bg-red-500'],
                                            'warning' => ['bg' => 'bg-yellow-500/10', 'text' => 'text-yellow-700', 'dot' => 'bg-yellow-500'],
                                            'success' => ['bg' => 'bg-green-500/10', 'text' => 'text-green-700', 'dot' => 'bg-green-500'],
                                            'info' => ['bg' => 'bg-blue-500/10', 'text' => 'text-blue-700', 'dot' => 'bg-blue-500'],
                                        ];
                                        $config = $typeConfig[$announcement->type] ?? $typeConfig['info'];
                                    @endphp
                                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $config['bg'] }} {{ $config['text'] }}">
                                        <div class="w-1.5 h-1.5 {{ $config['dot'] }} rounded-full"></div>
                                        <span class="text-xs font-medium uppercase">{{ $announcement->type }}</span>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $announcement->created_at->format('M d, Y · h:i A') }}
                                    </div>
                                </div>

                                <!-- Title -->
                                <h4 class="text-base sm:text-lg font-semibold text-gray-900">{{ $announcement->title }}</h4>
                            </div>

                            <!-- Delete Button -->
                            <form action="{{ route('admin.announcement.destroy', $announcement->id) }}" method="POST"
                                  class="ml-4"
                                  onsubmit="return confirm('Are you sure you want to delete this announcement?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50/50 rounded-lg transition-colors duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>

                        <!-- Announcement Message -->
                        <div class="p-4 sm:p-6">
                            <div class="text-sm sm:text-base text-gray-600 leading-relaxed">
                                {{ $announcement->message }}
                            </div>
                        </div>

                        <!-- Announcement Footer -->
                        <div class="px-4 sm:px-6 py-3 bg-gray-50/50 border-t border-gray-200/50">
                            <div class="flex items-center justify-between">
                                <div class="text-xs text-gray-500">
                                    Sent {{ $announcement->created_at->diffForHumans() }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    ID: {{ $announcement->id }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
