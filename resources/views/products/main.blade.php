<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Barangay Report</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/main.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Fix My Barangay</h1>
            <p style="color:#888;">Share issues, get help, stay connected.</p>
        </div>
        <div class="reports">
            @foreach($products as $product)
            <div class="report-card" style="position:relative;">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Report Image" class="report-image" />
                @endif
                <span class="level level-{{ $product->Level }}">
                    @if($product->Level == 'green') Minor
                    @elseif($product->Level == 'orange') Severe
                    @elseif($product->Level == 'red') Emergency
                    @else {{ ucfirst($product->Level) }}
                    @endif
                </span>
                <div style="display:flex;align-items:center;">
                    <div class="report-title" style="flex:1;">{{ $product->Problem }}</div>
                    <div class="dots-menu" style="position:relative;display:inline-block;">
                        <button class="dots-btn" onclick="toggleMenu(this)" style="background:none;border:none;padding:0;cursor:pointer;font-size:1.8rem;color:#888;">&#8942;</button>
                        <div class="dots-dropdown" style="display:none;position:absolute;top:28px;right:0;background:#fff;border-radius:10px;box-shadow:0 2px 8px rgba(60,60,60,0.10);min-width:120px;z-index:10;">
                            <button class="edit-btn" style="width:100%;background:none;color:#22c55e;border:none;border-radius:10px;padding:10px 0;font-weight:600;cursor:pointer;display:block;text-align:left;" onclick="openEditForm({{ $product->id }}, '{{ addslashes($product->Problem) }}', '{{ addslashes($product->Address) }}', '{{ $product->Level }}', '{{ addslashes($product->description) }}')">Edit</button>
                            <form method="POST" action="{{ route('products.destroy', ['product' => $product->id]) }}" style="display:block;" onsubmit="return confirm('Are you sure you want to delete this report?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="width:100%;background:none;color:#ef4444;border:none;border-radius:10px;padding:10px 0;font-weight:600;cursor:pointer;display:block;text-align:left;">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="report-address">{{ $product->Address }}</div>
                <div class="report-description">{{ $product->description }}</div>
                <div class="report-status" style="margin-top:6px;">
                    <span class="status status-{{ $product->status }}">{{ ucfirst($product->status) }}</span>
                </div>
            </div>
            @endforeach
        </div>
        <button id="showReportForm" style="position:fixed;bottom:32px;left:50%;transform:translateX(-50%);background:#222;color:#fff;border:none;border-radius:24px;padding:16px 32px;font-size:1.1rem;font-weight:600;box-shadow:0 2px 12px rgba(60,60,60,0.10);cursor:pointer;z-index:10;">REPORT</button>
        <div id="reportFormModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.18);z-index:100;align-items:center;justify-content:center;">
            <div style="background:#fff;padding:32px 24px;border-radius:24px;max-width:500px;width:90vw;box-shadow:0 2px 24px rgba(60,60,60,0.12);position:relative;">
                <button id="closeReportForm" style="position:absolute;top:16px;right:16px;background:none;border:none;font-size:1.5rem;color:#888;cursor:pointer;">&times;</button>
                <form class="report-form" method="post" action="{{ route('products.store') }}" enctype="multipart/form-data">
                    @csrf
                    <label for="Problem">Problem</label>
                    <input type="text" name="Problem" id="Problem" placeholder="What's the issue?" value="{{ old('Problem') }}" required />
                    <label for="Address">Address/Area</label>
                    <input type="text" name="Address" id="Address" placeholder="Location" value="{{ old('Address') }}" required />
                    <label for="Level">Level</label>
                    <div class="level-btn-group">
                        <input type="hidden" name="Level" id="Level" value="{{ old('Level', 'green') }}">
                        <button type="button" class="level-btn level-btn-green{{ old('Level', 'green') == 'green' ? ' selected' : '' }}" onclick="selectLevel('green')">Minor</button>
                        <button type="button" class="level-btn level-btn-orange{{ old('Level') == 'orange' ? ' selected' : '' }}" onclick="selectLevel('orange')">Severe</button>
                        <button type="button" class="level-btn level-btn-red{{ old('Level') == 'red' ? ' selected' : '' }}" onclick="selectLevel('red')">Emergency</button>
                    </div>
                    <label for="description">Description</label>
                    <textarea name="description" id="description" rows="3" placeholder="Describe the problem...">{{ old('description') }}</textarea>
                    <label for="image">Image</label>
                    <input type="file" name="image" id="image" accept="image/*" />
                    <button type="submit">Post Report</button>
                </form>
            </div>
        </div>
        <div id="editFormModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.18);z-index:101;align-items:center;justify-content:center;">
            <div style="background:#fff;padding:32px 24px;border-radius:24px;max-width:500px;width:90vw;box-shadow:0 2px 24px rgba(60,60,60,0.12);position:relative;">
                <button id="closeEditForm" style="position:absolute;top:16px;right:16px;background:none;border:none;font-size:1.5rem;color:#888;cursor:pointer;">&times;</button>
                <form id="editReportForm" class="report-form" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <label for="editProblem">Problem</label>
                    <input type="text" name="Problem" id="editProblem" required />
                    <label for="editAddress">Address/Area</label>
                    <input type="text" name="Address" id="editAddress" required />
                    <label for="editLevel">Level</label>
                    <div class="level-btn-group">
                        <input type="hidden" name="Level" id="editLevel" value="green">
                        <button type="button" class="level-btn level-btn-green" onclick="selectEditLevel('green')">Minor</button>
                        <button type="button" class="level-btn level-btn-orange" onclick="selectEditLevel('orange')">Severe</button>
                        <button type="button" class="level-btn level-btn-red" onclick="selectEditLevel('red')">Emergency</button>
                    </div>
                    <label for="editDescription">Description</label>
                    <textarea name="description" id="editDescription" rows="3"></textarea>
                    <label for="editImage">Image (optional)</label>
                    <input type="file" name="image" id="editImage" accept="image/*" />
                    <button type="submit">Update Report</button>
                </form>
            </div>
        </div>
        <script>
            function selectLevel(level) {
                document.getElementById('Level').value = level;
                document.querySelectorAll('.level-btn').forEach(btn => btn.classList.remove('selected'));
                document.querySelector('.level-btn-' + level).classList.add('selected');
            }
            document.getElementById('showReportForm').onclick = function() {
                document.getElementById('reportFormModal').style.display = 'flex';
            };
            document.getElementById('closeReportForm').onclick = function() {
                document.getElementById('reportFormModal').style.display = 'none';
            };
            function openEditForm(id, problem, address, level, description) {
                document.getElementById('editReportForm').action = '/products/' + id + '/update';
                document.getElementById('editProblem').value = problem;
                document.getElementById('editAddress').value = address;
                document.getElementById('editLevel').value = level;
                document.getElementById('editDescription').value = description;
                document.querySelectorAll('#editFormModal .level-btn').forEach(btn => btn.classList.remove('selected'));
                document.querySelector('#editFormModal .level-btn-' + level).classList.add('selected');
                document.getElementById('editFormModal').style.display = 'flex';
            }
            function selectEditLevel(level) {
                document.getElementById('editLevel').value = level;
                document.querySelectorAll('#editFormModal .level-btn').forEach(btn => btn.classList.remove('selected'));
                document.querySelector('#editFormModal .level-btn-' + level).classList.add('selected');
            }
            document.getElementById('closeEditForm').onclick = function() {
                document.getElementById('editFormModal').style.display = 'none';
            };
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
    </div>
</body>
</html>
