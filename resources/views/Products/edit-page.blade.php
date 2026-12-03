<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
</head>

<body>
    <h1>Update a Product</h1>



    <form method="post" action="{{ route("Products.update", $product->id) }}">
        @csrf
        @method("put")
        <div class = "w-50 mx-auto p-4">
            @error('product_name')
                <div class="alert theme-danger" role="alert">
                    <p>{{ $message }}</p>
                </div>
            @enderror
            <label for="exampleFormControlInput" class="form-label mb-2">Product Name</label>
            <input type="text" name= "product_name" value="{{ $product->product_name }}" class="form-control mb-2" id="exampleFormControlInput">
            @error('product_price')
                <div class="alert theme-danger" role="alert">
                    <p>{{ $message }}</p>
                </div>
            @enderror
            <label for="exampleFormControlInput" class="form-label mb-2">Product Price</label>
            <input type="number" name="product_price" value="{{ $product->product_price }}" class="form-control mb-2" id="exampleFormControlInput">
            @error('product_desc')
                <div class="alert theme-danger" role="alert">
                    <p>{{ $message }}</p>
                </div>
            @enderror
            <label for="exampleFormControlInput" class="form-label mb-2">Product Desc</label>
            <input type="text" name= "product_desc" value="{{ $product->product_desc }}" class="form-control mb-2" id="exampleFormControlInput">
            <div class="form-field mt-3">
                    <button class="btn-subtle theme-primary btn-sm">Update</button>
                </div>
        </div>
    </form>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous">
    </script>
</body>

</html>