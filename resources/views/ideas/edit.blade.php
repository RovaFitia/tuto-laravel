<x-layout title="Home | Page">
    <form method="POST" action="/ideas/{{ $idea->id }}">
        @csrf
        @method('PATCH')
        <div class="flex flex-col gap-2.5">
            <label for="description" class="text-gray-50 text-md">Edit your idea</label>
            <textarea id="description" name="description" rows="8" placeholder="Enter your idea" class="resize-none w-full p-3 bg-white/5 outline-none rounded-lg overflow-hidden border border-white/10 text-white">{{ $idea->description }}</textarea>
            <x-forms.error name="description" />
        </div>
        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="px-6 py-3 active:scale-95 transition text-sm text-white rounded-lg bg-indigo-500"><p class="mb-0.5">Update</p></button>
            <button type="submit" form="delete-idea-form" class="block px-6 py-3 active:scale-95 transition text-sm text-white rounded-lg bg-rose-500 font-medium"><p class="mb-0.5">Delete</p></button>
        </div>
    </form>

    <form id="delete-idea-form" method="POST" action="/ideas/{{ $idea->id }}">
        @csrf
        @method('DELETE')

    </form>

</x-layout>
