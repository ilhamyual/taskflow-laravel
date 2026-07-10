<!-- delete task modal -->
<div 
    id="deleteTaskModal" 
    class="fixed inset-0 z-[1000] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm px-4"
>
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">
        
        <!-- modal header -->
        <div class="px-7 pt-7 pb-5 text-center">
            <div class="mx-auto w-16 h-16 rounded-full bg-red-50 text-red-500 flex items-center justify-center mb-5">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M7 21q-.825 0-1.412-.587T5 19V6H4V4h5V3h6v1h5v2h-1v13q0 .825-.587 1.413T17 21zm2-4h2V8H9zm4 0h2V8h-2z"/>
                </svg>
            </div>

            <h2 class="text-[24px] font-bold text-gray-900">
                Delete Task?
            </h2>

            <p class="text-[14px] text-gray-500 mt-3 leading-relaxed">
                Are you sure you want to delete this task? This action cannot be undone.
            </p>

            <div class="mt-4 bg-gray-50 border border-gray-100 rounded-xl px-4 py-3">
                <p id="deleteTaskTitle" class="text-[14px] font-semibold text-gray-700 truncate">
                    Task title
                </p>
            </div>
        </div>

        <!-- modal footer -->
        <div class="flex items-center gap-3 px-7 py-5 bg-gray-50 border-t border-gray-100 rounded-b-2xl">
            <button 
                type="button"
                id="cancelDeleteTaskModal"
                class="tf-btn-cancel-danger"
                >
                Cancel
            </button>

            <form id="deleteTaskForm" method="POST" class="w-full">
                @csrf
                @method('DELETE')

                <button 
                    type="submit"
                    class="w-full px-5 py-3 rounded-xl bg-red-500 text-white font-semibold hover:bg-red-600 transition"
                >
                    Delete Task
                </button>
            </form>
        </div>
    </div>
</div>