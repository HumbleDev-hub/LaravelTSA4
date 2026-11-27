<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Task
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="rounded-lg bg-white p-6 shadow">
                <h1 class="mb-2 text-2xl font-bold text-gray-900">
                    Edit Task
                </h1>

                <p class="mb-6 text-sm text-gray-600">
                    Update the task details and save your changes.
                </p>

                <form action="{{ route('tasks.update', $task) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <label
                        for="title"
                        class="block text-sm font-semibold text-gray-700"
                    >
                        Task title
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $task->title) }}"
                        class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                    >

                    @error('title')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    <label
                        for="status"
                        class="mt-5 block text-sm font-semibold text-gray-700"
                    >
                        Status
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                    >
                        <option
                            value="pending"
                            @selected(old('status', $task->status) === 'pending')
                        >
                            Pending
                        </option>

                        <option
                            value="done"
                            @selected(old('status', $task->status) === 'done')
                        >
                            Done
                        </option>
                    </select>

                    @error('status')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    <div class="mt-6 flex items-center gap-3">
                        <button
                            type="submit"
                            class="rounded bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700"
                        >
                            Update Task
                        </button>

                        <a
                            href="{{ route('tasks.index') }}"
                            class="text-sm font-semibold text-gray-600 hover:text-gray-900"
                        >
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>