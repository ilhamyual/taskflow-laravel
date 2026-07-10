@props(['task'])
<div class="relative task-action-wrapper">
    <button
        type="button"
        title="More actions"
        class="taskActionButton w-8 h-8 rounded-lg flex items-center justify-center hover:bg-gray-100 hover:text-gray-700 transition"
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
            <path fill="currentColor" d="M12 8q.825 0 1.413-.587T14 6t-.587-1.412T12 4t-1.412.588T10 6t.588 1.413T12 8m0 6q.825 0 1.413-.587T14 12t-.587-1.412T12 10t-1.412.588T10 12t.588 1.413T12 14m0 6q.825 0 1.413-.587T14 18t-.587-1.412T12 16t-1.412.588T10 18t.588 1.413T12 20"/>
        </svg>
    </button>

    <div class="taskActionMenu">
        <!-- edit task -->
        <button
            type="button"
            class="editTaskButton w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-[14px] font-medium text-gray-600 hover:bg-green-50 hover:text-green-600 transition"
            data-action="{{ route('tasks.update', $task) }}"
            data-title="{{ $task->title }}"
            data-description="{{ $task->description }}"
            data-status="{{ $task->status }}"
            data-priority="{{ $task->priority }}"
            data-due-date="{{ $task->due_date }}"
            data-project-id="{{ $task->project_id }}"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" viewBox="0 0 24 24">
                <path fill="currentColor" d="M5 19h1.4l8.625-8.625l-1.4-1.4L5 17.6zm-2 2v-4.25L15.025 4.725q.3-.3.675-.462T16.5 4.1q.425 0 .813.163t.687.462l1.275 1.275q.3.3.462.688t.163.812q0 .4-.15.775t-.45.675L7.25 21z"/>
            </svg>
            Edit Task
        </button>

        <!-- delete task -->
        <button
            type="button"
            class="deleteTaskButton w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-[14px] font-medium text-gray-600 hover:bg-red-50 hover:text-red-600 transition"
            data-action="{{ route('tasks.destroy', $task) }}"
            data-title="{{ $task->title }}"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" viewBox="0 0 24 24">
                <path fill="currentColor" d="M7 21q-.825 0-1.412-.587T5 19V6H4V4h5V3h6v1h5v2h-1v13q0 .825-.587 1.413T17 21zm2-4h2V8H9zm4 0h2V8h-2z"/>
            </svg>
            Delete Task
        </button>
    </div>
</div>