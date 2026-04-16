@extends('layouts.app')

@section('content')
 

<div>
  
  <div class="container">
       <h2 class="mb-4 text-center">معرض السيارات</h2>
       <div class="row">
          @foreach ($mycars as  $car)
              <div class="col mb-4">
                  <div class="card shadow-sm">
                        <img src="{{ $car['image'] }}" class="card-img-top" alt="" width="100" height="100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $car['name'] }}</h5>
                            <p class="card-text text-muted">الماركة  {{ $car['brand'] }}</p>
                            <ul class="list-group list mb-3">
                               <li class="list-group-item">الحالة {{ $car['status'] }}</li>
                                <li class="list-group-item">السعر {{ $car['price'] }}</li>
                            </ul>
                            <button class="btn btn-success">تفاصيل اكثر >></button>
                        </div>
                  </div>
              </div>
          @endforeach
       </div>
   </div>
</div> 


@endsection

