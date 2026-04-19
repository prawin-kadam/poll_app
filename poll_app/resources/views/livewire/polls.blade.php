<div>
    @forelse($polls as $poll)
        <div class="mb-4">
            <h3>{{ $poll->title }}</h3>

            @forelse($poll->options as $option)
                <div class="mb-2">
                    <button class="btn" wire:click = "votes({{ $option->id }})">vote</button>

                    {{ $option->name }} ({{ $option->vote->count() }})
                </div>
            @empty
                <p>No options</p>
            @endforelse

        </div>
    @empty
        <h1 class="text-gray-500">no polls</h1>
    @endforelse
</div>
