<h1>Your Cart</h1>
@foreach($cart as $item)
    <p>Product ID: {{ $item }}</p>
@endforeach
<a href="/">Back to Products</a>
