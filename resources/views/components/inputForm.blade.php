@props(['label', 'model', 'placeholder' => '', 'type' => 'text', 'step' => 0])

<div class="w-full">
    @if($type=="file")
        <label class="block ml-4 w-36 text-slate-800 @error($model) text-red-500 @enderror">{{$label}} @error($model)<span class="text-red-500 text-sm">{{$message}}@enderror</label>
        <div class="flex items-center justify-center">
            <label for="fileInput" class="w-full px-5 py-2 border-2 border-blue-400 rounded-4xl focus:outline-0 focus:border-b-2 focus:border-blue-500 cursor-pointer">
                <i class="fa-solid fa-cloud-arrow-up w-5 text-center mr-2"></i>file
            </label>
            <input type="{{$type}}" wire:model="{{$model}}" id="fileInput"
            placeholder="{{$placeholder}}"
            {{$attributes->merge(['class' => 'hidden'])}}
            >
        </div>
    @elseif($type=="number")
        <label for="{{$model}}" class="block ml-4 w-36 text-slate-800 @error($model) text-red-500 @enderror">{{$label}} @error($model)<span class="text-red-500 text-sm">{{$message}}@enderror</label>
        <input type="{{$type}}" wire:model="{{$model}}" 
            placeholder="{{$placeholder}}"
            step="{{$step}}"
            {{$attributes->merge(['class' => 'w-full px-5 py-2 border-2 border-blue-400 rounded-4xl focus:outline-0 focus:border-b-2 focus:border-blue-500'])}}
        >
    @else
        <label for="{{$model}}" class="block ml-4 w-36 text-slate-800 @error($model) text-red-500 @enderror">{{$label}} @error($model)<span class="text-red-500 text-sm">{{$message}}@enderror</label>
        <input type="{{$type}}" wire:model="{{$model}}" 
            placeholder="{{$placeholder}}"
            {{$attributes->merge(['class' => 'w-full px-5 py-2 border-2 border-blue-400 rounded-4xl focus:outline-0 focus:border-b-2 focus:border-blue-500'])}}
        >
    @endif
</div>