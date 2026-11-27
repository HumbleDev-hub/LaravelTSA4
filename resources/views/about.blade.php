<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            About LaravelTSA4
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow">
                <h1 class="text-2xl font-bold text-gray-900">
                    Tasks for Today
                </h1>

                <p class="mt-4 text-gray-600">
                    LaravelTSA4 is a simple task management system built with
                    Laravel. It allows users to create, update, complete, and
                    archive their daily tasks.
                </p>

                <p class="mt-3 text-gray-600">
                    Task management actions are protected by authentication,
                    while completed tasks can trigger a safe test email
                    notification through Laravel's log mail driver.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>