<x-layouts.dashboard>

<div class="max-w-7xl mx-auto px-6 pB-6 h-[calc(100vh-80px)] flex flex-col">

    <!-- Back -->
    <div class="flex items-start justify-between mb-6">

        <div>

            <h1 class="text-4xl font-bold tracking-tight text-gray-900">
                Task Details
            </h1>

            <p class="mt-2 text-gray-500">
                Manage and review this task.
            </p>

        </div>

        <a href="{{ route('tasks.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition-all duration-300 hover:bg-gray-50 hover:shadow-md hover:-translate-y-0.5">

            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-4 h-4"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor">

                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 19l-7-7 7-7"/>

            </svg>

            Back

        </a>

    </div>

    <div class="flex-1 min-h-0 rounded-3xl">
        <div class="grid grid-cols-1 lg:grid-cols-[1.8fr_1fr] gap-4 h-full">

            <!-- LEFT -->
            <div class="space-y-6 h-full min-h-0 overflow-y-auto pr-3 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">

                <!-- old Header -->
                <!-- <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-7">

                    <h1 class="text-3xl font-bold text-slate-900">
                        {{ $task->title }}
                    </h1>

                    <p class="mt-4 text-gray-500 leading-7">
                        {{ $task->description ?: 'No description available.' }}
                    </p>

                </div> -->

                <!-- header -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 py-10 px-8">
                    <h1 class="text-3xl font-bold text-gray-900">
                        {{ $task->title }}
                    </h1>

                    <div class="mt-3 flex flex-wrap items-center gap-3 text-sm text-gray-500">

                        <span class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24">
                                <path d="M0 0h24v24H0z" fill="none" />
                                <g stroke="#ffbb5d" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                    <path fill="#ffbb5d" fill-opacity="0" stroke-dasharray="62" d="M12 7h8c0.55 0 1 0.45 1 1v10c0 0.55 -0.45 1 -1 1h-16c-0.55 0 -1 -0.45 -1 -1v-11Z">
                                        <animate fill="freeze" attributeName="stroke-dashoffset" dur="0.6s" values="62;0" />
                                        <animate fill="freeze" attributeName="fill-opacity" begin="0.8s" dur="0.4s" to="1" />
                                    </path>
                                    <path fill="none" d="M12 7h-9v-1c0 -0.55 0.45 -1 1 -1h6Z" opacity="0">
                                        <set fill="freeze" attributeName="opacity" begin="0.6s" to="1" />
                                        <animate fill="freeze" attributeName="d" begin="0.6s" dur="0.2s" values="M12 7h-9v0c0 0 0.45 0 1 0h6Z;M12 7h-9v-1c0 -0.55 0.45 -1 1 -1h6Z" />
                                    </path>
                                </g>
                            </svg>

                            {{ $task->project?->name ?? 'No Project' }}
                        </span>

                        <span>•</span>

                        <span class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="1.5em"
                                height="1.5em"
                                viewBox="0 0 24 24">
                                
                                <defs>
                                    <linearGradient id="calendarGradient"
                                        x1="0%"
                                        y1="0%"
                                        x2="100%"
                                        y2="100%">

                                        <stop offset="0%" stop-color="#3B82F6"/>
                                        <stop offset="100%" stop-color="#8B5CF6"/>

                                    </linearGradient>

                                </defs>

                                <g
                                    stroke="url(#calendarGradient)"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">

                                    <!-- Calendar Body -->
                                    <path
                                        fill="url(#calendarGradient)"
                                        fill-opacity="0"
                                        stroke-dasharray="52"
                                        stroke-dashoffset="52"
                                        d="M4 6.5A1.5 1.5 0 0 1 5.5 5h13A1.5 1.5 0 0 1 20 6.5v12A1.5 1.5 0 0 1 18.5 20h-13A1.5 1.5 0 0 1 4 18.5z">

                                        <animate
                                            attributeName="stroke-dashoffset"
                                            values="52;0"
                                            dur="0.55s"
                                            fill="freeze"/>

                                        <animate
                                            attributeName="fill-opacity"
                                            begin="0.55s"
                                            dur="0.35s"
                                            values="0;0.18"
                                            fill="freeze"/>

                                    </path>

                                    <!-- Divider -->
                                    <path
                                        d="M4 9h16"
                                        stroke-dasharray="16"
                                        stroke-dashoffset="16">

                                        <animate
                                            attributeName="stroke-dashoffset"
                                            begin="0.2s"
                                            dur="0.35s"
                                            values="16;0"
                                            fill="freeze"/>

                                    </path>

                                </g>

                                <!-- Calendar Rings -->
                                <g
                                    stroke="#F59E0B"
                                    stroke-width="2.3"
                                    stroke-linecap="round">

                                    <path
                                        d="M8 3v4"
                                        stroke-dasharray="4"
                                        stroke-dashoffset="4">

                                        <animate
                                            attributeName="stroke-dashoffset"
                                            begin="0.45s"
                                            dur="0.25s"
                                            values="4;0"
                                            fill="freeze"/>

                                    </path>

                                    <path
                                        d="M16 3v4"
                                        stroke-dasharray="4"
                                        stroke-dashoffset="4">

                                        <animate
                                            attributeName="stroke-dashoffset"
                                            begin="0.5s"
                                            dur="0.25s"
                                            values="4;0"
                                            fill="freeze"/>

                                    </path>

                                </g>

                                <!-- Date Dots -->
                                <g opacity="0">

                                    <circle cx="8" cy="13" r="0.85" fill="#60A5FA"/>
                                    <circle cx="12" cy="13" r="0.85" fill="#60A5FA"/>
                                    <circle cx="16" cy="13" r="0.85" fill="#60A5FA"/>

                                    <circle cx="8" cy="17" r="0.85" fill="#60A5FA"/>
                                    <circle cx="12" cy="17" r="0.85" fill="#60A5FA"/>
                                    <circle cx="16" cy="17" r="0.85" fill="#60A5FA"/>

                                    <animate
                                        attributeName="opacity"
                                        begin="0.85s"
                                        dur="0.25s"
                                        values="0;1"
                                        fill="freeze"/>

                                </g>

                            </svg>
                            {{ $task->due_date?->format('M d, Y') ?? 'No Due Date' }}
                        </span>

                    </div>

                    <div class="flex flex-wrap gap-4 mt-8">

                        {{-- Status --}}
                        @if($task->status=='completed')
                            <span class="flex items-center gap-2 px-4 py-2 rounded-full bg-green-50 text-green-600 text-sm font-semibold">
                                ✅ Completed
                            </span>

                        @elseif($task->status=='in_progress')

                            <span class="px-4 py-2 rounded-full bg-blue-50 text-blue-600 text-sm font-semibold">
                                🚀 In Progress
                            </span>

                        @else

                            <span class="px-4 py-2 rounded-full bg-yellow-50 text-yellow-700 text-sm font-semibold">
                                🕒 Pending
                            </span>

                        @endif

                        {{-- Priority --}}
                        @if($task->priority=='high')

                            <span class="px-4 py-2 rounded-full bg-red-50 text-red-600 text-sm font-semibold">
                                🔥 High Priority
                            </span>

                        @elseif($task->priority=='medium')

                            <span class="px-4 py-2 rounded-full bg-orange-50 text-orange-600 text-sm font-semibold">
                                ⚡ Medium Priority
                            </span>

                        @else

                            <span class="px-4 py-2 rounded-full bg-green-50 text-green-600 text-sm font-semibold">
                                🍃 Low Priority
                            </span>

                        @endif

                    </div>

                </div>

                <!-- Description -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">

                    <div class="px-7 py-5 border-b border-gray-100 flex items-center gap-3">

                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">

                            📝

                        </div>

                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">
                                Description
                            </h2>
                            <p class="text-sm text-gray-500">
                                Detailed information about this task
                            </p>
                        </div>
                    </div>
                    <div class="pb-7 pr-7 pl-7">
                        <p class="text-gray-700 leading-8">
                            {{ $task->description ?: 'No description available.' }}
                        </p>
                    </div>

                </div>

                <!-- Related Project -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">

                    <div class="px-7 py-5 border-b border-gray-100 flex items-center gap-3">

                        <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center">

                            📁

                        </div>

                        <div>

                            <h2 class="text-lg font-semibold text-gray-900">
                                Related Project
                            </h2>

                            <p class="text-sm text-gray-500">
                                This task belongs to
                            </p>

                        </div>

                    </div>

                    <div class="p-7">

                        @if($task->project)

                            <div class="space-y-6">

                                <div class="flex items-center justify-between">

                                    <div>

                                        <h3 class="text-xl font-semibold text-gray-900">

                                            {{ $task->project->name }}

                                        </h3>

                                        <p class="text-sm text-gray-500 mt-1">

                                            Project Overview

                                        </p>

                                    </div>

                                    <a
                                        href="{{ route('projects.show', $task->project) }}"
                                        class="px-4 py-2 rounded-xl bg-blue-600 text-white text-sm hover:bg-blue-700 transition">

                                        View Project

                                    </a>

                                </div>

                                <div class="space-y-6">

                                    {{-- Statistics --}}
                                    <div class="grid grid-cols-3 gap-4">

                                        <div class="rounded-xl bg-gray-50 p-5">

                                            <p class="text-sm text-gray-500">
                                                Total Tasks
                                            </p>

                                            <h4 class="text-3xl font-bold mt-2">
                                                {{ $projectStats['total'] }}
                                            </h4>

                                        </div>

                                        <div class="rounded-xl bg-green-50 p-5">

                                            <p class="text-sm text-green-600">
                                                Completed
                                            </p>

                                            <h4 class="text-3xl font-bold mt-2 text-green-700">
                                                {{ $projectStats['completed'] }}
                                            </h4>

                                        </div>

                                        <div class="rounded-xl bg-blue-50 p-5">

                                            <p class="text-sm text-blue-600">
                                                Progress
                                            </p>

                                            <h4 class="text-3xl font-bold mt-2 text-blue-700">
                                                {{ $projectStats['progress'] }}%
                                            </h4>

                                        </div>

                                    </div>

                                    {{-- Progress Bar --}}
                                    <div>

                                        <div class="flex justify-between text-sm mb-2">

                                            <span class="text-gray-500">
                                                Project Progress
                                            </span>

                                            <span class="font-semibold">

                                                {{ $projectStats['progress'] }}%

                                            </span>

                                        </div>

                                        <div class="w-full h-3 rounded-full bg-gray-200 overflow-hidden">

                                            <div
                                                class="h-full rounded-full bg-blue-600 transition-all duration-500"
                                                style="width: {{ $projectStats['progress'] }}%">
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @else

                            <div class="text-center py-10">

                                <div class="text-5xl mb-3">

                                    📂

                                </div>

                                <p class="text-gray-500">

                                    No project assigned

                                </p>

                            </div>

                        @endif

                    </div>

                </div>

                <!-- Notes -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">

                    <div class="px-7 py-5 border-b border-gray-100 flex items-center gap-3">

                        <div class="w-10 h-10 rounded-xl bg-yellow-50 flex items-center justify-center">

                            📌

                        </div>

                        <div>

                            <h2 class="text-lg font-semibold text-gray-900">
                                Notes
                            </h2>

                            <p class="text-sm text-gray-500">
                                Personal notes for this task
                            </p>

                        </div>

                    </div>

                    <div class="p-12 text-center">

                        <div class="text-6xl mb-4">

                            📝

                        </div>

                        <p class="text-gray-500">

                            No notes yet.

                        </p>

                        <p class="text-sm text-gray-400 mt-2">

                            Notes feature will be available in a future update.

                        </p>

                    </div>

                </div>


            </div>

            <!-- RIGHT -->
            <div class="space-y-6 h-full overflow-y-auto pl-3 min-h-0 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">

                <!-- Information -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 p-6">

                    <h2 class="font-semibold text-lg mb-5">
                        Task Information
                    </h2>

                    <div class="divide-y divide-gray-100">

                        {{-- Task ID --}}
                        <div class="py-5">

                            <p class="text-xs uppercase tracking-wide text-gray-400 mb-2">
                                Task ID
                            </p>

                            <p class="font-semibold text-gray-900">
                                TASK-{{ str_pad($task->id, 5, '0', STR_PAD_LEFT) }}
                            </p>

                        </div>

                        {{-- Owner --}}
                        <div class="py-5">

                            <p class="text-xs uppercase tracking-wide text-gray-400 mb-2">
                                Owner
                            </p>

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center font-bold text-blue-700">

                                    {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                                </div>

                                <div>

                                    <p class="font-semibold">

                                        {{ Auth::user()->name }}

                                    </p>

                                    <p class="text-sm text-gray-500">

                                        Task Owner

                                    </p>

                                </div>

                            </div>

                        </div>

                        {{-- Created --}}
                        <div class="py-5">

                            <p class="text-xs uppercase tracking-wide text-gray-400 mb-2">

                                Created

                            </p>

                            <p>

                                🕒 {{ $task->created_at->format('M d, Y H:i') }}

                            </p>

                        </div>

                        {{-- Updated --}}
                        <div class="py-5">

                            <p class="text-xs uppercase tracking-wide text-gray-400 mb-2">

                                Updated

                            </p>

                            <p>

                                🔄 {{ $task->updated_at->format('M d, Y H:i') }}

                            </p>

                        </div>

                    </div>

                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100">

                        <h2 class="font-semibold text-lg text-gray-900">
                            Quick Actions
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Manage this task quickly
                        </p>

                    </div>

                    <div class="divide-y divide-gray-100">

                        <!-- Edit -->
                        <button
                            type="button"
                            class="w-full flex items-center justify-between px-6 py-5 hover:bg-blue-50 transition editTaskButton"
                            data-action="{{ route('tasks.update', $task) }}"
                            data-title="{{ $task->title }}"
                            data-description="{{ $task->description }}"
                            data-status="{{ $task->status }}"
                            data-priority="{{ $task->priority }}"
                            data-project-id="{{ $task->project_id }}"
                            data-due-date="{{ optional($task->due_date)->format('Y-m-d') }}"
                        >

                            <div class="text-left">

                                <p class="flex items-center gap-2 font-semibold text-gray-900">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 24 24">
                                        <path d="M0 0h24v24H0z" fill="none" />
                                        <path fill="currentColor" fill-opacity="0" d="M14 6l4 4l3 -3l-4 -4Z">
                                            <animate fill="freeze" attributeName="fill-opacity" begin="1s" dur="0.4s" to="1" />
                                        </path>
                                        <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <path stroke-dasharray="44" stroke-dashoffset="44" d="M7 17v-4l10 -10l4 4l-10 10h-4">
                                                <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.3s" dur="0.5s" to="0" />
                                            </path>
                                            <path stroke-dasharray="20" d="M3 21h18">
                                                <animate fill="freeze" attributeName="stroke-dashoffset" dur="0.3s" values="20;0" />
                                            </path>
                                            <path stroke-dasharray="8" stroke-dashoffset="8" d="M14 6l4 4">
                                                <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.8s" dur="0.2s" to="0" />
                                            </path>
                                        </g>
                                    </svg>
                                    Edit Task
                                </p>

                                <p class="text-sm text-gray-500">
                                    Update task information
                                </p>

                            </div>

                            <span class="text-gray-400">
                                →
                            </span>

                        </button>

                        <!-- Complete -->
                         @if($task->status === 'completed')

                            <div
                                class="flex items-center justify-between px-6 py-5 bg-green-50">

                                <div>

                                    <p class="flex items-center gap-2 font-semibold text-green-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 24 24">
                                            <path d="M0 0h24v24H0z" fill="none" />
                                            <g fill="none" fill-rule="evenodd">
                                                <path d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z" />
                                                <path fill="currentColor" d="M21.546 5.111a1.5 1.5 0 0 1 0 2.121L10.303 18.475a1.6 1.6 0 0 1-2.263 0L2.454 12.89a1.5 1.5 0 1 1 2.121-2.121l4.596 4.596L19.424 5.111a1.5 1.5 0 0 1 2.122 0" />
                                            </g>
                                        </svg>
                                        Completed
                                    </p>

                                    <p class="text-sm text-green-500">
                                        This task has been completed
                                    </p>

                                </div>

                            </div>

                        @else

                            <form
                                action="{{ route('tasks.complete', $task) }}"
                                method="POST">

                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="w-full flex items-center justify-between px-6 py-5 hover:bg-green-50 transition">

                                    <div class="text-left">

                                        <p class="font-semibold text-green-600">
                                            ✅ Mark Completed
                                        </p>

                                        <p class="text-sm text-gray-500">
                                            Finish this task
                                        </p>

                                    </div>

                                    <span class="text-gray-400">
                                        →
                                    </span>

                                </button>

                            </form>

                        @endif
                        

                        <!-- Delete -->
                        <button
                            type="button"
                            class="w-full flex items-center justify-between px-6 py-5 hover:bg-red-50 transition deleteTaskButton"

                            data-action="{{ route('tasks.destroy', $task) }}"
                            data-title="{{ $task->title }}">

                            <div class="text-left">

                                <p class="flex items-center gap-2 font-semibold text-red-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 24 24">
                                        <path d="M0 0h24v24H0z" fill="none" />
                                        <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <path stroke-dasharray="24" d="M12 20h5c0.5 0 1 -0.5 1 -1v-14M12 20h-5c-0.5 0 -1 -0.5 -1 -1v-14">
                                                <animate fill="freeze" attributeName="stroke-dashoffset" dur="0.5s" values="24;0" />
                                            </path>
                                            <path stroke-dasharray="18" stroke-dashoffset="18" d="M4 5h16">
                                                <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.5s" dur="0.3s" to="0" />
                                            </path>
                                            <path stroke-dasharray="10" stroke-dashoffset="10" d="M10 4h4M10 9v7M14 9v7">
                                                <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.8s" dur="0.2s" to="0" />
                                            </path>
                                        </g>
                                    </svg>

                                    Delete Task
                                </p>

                                <p class="text-sm text-gray-500">
                                    This action cannot be undone
                                </p>

                            </div>

                            <span class="text-gray-400">
                                →
                            </span>

                        </button>

                    </div>

                </div>

            </div>

        </div>
    </div>

</div>

{{-- Modal Edit --}}
<x-tasks.edit-modal :projects="$projects" />

{{-- Modal Delete --}}
<x-tasks.delete-modal />

</x-layouts.dashboard>