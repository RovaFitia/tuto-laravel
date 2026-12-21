<a {{ $attributes->merge(['class'  => 'card bg-neutral-content text-primary-content w-96']) }}>
  <div class="card-body">
    <h2 class="card-title">{{ $slot }}</h2>
  </div>
</a>
