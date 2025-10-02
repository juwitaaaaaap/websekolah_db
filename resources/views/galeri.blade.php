<x-navbar />

<div class="container">
        <div class="row justify-content-center text-center my-5">
            <h2 style="font-weight: bold">GALERI</h2>
        </div>

            <div class="row justify-content-center text-center my-">
                @foreach ( $data as $item )
            <div class="col-3 mb-4">
                <img src="{{ $item->foto }}" style="width: 300px; height: 200px; border-radius: 10px;">
            </div>
            @endforeach
            
        </div>
    </div>
    </div>
        <x-footer />

    
</body>
</html>
