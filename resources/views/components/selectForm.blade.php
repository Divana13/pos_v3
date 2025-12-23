@props(['model', 'options' => [], 'label'])

<div class="w-full">
    <label for="gender" class="ml-4 w-36 text-slate-800">{{$label}}</label>
    <select wire:model="gender" class="w-full border-2 border-blue-400 rounded-4xl px-5 py-2 focus:outline-0 ">
        <option value=""></option>
        @foreach($options as $opt)
            <option value="{{ $opt['value']}}">{{ $opt['label' ]}} </option>
        @endforeach
    </select>
</div>