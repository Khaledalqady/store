<x-front-layout title="Order Details">
    
    <x-slot:breadcrumb>
    <div class="breadcrumbs">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Order # {{ $order->number }}</h1>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-12">
                    <ul class="breadcrumb-nav">
                        <li><a href="{{ route('home') }}"><i class="lni lni-home"></i>Home</a></li>
                        <li><a href="">Orders</a></li>
                        <li>Order # {{ $order->number }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    </x-slot:breadcrumb>


    <section class="checkout-wrapper section">
        <div class="container">
            <div id="map" style="height: 50vh;"></div>

        </div>
        </section>
         <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
         <script>
            var map, marker;

    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('7dacf434ff26db984393', {
      cluster: 'ap2',
      channelAuthentication: {
        endpoint: "/broadcasting/auth",
        transport: "ajax",
        params: {},
        headers: { "X-CSRF-Token": "{{ csrf_token() }} },
        paramsProvider: null,
        headersProvider: null,
        customHandler: null,
  },
    });

    var channel = pusher.subscribe('private-deliveries.{{ $order->id }}');
    channel.bind('location, function(data) {
      marker.setPosition({
        lat: Number(data.lat),
        lng: Number(data.lng)
      });
    });
  </script>
        <script>
            function initMap() {
           const location = { lat: number("{{ $delivery->lat }}"), 
           lng: number("{{ $delivery->lng }}")};
            map = new google.maps.Map(document.getElementById("map"), {
            zoom: 15,
             center: location,
           });

             new google.maps.Marker({
             position: data,
              map,
              title: "Hello World!",
          });
       }

            window.initMap = initMap;
        </script>
        <script
      src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB41DRUbKWJHPxaFjMAwdrzWzbVKartNGg&callback=initMap&v=weekly"
      defer
    ></script>
        </x-front-layout>