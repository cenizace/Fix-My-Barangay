<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Problem Reports</title>
    <link rel="stylesheet" href="{{ asset('resources/css/simple.css') }}">
</head>
<body>
    <h1>Problem Reports</h1>

    <a href="{{ route('products.create') }}">Create New Report</a>

    <div>
        @if(session()->has('success'))
            <div style="color: green;">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Problem</th>
                <th>Address</th>
                <th>Level</th>
                <th>Description</th>
                <th>Image</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->Problem }}</td>
                <td>{{ $product->Address }}</td>
                <td>
                    @php
                        $levelClass = match($product->Level) {
                            'green' => 'level-green',
                            'orange' => 'level-orange',
                            'red' => 'level-red',
                            default => '',
                        };
                        $levelText = ucfirst($product->Level);
                    @endphp
                    <span class="{{ $levelClass }}">{{ $levelText }}</span>
                </td>
                <td>{{ $product->description }}</td>
                <td>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="Image" class="thumb" />
                    @else
                        <em>No image</em>
                    @endif
                </td>
                <td>
                    <a href="{{ route('products.edit', ['product' => $product]) }}">Edit</a>
                </td>
                <td>
                    <form method="POST" action="{{ route('products.destroy', ['product' => $product]) }}" onsubmit="return confirm('Are you sure you want to delete this report?');">
                        @csrf
                        @method('DELETE')
                        <input type="submit" value="Delete" />
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8">No problem reports found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
