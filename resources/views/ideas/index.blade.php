<x-layout title="Home | Page">
    @if ($ideas->count())
        <div class="mt-10 text-white">
            <h2>Your ideas : </h2>
            <ul class="list-disc mt-3 ms-6">
                @foreach ($ideas as $idea)
                    <li>
                        <a href="/ideas/{{ $idea->id }}" class="hover:underline hover:text-indigo-400">
                            {{ $idea->description }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @else
        <div>
            <p class="text-white text-sm">No ideas yet . <a href="/ideas/create" class="hover:underline text-indigo-400">Create a new one.</a> </p>
        </div>
    @endif

</x-layout>
