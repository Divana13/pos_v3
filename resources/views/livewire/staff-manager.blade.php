<div class="min-h-full bg-slate-100 z-10">
    <h1 class="text-2xl font-bold text-center">Staff Manager</h1>

    @if($showModal)
        <x-modal>
            <div class="bg-white rounded shadow p-6 relative w-3/12">
                <button class="absolute top-3 right-3 cursor-pointer" wire:click="closeModal"><i class="fa-regular fa-circle-xmark w-5 text-center text-indigo-600 hover:text-indigo-700"></i></button>
                <div>
                    <h1 class="font-bold text-2xl text-center mb-9">New Staff</h1>
                    <form wire:submit.prevent='saveStaff' class="space-y-3">
                        <x-inputForm model="full_name" label="Full Name" placeholder="ex: John Dev" />
                        <div class="flex space-x-3 w-full items-center">
                            <div class="w-1/2">
                                <x-selectForm model="gender" label="Gender"
                                    :options="[
                                        ['value' => 'male', 'label' => 'Male'],
                                        ['value' => 'female', 'label' => 'FeMale'],
                                        ]"
                                />
                            </div>
                            <div class="w-1/2">
                                <x-inputForm type="date" model="dob" label="DoB" />
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <x-inputForm model="phone" label="Phone" type="tel" />
                            <x-inputForm model="email" label="Email" type="email" />
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-3/4">
                                <x-inputForm model="national_id" label="National Id" type="number"/>
                            </div>
                            <div class="w-1/4">
                                <x-inputForm model="id_image" label="Image" type="file" />
                            </div>
                        </div>
                        <x-inputForm model="address" label="Address" />
                        <div class="flex items-center space-x-3">
                            <x-inputForm model="emergency_contact" label="Emergency Contact" />
                            <x-inputForm model="emergency_tel" label="Emergency Phone" type="tel" />
                        </div>
                        <div class="grid grid-cols-[30%_40%_25%] gap-3 w-full">
                            <x-inputForm model="salary" label="Salary" type="number" step=0.01/>
                            <x-inputForm model="start_date" label="Start Date" type="date" />
                            <div class="relative flex mt-6">
                                <input type="radio" wire:model="is_sale" class="absolute top-4 left-3">
                                <label for="is_sale" class="w-36 text-center border-2 border-blue-400 px-3 py-2 rounded-4xl">Is Sale</label>
                            </div>
                        </div>
                        <button type="submit" class="w-full px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xl rounded-4xl shadow my-3">Save</button>
                    </form>
                </div>
        </x-modal>
    @endif
</div>
