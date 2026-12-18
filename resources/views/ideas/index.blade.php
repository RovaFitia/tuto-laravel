<x-layout title="Home | Page">
    <form method="POST" action="/ideas">
        @csrf
        <div class="flex flex-col gap-2.5">
            <label for="description" class="text-gray-50 text-md">Message</label>
            <textarea id="description" name="description" rows="8" placeholder="Enter your idea" class="resize-none w-full p-3 bg-white/5 outline-none rounded-lg overflow-hidden border border-white/10 text-white"></textarea>
            <p class="mt-2 text-sm text-white/60">Have an idea you want to save for later?</p>
        </div>
        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="px-6 py-3 active:scale-95 transition text-sm text-white rounded-lg bg-indigo-500"><p class="mb-0.5">Save</p></button>
        </div>
    </form>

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
    @endif

</x-layout>
