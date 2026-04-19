<div>
    <form wire:submit.prevent="createPoll">
        <label >poll</label>
        <input type="text" wire:model.live="title" />
        @error('title')
            <div class="text-red-500">{{ $message }}</div>
        @enderror
        <div class="mb-4">
            <button class="btn" wire:click.prevent="addOptions">add options</button>
        </div>

        <div class="mb-4">
            @foreach ($options as $index =>$option )
               <div class="mb-4" >
                 <label >options{{ $index+1  }}</label>
                 <div class="flex gap-2">
                    <input type="text" wire:model="options.{{ $index }}">

                    <button class="btn" wire:click.prevent="removeOptions({{ $index }})">remove</button>
               </div>

               </div>
               @error("options.{$index}")
            <div class="text-red-500">{{ $message }}</div>
        @enderror

            @endforeach
        </div>
        <div class="mb-4">
            <button class="btn" >create Poll</button>
        </div>
    </form>
</div>
