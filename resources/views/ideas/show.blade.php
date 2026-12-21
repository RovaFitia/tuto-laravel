<x-layout title="Home | Page">
        <div class="card bg-neutral p-6">
            <div>
                {{ $idea->description }}
            </div>
            <div class="mt-6 flex items-center gap-3">
                <a href="/ideas/{{ $idea->id }}/edit" class="btn btn-success"><p class="mb-0.5">Edit</p></a>
            </div>
        </div>
</x-layout>
