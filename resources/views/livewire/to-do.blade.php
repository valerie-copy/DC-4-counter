<div class="max-w-lg mx-auto mt-10 p-6 bg-red-400 text-white space-y-4 rounded shadow-md">
    <div class="flex space-x-4">
        <input

            type="text"
            wire:model="todo"
            placeholder="Add new todo..."
            class="flex-1 px-4 py-2 rounded bg-put-700 border border-pink-600 focus:outline-none focus:ring-2 focus:ring-red-300"
        >
        <button wire:click="addTodo" class="text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-lg rounded-lg text-sm px-5 py-2.5 mr-2 mb-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
            Add Todo
        </button>
    </div>
<ul>
    @forelse($todos as $index => $item)
        <div class="flex justify-between items-center bg-gray-800 px-4 py-2 rounded border border-gray-700">
            <span>{{ $item }}</span>
            <button wire:click="deleteTodo({{ $index }})" class="text-red-400 hover:text-red-600">
                Delete Task
            </button>

        </div>
    @empty
        <p class="text-white-700 text-center">No tasks yet. Add one!</p>
    @endforelse
</ul>
</div>
