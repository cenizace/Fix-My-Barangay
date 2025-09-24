<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Problem Report</title>
    <link rel="stylesheet" href="{{ asset('resources/css/simple.css') }}">
</head>
<body>
    <h1>Edit Problem Report</h1>

    <div>
        @if($errors->any())
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    </div>

    <form method="POST" action="{{ route('products.update', ['product' => $product]) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label>Problem</label><br>
            <input type="text" name="Problem" placeholder="Problem" value="{{ old('Problem', $product->Problem) }}" />
        </div><br>

        <div>
            <label>Address</label><br>
            <input type="text" name="Address" placeholder="Address" value="{{ old('Address', $product->Address) }}" />
        </div><br>

        <div>
            <label>Level</label><br>

            <label style="margin-right: 10px;">
                <input type="radio" name="Level" value="green" {{ old('Level', $product->Level) == 'green' ? 'checked' : '' }}> Green (Minor)
            </label>

            <label style="margin-right: 10px;">
                <input type="radio" name="Level" value="orange" {{ old('Level', $product->Level) == 'orange' ? 'checked' : '' }}> Orange (Moderate)
            </label>

            <label>
                <input type="radio" name="Level" value="red" {{ old('Level', $product->Level) == 'red' ? 'checked' : '' }}> Red (Emergency)
            </label>
        </div><br>

        <div>
            <label>Description</label><br>
            <textarea name="description" placeholder="Describe the issue..." rows="4" cols="50">{{ old('description', $product->description) }}</textarea>
        </div><br>

        <div>
            <label>Current Image</label><br>
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="Current Image" style="max-width: 200px; max-height: 200px;"><br>
            @else
                <em>No image uploaded.</em><br>
            @endif
        </div><br>

        <div>
            <label>Replace Image</label><br>
            <input type="file" name="image" accept="image/*" />
        </div><br>

        <div>
            <input type="submit" value="Update Report" />
        </div>
    </form>
</body>
</html>
