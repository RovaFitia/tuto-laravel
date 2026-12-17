@props([
    'title' => 'Project'
])

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{ $title }}</title>
	<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Geist:wght@100..900&display=swap');
    *{ font-family: "Geist", sans-serif; }
</style>
<body class="bg-gray-800 p-6 max-w-xl mx-auto">

    <main>
        {{ $slot }}
    </main>

</body>
</html>
