@props([
    'title' => 'Project'
])

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{ $title }}</title>
</head>
<style>
    .card {
        background: #e3e3e3;
        padding: 1rem;
        text-align: center;
    }

    .max-w-400 {
        max-width: 400px;
        margin: auto;
    }
</style>
<body>
    <nav>
        <a href="/">Home</a>
        <a href="/about">About us</a>
        <a href="/contact">Contact us</a>
    </nav>

    <main>
        {{ $slot }}
    </main>
</body>
</html>
