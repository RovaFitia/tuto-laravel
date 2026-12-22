<x-layout title="Log In | page">
    <form action="/login" method="POST">
        @csrf
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs mx-auto border p-4">
          <legend class="fieldset-legend">Log In</legend>

          <label class="label" for="email">Email</label>
          <input type="email" id="email" name="email" class="input" placeholder="Email" />

          <x-forms.error name="email" />

          <label class="label" for="password">Password</label>
          <input type="password" id="password" name="password" class="input" placeholder="Password" />

          <x-forms.error name="password" />

          <button class="btn btn-neutral mt-4">Log In</button>
        </fieldset>
    </form>
</x-layout>
