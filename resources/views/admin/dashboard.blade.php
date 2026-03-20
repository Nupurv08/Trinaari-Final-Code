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
        
        /* Stats Cards */
        .stat-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-left: 4px solid var(--gold); }
        .stat-card h5 { font-size: 12px; color: #888; text-transform: uppercase; letter-spacing: 1px; }
        .stat-card h2 { color: var(--dark-green); margin: 0; font-weight: 600; }

        .inventory-table { background: white; border-radius: 15px; overflow: hidden; margin-top: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .inventory-table th { background: var(--dark-green); color: var(--gold); padding: 18px; font-weight: 500; font-size: 11px; text-transform: uppercase; }
        .inventory-table td { padding: 15px; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
        
        .btn-add { background: var(--dark-green); color: var(--gold); border: 1px solid var(--gold); padding: 12px 25px; border-radius: 5px; font-weight: 600; text-transform: uppercase; font-size: 11px; transition: 0.3s; }
        .btn-add:hover { background: var(--gold); color: white; }
        
        .badge-cat { padding: 6px 12px; border-radius: 50px; font-size: 10px; font-weight: 600; text-transform: uppercase; }
        .bg-jewel { background: rgba(197, 160, 89, 0.1); color: #b8860b; }
        .bg-saree { background: rgba(46, 125, 50, 0.1); color: #2e7d32; }
        .bg-new { background: rgba(217, 83, 79, 0.1); color: #d9534f; }
        .edit-input { width: 90px; font-size: 12px; padding: 6px; border: 1px solid #ddd; border-radius: 4px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>TRINAARI</h2>
        <a href="#" class="nav-link-side active"><i class="fas fa-chart-line me-2"></i> Dashboard</a>
        <a href="{{ url('/') }}" class="nav-link-side" target="_blank"><i class="fas fa-external-link-alt me-2"></i> View Site</a>
        <a href="{{ route('admin.logout') }}" class="nav-link-side mt-4 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header d-flex justify-content-between align-items-center mb-4">
            <h2>Management Portal</h2>
            <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addProductModal"><i class="fas fa-plus me-2"></i> New Entry</button>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <h5>Total Products</h5>
                    <h2>{{ $stats['total_products'] ?? 0 }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h5>Sarees</h5>
                    <h2>{{ $stats['total_sarees'] ?? 0 }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h5>Jewellery</h5>
                    <h2>{{ $stats['total_jewellery'] ?? 0 }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-left-color: #2e7d32;">
                    <h5>Orders</h5>
                    <h2>{{ $stats['total_orders'] ?? 0 }}</h2>
                </div>
            </div>
        </div>

        @if(session('success')) <div class="alert alert-success shadow-sm border-0">{{ session('success') }}</div> @endif

        <ul class="nav nav-tabs mt-4" id="adminTabs">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#all">Inventory</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#orders">📦 Recent Orders</button></li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="all">
                <div class="inventory-table">
                    <table class="w-100">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name & SKU</th>
                                <th>Category</th>
                                <th>Price Management</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $allProducts = $jewelleries->concat($sarees); @endphp
                            @foreach($allProducts as $product)
                            @php 
                                $row = (array)$product; $val = array_values($row);
                                $isSaree = (count($val) > 15);
                                $pId = $isSaree ? $product->{'COL 1'} : $product->ID;
                                $pName = $isSaree ? $product->{'COL 2'} : $product->Product_Name;
                                $pPrice = $isSaree ? $product->{'COL 4'} : $product->Selling_Price;
                                $pImg = $isSaree ? $product->{'COL 6'} : $product->Image_URL;
                                $folder = $isSaree ? 'Sarees' : 'Jewelleries';
                                $isOffer = isset($product->is_offer) && $product->is_offer == 1;
                            @endphp
                            <tr>
                                <td><img src="{{ asset('images/'.$folder.'/'.$pImg) }}" width="50" height="65" class="rounded object-fit-cover"></td>
                                <td><strong>{{ $pName }}</strong> @if($isOffer) <span class="badge bg-danger" style="font-size:8px">OFFER</span> @endif</td>
                                <td><span class="badge-cat {{ $isSaree ? 'bg-saree' : 'bg-jewel' }}">{{ $isSaree ? 'Saree' : 'Jewellery' }}</span></td>
                                <td>
                                    <form action="{{ route('admin.price.update', [$isSaree ? 'saree' : 'jewellery', $pId]) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        <input type="number" name="price" value="{{ (int)$pPrice }}" class="edit-input" title="Current Price">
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

            <div class="tab-pane fade" id="orders">
                <div class="inventory-table">
                    <table class="w-100">
                        <thead><tr><th>ID</th><th>Customer</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($orders as $o)
                                <tr><td>#{{ $o->id }}</td><td>{{ $o->user_name ?? 'Guest' }}</td><td><span class="badge bg-success">Success</span></td></tr>
                            @empty
                                <tr><td colspan="3" class="text-center p-4">No recent orders.</td></tr>
                            @endforelse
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
                <div class="modal-header bg-dark text-white shadow-sm">
                    <h5 class="modal-title">New Inventory Entry</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="small fw-bold">Product Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Banarasi Silk Saree" required>
                        </div>
                        
                        <div class="col-12">
                            <label class="small fw-bold">Base Category</label>
                            <select name="category" id="categorySelect" class="form-select" onchange="toggleOfferLogic()" required>
                                <option value="Saree">Saree</option>
                                <option value="Jewellery">Jewellery</option>
                                <option value="WhatsNew">What's New (Promotion/Offer)</option>
                            </select>
                        </div>

                        <div id="priceGroup" class="col-12">
                            <label class="small fw-bold">Selling Price (₹)</label>
                            <input type="number" name="price" id="regularPrice" class="form-control" placeholder="Enter Amount">
                        </div>

                        <div id="offerGroup" class="row g-2 d-none mt-1">
                            <div class="col-6">
                                <label class="small fw-bold text-muted">Old Price (MRP ₹)</label>
                                <input type="number" name="old_price" class="form-control" placeholder="e.g. 5000">
                            </div>
                            <div class="col-6">
                                <label class="small fw-bold text-danger">New Offer Price (₹)</label>
                                <input type="number" name="new_price" class="form-control" placeholder="e.g. 3500">
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="small fw-bold">Sub-Type / Fabric (e.g. Kundan, Silk)</label>
                            <input type="text" name="sub_type" class="form-control" placeholder="For filtering and search">
                        </div>
                        
                        <div class="col-12">
                            <label class="small fw-bold">Product Image</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="submit" class="btn-add w-100">Upload to Trinaari Collection</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleOfferLogic() {
            const category = document.getElementById('categorySelect').value;
            const offerGroup = document.getElementById('offerGroup');
            const priceGroup = document.getElementById('priceGroup');
            const regularInput = document.getElementById('regularPrice');

            if (category === 'WhatsNew') {
                offerGroup.classList.remove('d-none');
                priceGroup.classList.add('d-none');
                regularInput.required = false;
            } else {
                offerGroup.classList.add('d-none');
                priceGroup.classList.remove('d-none');
                regularInput.required = true;
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>