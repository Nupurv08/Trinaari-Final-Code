<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trinaari Admin | Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Montserrat:wght@300;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root { --dark-green: #051a14; --gold: #c5a059; }
        body { font-family: 'Montserrat', sans-serif; background: #f8f9fa; margin: 0; }
        h1, h2, h3, .sidebar h2, .modal-title { font-family: 'Cormorant Garamond', serif; letter-spacing: 2px; text-transform: uppercase; }
        
        .sidebar { width: 260px; background: var(--dark-green); height: 100vh; color: white; position: fixed; padding: 20px; z-index: 100; }
        .sidebar h2 { color: var(--gold); margin-bottom: 40px; text-align: center; }
        .nav-link-side { display: block; color: #ccc; text-decoration: none; padding: 12px; border-radius: 5px; margin-bottom: 5px; transition: 0.3s; }
        .nav-link-side:hover, .nav-link-side.active { background: rgba(197, 160, 89, 0.1); color: var(--gold); }

        .main-content { margin-left: 260px; padding: 40px; min-height: 100vh; }
        
        .stat-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-left: 4px solid var(--gold); cursor: pointer; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card h5 { font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: 1px; }
        .stat-card h2 { color: var(--dark-green); margin: 0; font-weight: 600; }

        .inventory-table { background: white; border-radius: 15px; overflow: hidden; margin-top: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .inventory-table th { background: var(--dark-green); color: var(--gold); padding: 15px; font-weight: 500; font-size: 10px; text-transform: uppercase; }
        .inventory-table td { padding: 12px 15px; border-bottom: 1px solid #f0f0f0; vertical-align: middle; font-size: 13px; }
        
        .btn-add { background: var(--dark-green); color: var(--gold); border: 1px solid var(--gold); padding: 10px 20px; border-radius: 5px; font-weight: 600; text-transform: uppercase; font-size: 10px; transition: 0.3s; }
        .btn-add:hover { background: var(--gold); color: white; }
        
        .edit-input { width: 90px; font-size: 12px; padding: 5px; border: 1px solid #ddd; border-radius: 4px; }
        .recent-section { background: #fff; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); margin-bottom: 30px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>TRINAARI</h2>
        <a href="{{ route('admin.dashboard') }}" class="nav-link-side active"><i class="fas fa-chart-line me-2"></i> Dashboard</a>
        <a href="{{ url('/') }}" class="nav-link-side" target="_blank"><i class="fas fa-external-link-alt me-2"></i> View Site</a>
        <a href="{{ route('admin.logout') }}" class="nav-link-side mt-4 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header d-flex justify-content-between align-items-center mb-4">
            <h2>Management Portal</h2>
            <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addProductModal"><i class="fas fa-plus me-2"></i> New Entry</button>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3" onclick="window.location.href='{{ route('admin.dashboard') }}'">
                <div class="stat-card"><h5>Total Products</h5><h2>{{ $stats['total_products'] }}</h2></div>
            </div>
            <div class="col-md-3" onclick="window.location.href='{{ route('admin.dashboard', ['view' => 'saree']) }}'">
                <div class="stat-card"><h5>Sarees</h5><h2>{{ $stats['total_sarees'] }}</h2></div>
            </div>
            <div class="col-md-3" onclick="window.location.href='{{ route('admin.dashboard', ['view' => 'jewellery']) }}'">
                <div class="stat-card"><h5>Jewellery</h5><h2>{{ $stats['total_jewellery'] }}</h2></div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-left-color: #2e7d32;"><h5>Orders</h5><h2>{{ $stats['total_orders'] }}</h2></div>
            </div>
        </div>

        <div class="recent-section">
            <h4 class="mb-4" style="font-family: 'Cormorant Garamond', serif; color: var(--dark-green); border-bottom: 1px solid #eee; padding-bottom: 10px;">
                <i class="fas fa-history me-2" style="color: var(--gold);"></i> Recently Added Treasures
            </h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle" style="font-size: 13px;">
                    <thead class="table-light">
                        <tr>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Stock Status</th>
                            <th>Added On (Date & Time)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentlyAdded as $recent)
                        <tr>
                            <td><img src="{{ asset('images/'.$recent->folder.'/'.$recent->image) }}" width="45" height="55" class="rounded object-fit-cover" onerror="this.src='{{ asset('images/slide.1.webp') }}'"></td>
                            <td class="fw-bold text-dark">{{ $recent->name }}</td>
                            <td class="text-success fw-bold">₹{{ number_format($recent->price) }}</td>
                            <td>
                                <span class="badge {{ $recent->available_stock < 5 ? 'bg-danger' : 'bg-success' }}">
                                    {{ $recent->available_stock }} / {{ $recent->total_stock }} In Stock
                                </span>
                            </td>
                            <td class="text-muted">
                                <i class="far fa-calendar-alt me-1"></i> {{ date('d M, Y', strtotime($recent->created_at)) }} <br>
                                <i class="far fa-clock me-1"></i> {{ date('h:i A', strtotime($recent->created_at)) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if(session('success')) <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div> @endif

        <ul class="nav nav-tabs mt-4" id="adminTabs">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#all">Full Inventory</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#orders">📦 Recent Orders</button></li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="all">
                <div class="inventory-table">
                    <table class="w-100">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name & Details</th>
                                <th>Category</th>
                                <th>Price & Stock Management</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $allProducts = ($jewelleries && $sarees) ? $jewelleries->concat($sarees) : ($jewelleries ?? $sarees); @endphp
                            @foreach($allProducts as $product)
                            @php 
                                $isSaree = isset($product->{'COL 1'});
                                $pId = $isSaree ? $product->{'COL 1'} : $product->ID;
                                $pName = $isSaree ? $product->{'COL 2'} : $product->Product_Name;
                                $pPrice = $isSaree ? $product->{'COL 4'} : $product->Selling_Price;
                                $pImg = $isSaree ? $product->{'COL 6'} : $product->Image_URL;
                                $folder = $isSaree ? 'Sarees' : 'Jewelleries';
                            @endphp
                            <tr>
                                <td><img src="{{ asset('images/'.$folder.'/'.$pImg) }}" width="45" height="55" class="rounded object-fit-cover" onerror="this.src='{{ asset('images/slide.1.webp') }}'"></td>
                                <td><strong>{{ $pName }}</strong><br><small class="text-muted">ID: {{ $pId }}</small></td>
                                <td><span class="badge-cat {{ $isSaree ? 'bg-saree' : 'bg-jewel' }}">{{ $isSaree ? 'Saree' : 'Jewellery' }}</span></td>
                                <td>
                                    <form action="{{ route('admin.price.update', [$isSaree ? 'saree' : 'jewellery', $pId]) }}" method="POST" class="d-flex gap-2">
                                        @csrf
                                        <input type="number" name="price" value="{{ (int)$pPrice }}" class="edit-input" placeholder="Price">
                                        <input type="number" name="stock" value="{{ $product->available_stock ?? 0 }}" class="edit-input" style="width: 65px;" placeholder="Stock">
                                        <button class="btn btn-sm btn-dark"><i class="fas fa-save"></i></button>
                                    </form>
                                </td>
                                <td>
                                    <form action="{{ route('admin.product.delete', [$isSaree ? 'saree' : 'jewellery', $pId]) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="btn text-danger p-0" onclick="return confirm('Remove permanently?')"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow">
                @csrf
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">New Trinaari Entry</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12"><label class="small fw-bold">Product Name</label><input type="text" name="name" class="form-control" required></div>
                        <div class="col-12">
                            <label class="small fw-bold">Collection</label>
                            <select name="category" class="form-select" required>
                                <option value="Saree">Saree</option>
                                <option value="Jewellery">Jewellery</option>
                            </select>
                        </div>
                        <div class="col-6"><label class="small fw-bold">Price (₹)</label><input type="number" name="price" class="form-control" required></div>
                        <div class="col-6"><label class="small fw-bold">Initial Stock</label><input type="number" name="stock" class="form-control" required></div>
                        <div class="col-12"><label class="small fw-bold">Fabric/Details</label><input type="text" name="sub_type" class="form-control"></div>
                        <div class="col-12"><label class="small fw-bold">Image</label><input type="file" name="image" class="form-control" required></div>
                    </div>
                </div>
                <div class="modal-footer bg-light"><button type="submit" class="btn-add w-100">Add to Collection</button></div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>