<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Online Store - Portfolio</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        .product-card {
            transition: .3s ease;
        }

        .product-card:hover {
            transform: translateY(-8px);
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900">

<header class="sticky top-0 z-50 border-b bg-white/90 backdrop-blur">

    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

        <h1 class="text-2xl font-black">
            Shop<span class="text-emerald-600">ly</span>
        </h1>

        <a href="{{ route('home') }}"
           class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
            &larr; Back
        </a>

        <div class="hidden gap-8 text-sm font-medium md:flex">
            <a href="#home">Home</a>
            <a href="#products">Products</a>
            <a href="#about">About</a>
        </div>

        <button id="cartButton"
                class="relative rounded-xl bg-slate-900 px-4 py-2 text-white">

            🛒 Cart

            <span id="cartCount"
                  class="ml-1 rounded-full bg-emerald-500 px-2 py-1 text-xs">
                0
            </span>

        </button>

    </div>

</header>


<section id="home"
         class="bg-gradient-to-br from-emerald-600 to-teal-700 py-24 text-white">

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 lg:grid-cols-2">

        <div>

            <span class="rounded-full bg-white/10 px-4 py-2 text-sm">
                NEW COLLECTION 2026
            </span>

            <h2 class="mt-6 text-5xl font-black">
                Simple.
                <br>
                Modern.
                <br>
                Stylish.
            </h2>

            <p class="mt-6 max-w-xl text-emerald-50">
                Online store modern dengan pengalaman belanja
                yang cepat dan nyaman.
            </p>

            <a href="#products"
               class="mt-8 inline-block rounded-xl bg-white px-7 py-3 font-bold text-emerald-700">
                Shop Now →
            </a>

        </div>


        <div class="rounded-3xl bg-white/10 p-8 backdrop-blur">

            <div class="rounded-2xl bg-white p-5 shadow-2xl">

                <div class="h-48 rounded-xl bg-gradient-to-br from-emerald-100 to-teal-100"></div>

                <div class="mt-5">
                    <p class="text-sm text-slate-500">
                        Featured Product
                    </p>

                    <h3 class="mt-1 text-xl font-bold">
                        Premium Collection
                    </h3>

                    <p class="mt-3 font-bold text-emerald-600">
                        Rp 499.000
                    </p>
                </div>

            </div>

        </div>

    </div>

</section>


<section id="products" class="py-24">

    <div class="mx-auto max-w-7xl px-6">

        <div class="text-center">

            <p class="font-semibold text-emerald-600">
                OUR PRODUCTS
            </p>

            <h2 class="mt-3 text-4xl font-bold">
                Popular Products
            </h2>

        </div>


        <div class="mt-14 grid gap-7 sm:grid-cols-2 lg:grid-cols-4">

            @foreach([
                ['Classic Watch','Rp 599.000','⌚'],
                ['Minimal Bag','Rp 449.000','👜'],
                ['Sneakers Pro','Rp 899.000','👟'],
                ['Premium Headset','Rp 799.000','🎧']
            ] as $product)

                <div class="product-card overflow-hidden rounded-2xl border bg-white shadow-sm">

                    <div class="flex h-48 items-center justify-center bg-emerald-50 text-7xl">
                        {{ $product[2] }}
                    </div>

                    <div class="p-5">

                        <h3 class="font-bold">
                            {{ $product[0] }}
                        </h3>

                        <p class="mt-2 font-bold text-emerald-600">
                            {{ $product[1] }}
                        </p>

                        <button
                            onclick="addToCart()"
                            class="mt-5 w-full rounded-xl bg-slate-900 py-3 text-sm font-semibold text-white hover:bg-emerald-600">
                            Add to Cart
                        </button>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>


<section id="about" class="bg-slate-900 py-24 text-white">

    <div class="mx-auto max-w-4xl px-6 text-center">

        <h2 class="text-4xl font-bold">
            Built for Modern Commerce
        </h2>

        <p class="mt-5 leading-8 text-slate-400">
            Platform e-commerce yang dirancang dengan fokus
            pada kecepatan, kemudahan penggunaan, dan pengalaman
            pengguna yang modern.
        </p>

    </div>

</section>


<script>
    let cart = 0;

    function addToCart() {
        cart++;

        document.getElementById('cartCount').textContent = cart;

        alert('Produk berhasil ditambahkan ke cart!');
    }

    document.getElementById('cartButton').addEventListener('click', () => {

        if (cart === 0) {
            alert('Keranjang masih kosong.');
            return;
        }

        alert(`Ada ${cart} produk di dalam keranjang.`);

    });
</script>

</body>
</html>