<x-layout title="Home | Page">
    <form method="POST" action="/ideas">
        @csrf
        <div class="flex flex-col gap-2.5">
            <label for="description" class="text-gray-50 text-md">Create new Idea</label>
            <textarea
                id="description"
                name="description"
                rows="8"
                placeholder="Enter your idea"
                class="resize-none w-full bg-white/5 textarea @error('description') textarea-error @enderror"
            ></textarea>

            <x-forms.error name="description" />

            <p class="mt-2 text-sm text-white/60">Have an idea you want to save for later?</p>
        </div>
        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="px-6 py-3 active:scale-95 transition text-sm text-white rounded-lg bg-indigo-500"><p class="mb-0.5">Save</p></button>
        </div>
    </form>
</x-layout>
