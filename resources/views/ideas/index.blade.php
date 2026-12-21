<x-layout title="Home | Page">
    @if ($ideas->count())
        <div class="mt-10 text-white">
            <h2>Your ideas : </h2>
            <div class="mt-6 grid grid-cols-2 gap-x-6 gap-y-3">
                @foreach ($ideas as $idea)
                    <x-idea-card href="/ideas/{{ $idea->id }}">
                        {{ $idea->description }}
                    </x-idea-card>
                @endforeach
            </div>
        </div>
    @else
        <div>
            <p class="text-white text-sm">No ideas yet . <a href="/ideas/create" class="hover:underline text-indigo-400">Create a new one.</a> </p>
        </div>
    @endif

</x-layout>
