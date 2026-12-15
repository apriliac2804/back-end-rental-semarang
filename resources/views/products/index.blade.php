
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Outdoor</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7f4;
            color: #26352b;
        }

        header {
            background: #234b35;
            color: white;
            padding: 25px 7%;
        }

        header h1 {
            margin: 0 0 8px;
        }

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 22px;
        }

        .product {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px #00000012;
        }

        .product img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            background: #e5e9e5;
        }

        .product-info {
            padding: 16px;
        }

        .category {
            color: #63816b;
            font-size: 13px;
        }

        .product h3 {
            margin: 8px 0;
        }

        .price {
            color: #267044;
            font-size: 19px;
            font-weight: bold;
        }

        .stock {
            font-size: 14px;
            color: #666;
        }

        .description {
            font-size: 14px;
            line-height: 1.5;
            color: #555;
        }
    </style>
</head>

<body>

<header>
    <h1>Rental Outdoor</h1>
    <p>Sewa perlengkapan camping dan pendakian dengan mudah.</p>
</header>

<main class="container">

    <h2>Katalog Produk</h2>
    <p>Pilih perlengkapan outdoor yang kamu butuhkan.</p>

    <div class="products">

        @foreach($products as $product)

            <div class="product">

                @if($product->image)
                    <img src="{{ asset('images/' . $product->image) }}"
                         alt="{{ $product->name }}">
                @else
                    <img src="https://placehold.co/400x250?text=Foto+Produk"
                         alt="Foto belum tersedia">
                @endif

                <div class="product-info">

                    <div class="category">
                        {{ $product->category->name ?? 'Tanpa kategori' }}
                    </div>

                    <h3>{{ $product->name }}</h3>

                    <div class="price">
                        Rp{{ number_format($product->price_per_day, 0, ',', '.') }}/hari
                    </div>

                    <p class="stock">
                        Stok: {{ $product->stock }}
                    </p>

                    <p class="description">
                        {{ $product->description }}
                    </p>

                </div>

            </div>

        @endforeach

    </div>

</main>

</body>
</html>
