<x-layout title="About us | page">
    <h1>
        About us
    </h1>

    <ul>
        @foreach ($tasks as $task)
            <li>{{ $task }}</li>
        @endforeach
    </ul>

    @unless (count($tasks))
        <p>There are no active tasks.</p>
    @endunless

    <div>
        <a href="/">Return back home</a>
    </div>
</x-layout>
