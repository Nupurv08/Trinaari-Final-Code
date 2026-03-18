<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trinaari Admin | Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Montserrat:wght@300;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root { --dark-green: #051a14; --gold: #c5a059; }
        body { font-family: 'Montserrat', sans-serif; background: #f8f9fa; margin: 0; }
        h1, h2, h3, .sidebar h2, .modal-title { font-family: 'Cormorant Garamond', serif; letter-spacing: 2px; text-transform: uppercase; }
        
        .sidebar { width: 260px; background: var(--dark-green); height: 100vh; color: white; position: fixed; padding: 20px; }
        .sidebar h2 { color: var(--gold); margin-bottom: 40px; text-align: center; }
        .nav-link { display: block; color: #ccc; text-decoration: none; padding: 12px; border-radius: 5px; margin-bottom: 5px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background: rgba(197, 160, 89, 0.1); color: var(--gold); }

        .main-content { margin-left: 260px; padding: 40px; min-height: 100vh; }
        .header h2 { color: var(--dark-green); font-weight: 600; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 15px; border-left: 4px solid var(--gold); box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .stat-card h4 { font-size: 11px; color: #888; text-transform: uppercase; margin-bottom: 10px; }
        .stat-card p { font-size: 28px; font-weight: bold; margin: 0; color: var(--dark-green); }
        
        .inventory-table { background: white; border-radius: 15px; overflow: hidden; margin-top: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .inventory-table th { background: var(--dark-green); color: var(--gold); padding: 18px; font-weight: 500; font-size: 11px; text-transform: uppercase; }
        .inventory-table td { padding: 15px; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
        
        .btn-add { background: var(--dark-green); color: var(--gold); border: 1px solid var(--gold); padding: 12px 25px; border-radius: 5px; font-weight: 600; text-transform: uppercase; font-size: 11px; }
        .badge-cat { padding: 6px 12px; border-radius: 50px; font-size: 10px; font-weight: 600; text-transform: uppercase; }
        .bg-jewel { background: rgba(197, 160, 89, 0.1); color: #b8860b; }
        .bg-saree { background: rgba(46, 125, 50, 0.1); color: #2e7d32; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>TRINAARI</h2>
        <a href="#" class="nav-link active"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="{{ url('/') }}" class="nav-link"><i class="fas fa-external-link-alt me-2"></i> View Site</a>
    </div>

    <div class="main-content">
        <div class="header d-flex justify-content-between align-items-center">
            <h2>Management Dashboard</h2>
            <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addProductModal">+ Add Product</button>
        </div>

        @if(session('success')) <div class="alert alert-success mt-3 shadow-sm border-0">{{ session('success') }}</div> @endif

        <div class="stats-grid">
            <div class="stat-card"><h4>Total Products</h4><p>{{ $productCount }}</p></div>
            <div class="stat-card"><h4>Active Orders</h4><p>{{ count($orders) }}</p></div>
            <div class="stat-card"><h4>Status</h4><p style="color:#2e7d32; font-size:18px;">● Online</p></div>
        </div>

        <div class="inventory-table">
            <table class="w-100">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Details</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Loop through ALL products from 'products' table --}}
                    @foreach($jewelleries->merge($sarees) as $product)
                    <tr>
                        <td><img src="{{ asset('images/'.($product->image ?? 'default.webp')) }}" width="55" height="55" style="object-fit:cover" class="rounded shadow-sm"></td>
                        <td>
                            <strong class="d-block">{{ $product->name ?? 'Unnamed' }}</strong>
                            <small class="text-muted">SKU: {{ $product->sku }}</small>
                        </td>
                        <td>
                            @if($product->category == 'Jewellery')
                                <span class="badge-cat bg-jewel">Jewellery</span>
                            @else
                                <span class="badge-cat bg-saree">Saree</span>
                            @endif
                        </td>
                        <td class="fw-bold">₹{{ is_numeric($product->price ?? null) ? number_format((float)$product->price) : '0' }}</td>
                        <td>
                            <form action="{{ route('admin.product.delete', $product->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn text-danger p-0" onclick="return confirm('Pakka delete karna hai?')">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header text-white" style="background:var(--dark-green)">
                    <h5 class="modal-title">Add New Collection</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.product.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <input type="text" name="name" class="form-control mb-3" placeholder="Product Name" required>
                        <input type="text" name="sku" class="form-control mb-3" placeholder="SKU (e.g., TNR-J001)" required>
                        <input type="number" name="price" class="form-control mb-3" placeholder="Price" required>
                        <select name="category" class="form-select mb-3">
                            <option value="Jewellery">Jewellery</option>
                            <option value="Saree">Saree</option>
                        </select>
                        <input type="text" name="image_name" class="form-control" placeholder="Image Filename (e.g., ring1.webp)">
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn-add w-100">Save Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>