<x-layout title="Register | Page">
    <form action="/register" method="POST">
        @csrf
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs mx-auto border p-4">
          <legend class="fieldset-legend">Register</legend>

          <label class="label" for="name">Name</label>
          <input type="text" id="name" name="name" class="input" placeholder="Your name" />

          <label class="label" for="email">Email</label>
          <input type="email" id="email" name="email" class="input" placeholder="Email" />

          <label class="label" for="password">Password</label>
          <input type="password" id="password" name="password" class="input" placeholder="Password" />

          <button class="btn btn-neutral mt-4">Register</button>
        </fieldset>
    </form>
</x-layout>
