<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Create Problem Report</title>
    <link rel="stylesheet" href="{{ asset('resources/css/simple.css') }}">
</head>
<body>
    <h1>Create Problem Report</h1>
    <a href="{{ route('products.index') }}">Back to Reports</a>
    <div>
        @if($errors->any())
        <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
        </ul>
        @endif
    </div>
    <form method="post" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf
        <div>
            <label>Problem</label>
            <input type="text" name="Problem" placeholder="Problem" value="{{ old('Problem') }}" />
        </div>
        <div>
            <label>Address</label>
            <input type="text" name="Address" placeholder="Address" value="{{ old('Address') }}" />
        </div>
        <div>
            <label>Level</label>
            <select name="Level">
                <option value="green" {{ old('Level') == 'green' ? 'selected' : '' }}>Green</option>
                <option value="orange" {{ old('Level') == 'orange' ? 'selected' : '' }}>Orange</option>
                <option value="red" {{ old('Level') == 'red' ? 'selected' : '' }}>Red</option>
            </select>
        </div>
        <div>
            <label>Description</label>
            <input type="text" name="description" placeholder="Description" value="{{ old('description') }}" />
        </div>
        <div>
            <label>Image</label>
            <input type="file" name="image" />
        </div>
        <div>
            <input type="submit" value="Create" />
        </div>
    </form>
</body>
</html>