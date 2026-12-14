
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inside the Machine</title>
</head>
<body>
    <h1>Inside the Machine</h1>

    <p>A computer hardware encyclopedia.</p>

    <ul>
        @forelse ($featuredComponents as $component)
            <li>
                <a href="{{ route('components.show', $component->id) }}">
                    {{ $component->title }}
                </a>
            </li>
        @empty
            <li>No components available.</li>
        @endforelse
    </ul>
</body>
</html>
