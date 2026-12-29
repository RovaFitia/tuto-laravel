@props([
    'title' => 'Project'
])

<!DOCTYPE html>
<html lang="en" data-theme="dracula">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{ $title }}</title>
	@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Geist:wght@100..900&display=swap');
    *{ font-family: "Geist", sans-serif; }
</style>
<body class="text-primary">
    <x-nav />
    <main class="max-w-3xl mx-auto mt-10">
        {{ $slot }}
    </main>

</body>
</html>
