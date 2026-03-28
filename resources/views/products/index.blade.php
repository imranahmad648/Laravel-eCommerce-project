<h1>Products</h1>
@foreach($products as $product)
    <div>
        <h3>{{ $product['name'] }}</h3>
        <p>Price: {{ $product['price'] }}</p>
        <form method="POST" action="/add-to-cart/{{ $product['id'] }}">
            @csrf
            <button type="submit">Add to Cart</button>
        </form>
    </div>
@endforeach
<a href="/cart">View Cart</a>
