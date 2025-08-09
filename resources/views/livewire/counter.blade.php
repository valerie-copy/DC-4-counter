<div class="flex items-center justify-center space-x-20">
    <button type="button" class="focus:outline
    text-white-500 bg-red-700
    hover:bg-pink-600
    focus:ring-4
    focus:ring-red-300
    font-large
    rounded-lg
    text-sm px-5 py-2.5 mb-2
    dark:bg-red-600
    dark:hover:bg-red-700
    dark:focus:ring-red-900"
    wire:click="decrement">-</button>


    <p class="text-white-500 text-4xl font-bold">{{ $count }}</p>
    <button type="button"
    class="focus:outline-none
    text-white
    bg--700
    cursor-pointer
    hover:bg-lime-800 focus:ring-4
    focus:ring-green-300
    font-medium rounded-lg
    text-sm px-5 py-2.5 mb-2
    dark:bg-green-600
    dark:hover:bg-lime-700
    dark:focus:ring-green-900"
    wire:click="increment">+</button>
</div>
