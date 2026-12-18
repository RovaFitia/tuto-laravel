<x-layout title="Home | Page">
        <div class="mt-10 text-white">
            <h2>Your idea : </h2>
            <div class="mt-6">
                {{ $idea->description }}
            </div>
        </div>

        <div class="mt-6 flex items-center gap-3">
            <a href="/ideas/{{ $idea->id }}/edit" class="block px-6 py-3 active:scale-95 transition text-sm text-white rounded-lg bg-emerald-600 font-medium"><p class="mb-0.5">Edit</p></a>
        </div>

</x-layout>
