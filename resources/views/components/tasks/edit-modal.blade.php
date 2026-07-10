<!-- edit task modal -->
<div 
    id="editTaskModal" 
    class="fixed inset-0 z-[999] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm px-4"
>
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-2xl overflow-visible">
        
        <!-- modal header -->
        <div class="flex items-start justify-between gap-4 px-7 py-6 border-b border-gray-100 rounded-t-2xl">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-50 text-green-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M5 19h1.4l8.625-8.625l-1.4-1.4L5 17.6zm-2 2v-4.25L15.025 4.725q.3-.3.675-.462T16.5 4.1q.425 0 .813.163t.687.462l1.275 1.275q.3.3.462.688t.163.812q0 .4-.15.775t-.45.675L7.25 21z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-[24px] font-bold text-gray-900">
                        Edit Task
                    </h2>
                    <p class="text-[14px] text-gray-500 mt-1">
                        Update task details, status, priority, and due date.
                    </p>
                </div>
            </div>

            <button 
                type="button" 
                id="closeEditTaskModal"
                class="w-10 h-10 rounded-xl text-gray-400 bg-gray-50 border border-gray-200 hover:text-red-500 hover:bg-red-50 hover:border-red-200 hover:scale-105 active:scale-95 flex items-center justify-center transition duration-200"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                    <path fill="currentColor" d="m12 10.6l4.95-4.95l1.4 1.4L13.4 12l4.95 4.95l-1.4 1.4L12 13.4l-4.95 4.95l-1.4-1.4L10.6 12L5.65 7.05l1.4-1.4z"/>
                </svg>
            </button>
        </div>

        <!-- modal body -->
        <form id="editTaskForm" method="POST">
            @csrf
            @method('PUT')

            <div class="px-7 py-6 space-y-5">
                
                <!-- task title -->
                <div>
                    <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                        Task Title
                    </label>
                    <input 
                        type="text" 
                        name="title"
                        id="editTaskTitle"
                        class="w-full h-12 border border-gray-200 rounded-xl px-4 text-[14px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <!-- description -->
                <div>
                    <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea 
                        name="description"
                        id="editTaskDescription"
                        rows="4"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-[14px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                    ></textarea>
                </div>

                <!-- project and status -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                            Project
                        </label>
                        <div class="tf-dropdown" data-dropdown id="editTaskProjectDropdown">
                            <input type="hidden" name="project_id" id="editTaskProject" value="" data-dropdown-input>

                            <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                                <span data-dropdown-label>No project</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                                </svg>
                            </button>

                            <div class="tf-dropdown-menu" data-dropdown-menu>
                                <button 
                                    type="button" 
                                    class="tf-dropdown-option selected" 
                                    data-dropdown-option 
                                    data-value="" 
                                    data-label="No project"
                                >
                                    <span class="tf-option-indicator">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                            <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                        </svg>
                                    </span>
                                    <span class="tf-option-label">No project</span>
                                </button>

                                @foreach ($projects as $project)
                                    <button 
                                        type="button" 
                                        class="tf-dropdown-option" 
                                        data-dropdown-option 
                                        data-value="{{ $project->id }}" 
                                        data-label="{{ $project->name }}"
                                    >
                                        <span class="tf-option-indicator">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/>
                                            </svg>
                                        </span>
                                        <span class="tf-option-label">{{ $project->name }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                            Status
                        </label>

                        <div class="tf-dropdown" data-dropdown>
                            <input type="hidden" name="status" id="editTaskStatus" value="pending" data-dropdown-input>

                            <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                                <span data-dropdown-label>Pending</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                                </svg>
                            </button>

                            <div class="tf-dropdown-menu" data-dropdown-menu>
                                <button type="button" class="tf-dropdown-option selected" data-dropdown-option data-value="pending" data-label="Pending">
                                    <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                    <span class="tf-option-label">Pending</span>
                                    <span class="tf-option-badge tf-badge-pending"><span class="tf-badge-dot tf-dot-pending"></span>Pending</span>
                                </button>

                                <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="in_progress" data-label="In Progress">
                                    <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                    <span class="tf-option-label">In Progress</span>
                                    <span class="tf-option-badge tf-badge-in-progress"><span class="tf-badge-dot tf-dot-in-progress"></span>In Progress</span>
                                </button>

                                <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="completed" data-label="Completed">
                                    <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                    <span class="tf-option-label">Completed</span>
                                    <span class="tf-option-badge tf-badge-completed"><span class="tf-badge-dot tf-dot-completed"></span>Completed</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- priority -->
                <div>
                    <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                        Priority
                    </label>

                    <div class="tf-dropdown" data-dropdown>
                        <input type="hidden" name="priority" id="editTaskPriority" value="medium" data-dropdown-input>

                        <button type="button" class="tf-dropdown-trigger" data-dropdown-trigger>
                            <span data-dropdown-label>Medium</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="tf-dropdown-arrow" viewBox="0 0 24 24">
                                <path fill="currentColor" d="m7 10l5 5l5-5z"/>
                            </svg>
                        </button>

                        <div class="tf-dropdown-menu" data-dropdown-menu>
                            <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="low" data-label="Low">
                                <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                <span class="tf-option-label">Low</span>
                                <span class="tf-option-badge tf-badge-low"><span class="tf-badge-dot tf-dot-low"></span>Low</span>
                            </button>

                            <button type="button" class="tf-dropdown-option selected" data-dropdown-option data-value="medium" data-label="Medium">
                                <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                <span class="tf-option-label">Medium</span>
                                <span class="tf-option-badge tf-badge-medium"><span class="tf-badge-dot tf-dot-medium"></span>Medium</span>
                            </button>

                            <button type="button" class="tf-dropdown-option" data-dropdown-option data-value="high" data-label="High">
                                <span class="tf-option-indicator"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"><path fill="currentColor" d="m9 16.2l-3.5-3.5l-1.4 1.4L9 19L20.3 7.7l-1.4-1.4z"/></svg></span>
                                <span class="tf-option-label">High</span>
                                <span class="tf-option-badge tf-badge-high"><span class="tf-badge-dot tf-dot-high"></span>High</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- due date -->
                <div>
                    <label class="block text-[14px] font-semibold text-gray-700 mb-2">
                        Due Date
                    </label>
                    <input 
                        type="date" 
                        name="due_date"
                        id="editTaskDueDate"
                        class="w-full h-12 border border-gray-200 rounded-xl px-4 text-[14px] text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

            </div>

            <!-- modal footer -->
            <div class="flex items-center justify-end gap-4 px-7 py-5 bg-gray-50 border-t border-gray-100 rounded-b-2xl">
                <button 
                    type="button"
                    id="cancelEditTaskModal"
                    class="tf-btn-cancel"
                >
                    Cancel
                </button>

                <button 
                    type="submit"
                    class="px-7 py-3 rounded-xl bg-green-500 text-white font-semibold hover:bg-green-600 transition"
                >
                    Update Task
                </button>
            </div>
        </form>
    </div>
</div>