<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>LaravelTSA4</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen">

        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5">
                <a
                    href="{{ route('tasks.index') }}"
                    class="text-xl font-bold text-slate-900"
                >
                    LaravelTSA4
                </a>

                <nav class="flex items-center gap-5 text-sm font-semibold">
                    <a
                        href="{{ route('tasks.index') }}"
                        class="text-slate-600 hover:text-slate-900"
                    >
                        Tasks
                    </a>

                    <a
                        href="{{ route('about') }}"
                        class="text-slate-600 hover:text-slate-900"
                    >
                        About
                    </a>

                    @auth
                        <a
                            href="{{ route('dashboard') }}"
                            class="text-slate-600 hover:text-slate-900"
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="text-slate-600 hover:text-slate-900"
                        >
                            Log in
                        </a>

                        <a
                            href="{{ route('register') }}"
                            class="rounded bg-slate-800 px-4 py-2 text-white hover:bg-slate-700"
                        >
                            Register
                        </a>
                    @endauth
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-6 py-20">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">
                    Task management system
                </p>

                <h1 class="mt-4 text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">
                    Keep today's work organized.
                </h1>

                <p class="mt-5 text-lg leading-8 text-slate-600">
                    LaravelTSA4 helps you record tasks, update their progress,
                    and keep completed work out of your active list.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a
                        href="{{ route('tasks.index') }}"
                        class="rounded bg-slate-800 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-700"
                    >
                        View Tasks
                    </a>

                    @guest
                        <a
                            href="{{ route('register') }}"
                            class="rounded border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                        >
                            Create an Account
                        </a>
                    @endguest
                </div>
            </div>

            <div class="mt-16 grid gap-5 sm:grid-cols-3">
                <div class="rounded-lg border border-slate-200 bg-white p-5">
                    <h2 class="font-semibold text-slate-900">
                        Create
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Add tasks with simple server-side validation.
                    </p>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-5">
                    <h2 class="font-semibold text-slate-900">
                        Update
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Change task details and mark work as completed.
                    </p>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-5">
                    <h2 class="font-semibold text-slate-900">
                        Stay informed
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Completed tasks generate a safe test email notification.
                    </p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>