<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tasks for Today
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded bg-green-100 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        My Tasks
                    </h1>
                    <p class="text-sm text-gray-600">
                        Keep track of the work that still needs to be done.
                    </p>
                </div>

                @auth
                    <a
                        href="{{ route('tasks.create') }}"
                        class="rounded bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700"
                    >
                        Add Task
                    </a>
                @endauth
            </div>

            <div class="overflow-hidden rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-slate-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-white">
                                Task
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-white">
                                Status
                            </th>
                            @auth
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-white">
                                    Actions
                                </th>
                            @endauth
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($tasks as $task)
                            <tr>
                                <td class="px-6 py-4 text-gray-900">
                                    {{ $task->title }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                                        {{ $task->status === 'done'
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($task->status) }}
                                    </span>
                                </td>

                                @auth
                                    <td class="px-6 py-4 text-right">
                                        <a
                                            href="{{ route('tasks.edit', $task) }}"
                                            class="mr-3 text-sm font-semibold text-slate-700 hover:text-slate-900"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('tasks.destroy', $task) }}"
                                            method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Archive this task?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="text-sm font-semibold text-red-600 hover:text-red-800"
                                            >
                                                Archive
                                            </button>
                                        </form>
                                    </td>
                                @endauth
                            </tr>
                        @empty
                            <tr>
                                <td
                                    colspan="{{ auth()->check() ? 3 : 2 }}"
                                    class="px-6 py-8 text-center text-gray-500"
                                >
                                    No active tasks found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>