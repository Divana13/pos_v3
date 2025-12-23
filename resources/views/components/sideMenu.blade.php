<div class="bg-slate-700 text-slate-50 w-42 px-3 min-h-full pt-6">
    <ul class="space-y-3">
        <x-sideLi>
            <a href="{{route('dashboard')}}" class="font-mediumbold flex items-center space-x-2"><i class="fa-solid fa-gauge w-5 text-center"></i><span>Dashboard</span></a>
        </x-sideLi>
        <li x-data="{ open: {{Route::is('staff*') ? 'true' : 'false'}} }">
            <div class="flex items-center hover:text-blue-500 cursor-pointer" @click="open = ! open">
                <i class="fa-solid fa-gear w-5 text-center mr-2"></i><span>Management</span>
            </div>
            <ul class="px-3 mt-2 space-y-2 {{ Route::is('staff') ? 'bg-white text-slate-800 font-semibold px-2 rounded':''}}" x-show="open">
                <li>
                    <a href="{{route('staff')}}" class="flex items-center space-x-2 " @click.stop><i class="fa-solid fa-people-group w-5 text-center"></i><span>Staffs</span></a>
                </li>
            </ul>
        </li>
    </ul>
</div>