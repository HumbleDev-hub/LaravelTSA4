<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900">
                    Welcome back, {{ Auth::user()->name }}
                </h1>

                <p class="mt-1 text-gray-600">
                    Here is a quick summary of your tasks.
                </p>
            </div>

            <div class="grid gap-5 sm:grid-cols-3">
                <div class="rounded-lg bg-white p-5 shadow">
                    <p class="text-sm font-medium text-gray-500">
                        Active Tasks
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $totalTasks }}
                    </p>
                </div>

                <div class="rounded-lg bg-white p-5 shadow">
                    <p class="text-sm font-medium text-gray-500">
                        Pending
                    </p>

                    <p class="mt-2 text-3xl font-bold text-yellow-600">
                        {{ $pendingTasks }}
                    </p>
                </div>

                <div class="rounded-lg bg-white p-5 shadow">
                    <p class="text-sm font-medium text-gray-500">
                        Completed
                    </p>

                    <p class="mt-2 text-3xl font-bold text-green-600">
                        {{ $completedTasks }}
                    </p>
                </div>
            </div>

            <div class="mt-8 rounded-lg bg-white p-6 shadow">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">
                        Recent Tasks
                    </h2>

                    <a
                        href="{{ route('tasks.index') }}"
                        class="text-sm font-semibold text-slate-700 hover:text-slate-900"
                    >
                        View all
                    </a>
                </div>

                <div class="mt-4 divide-y divide-gray-200">
                    @forelse ($recentTasks as $task)
                        <div class="flex items-center justify-between py-4">
                            <span class="text-gray-800">
                                {{ $task->title }}
                            </span>

                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                {{ $task->status === 'done'
                                    ? 'bg-green-100 text-green-800'
                                    : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($task->status) }}
                            </span>
                        </div>
                    @empty
                        <p class="py-4 text-gray-500">
                            No active tasks yet.
                        </p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>