<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin - Barangay Report</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="admin-panel-container">
        <div class="header">
            <h1>Admin Panel</h1>
            <p style="color:#64748b;">View and manage all reports</p>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Problem</th>
                    <th>Address</th>
                    <th>Level</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Change Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->Problem }}</td>
                    <td>{{ $product->Address }}</td>
                    <td>
                        @if($product->Level == 'green') Minor
                        @elseif($product->Level == 'orange') Severe
                        @elseif($product->Level == 'red') Emergency
                        @else {{ ucfirst($product->Level) }}
                        @endif
                    </td>
                    <td>{{ $product->description }}</td>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="Report Image" style="max-width:180px;max-height:120px;border-radius:16px;box-shadow:0 2px 8px rgba(60,60,60,0.10);margin:0 0 8px 0;" />
                        @else
                            <span style="color:#888;font-style:italic;">No image</span>
                        @endif
                    </td>
                    <td>
                        <span class="status status-{{ $product->status }}">{{ ucfirst($product->status) }}</span>
                    </td>
                    <td>
                        <div style="position:absolute;top:18px;right:18px;">
                            <div class="dots-menu" style="position:relative;display:inline-block;">
                                <button class="dots-btn" onclick="toggleMenu(this)" style="background:none;border:none;padding:0;cursor:pointer;font-size:1.8rem;color:#888;">&#8942;</button>
                                <div class="dots-dropdown" style="display:none;position:absolute;top:28px;right:0;background:#fff;border-radius:10px;box-shadow:0 2px 8px rgba(60,60,60,0.10);min-width:120px;z-index:10;">
                                    <button class="edit-btn" style="width:100%;background:none;color:#22c55e;border:none;border-radius:10px;padding:10px 0;font-weight:600;cursor:pointer;display:block;text-align:left;" onclick="openEditForm({{ $product->id }}, '{{ addslashes($product->Problem) }}', '{{ addslashes($product->Address) }}', '{{ $product->Level }}', '{{ addslashes($product->description) }}')">Edit</button>
                                </div>
                            </div>
                        </div>
                        <div style="display:flex;flex-direction:row;gap:18px;align-items:stretch;margin-bottom:32px;max-width:100%;">
                            <div style="flex:1;min-width:220px;">
                                <!-- Change Status Box -->
                                <div style="background:linear-gradient(135deg,#f8f9fb 60%,#e5e7eb 100%);padding:22px 18px;border-radius:20px;box-shadow:0 2px 12px rgba(60,60,60,0.10);display:flex;flex-direction:column;align-items:flex-start;width:320px;min-width:220px;margin-bottom:32px;">
                                    <form method="POST" action="{{ route('products.updateStatus', ['product' => $product->id]) }}" style="width:100%;margin-bottom:10px;">
                                        @csrf
                                        <label for="status" style="font-weight:700;font-size:1.1rem;margin-bottom:10px;color:#222;">Change Status</label>
                                        <select name="status" style="margin-bottom:16px;padding:10px 16px;border-radius:12px;font-size:1rem;border:1px solid #e5e7eb;background:#fff;width:100%;font-weight:500;">
                                            <option value="pending" {{ $product->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="responding" {{ $product->status == 'responding' ? 'selected' : '' }}>Responding</option>
                                            <option value="fixed" {{ $product->status == 'fixed' ? 'selected' : '' }}>Fixed</option>
                                        </select>
                                        <button type="submit" style="background:linear-gradient(90deg,#222 60%,#444 100%);color:#fff;border:none;border-radius:12px;padding:12px 0;font-weight:700;cursor:pointer;font-size:1rem;width:100%;box-shadow:0 2px 8px rgba(60,60,60,0.10);transition:background 0.2s;">Update</button>
                                    </form>
                                    <form method="POST" action="{{ route('products.destroy', ['product' => $product->id]) }}" onsubmit="return confirm('Are you sure you want to delete this report?');" style="width:100%;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:linear-gradient(90deg,#ef4444 60%,#ff3b30 100%);color:#fff;border:none;border-radius:12px;padding:12px 0;font-weight:700;cursor:pointer;font-size:1rem;width:100%;box-shadow:0 2px 8px rgba(60,60,60,0.10);transition:background 0.2s;margin-top:8px;">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <script>
        function toggleMenu(btn) {
            document.querySelectorAll('.dots-dropdown').forEach(menu => menu.style.display = 'none');
            var dropdown = btn.nextElementSibling;
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        }
        document.addEventListener('click', function(e) {
            if (!e.target.classList.contains('dots-btn')) {
                document.querySelectorAll('.dots-dropdown').forEach(menu => menu.style.display = 'none');
            }
        });
    </script>
</body>
</html>
