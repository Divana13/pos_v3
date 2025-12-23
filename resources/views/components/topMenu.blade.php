{{-- @props(['new' => '']) --}}

<div class="flex justify-between bg-slate-700 text-base px-3 text-slate-50">
    <div>
        <ul class="flex space-x-2" x-data="{}">
            <li>POS V3</li>
            <li>
                <button class="flex items-center space-x-1 cursor-pointer hover:text-blue-500" x-on:click="$dispatch('new-button-clicked')"><i class="fa-solid fa-plus w-4 text-center"></i>New</button>
            </li>
        </ul>
    </div>
    <div>
        <ul class="flex">
            <li>name</li>
        </ul>
    </div>
</div>