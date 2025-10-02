<x-navbar />

<style>
      .card {
  transition: 0.3s ease-in-out;
  cursor: pointer;
}
.card:hover {
  transform: scale(1.05);
  box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
}
</style>
<div class="container">
  <div class="row justify-content-center text-center my-3">
            <h2 style="font-weight: bold">EKSTRAKULIKULER</h2>
  </div>

  <div class="row justify-content-center text-center my-5">
    @foreach ($data as $item)
    <div class="col-4 mb-4"> <!-- kasih mb-4 biar ada jarak antar card -->
        <div class="card shadow border border-light">
            <div class="card-body mx-auto d-block text-center">
                <img src="{{ $item->foto }}" 
                     alt="" 
                     style="width: 150px; height: 150px; object-fit: contain; border-radius: 10px;">
                <h5 class="text-title mt-3" style="font-weight: bold;">{{ $item->nama }}</h5>
            </div>
        </div>
    </div>
    @endforeach
  </div>
</div>
</div>

<x-footer />

    
</body>
</html>
