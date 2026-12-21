@props([
    'title' => 'Project'
])

<!DOCTYPE html>
<html lang="en" data-theme="dracula">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{ $title }}</title>
	<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Geist:wght@100..900&display=swap');
    *{ font-family: "Geist", sans-serif; }
</style>
<body>
    <x-nav />
    <main class="max-w-3xl mx-auto mt-10">
        {{ $slot }}
    </main>

</body>
</html>
