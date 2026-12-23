<script>

    var map;
    var clusterMarkers=[];

   var customInfoWindow;

    var propertyMarkers = {!!json_encode($allProperties) !!};


    function initMap() {

        var mapElement = document.getElementById("mapCanvas");
        if (!mapElement || typeof google === 'undefined' || !google.maps) {
            return;
        }

        var bounds = new google.maps.LatLngBounds();
        var mapOptions = {
            mapTypeId: 'roadmap',
            zoom: 14,
            center: {lat: 27.7172, lng: 85.3240},
            gestureHandling: 'cooperative'
        };

        customInfoWindow = new google.maps.InfoWindow;

        map = new google.maps.Map(mapElement, mapOptions);
        map.setTilt(50);

        var markers = propertyMarkers;


        var infoWindowContent = [];


        var infoWindow = new google.maps.InfoWindow(), marker, i;
        let imageUrl = "{{asset('frontend/img/pin-1.png')}}";
        var image = {
            url: imageUrl,
            size: new google.maps.Size(60, 60),
            origin: new google.maps.Point(0, 0),
        };

        for( i = 0; i < markers.length; i++ ) {
            var position = new google.maps.LatLng(markers[i]['address']['latitude'], markers[i]['address']['longitude']);

            let imageSource= "{{file_url('small')}}"+'/'+markers[i]['featured_image'];
            let singleRoute = "{{url('show-property')}}"+'/'+markers[i]['slug'];

            let categoryRoute = "{{route('fe.cat.properties',':slug')}}";
            categoryRoute = categoryRoute.replace(':slug', markers[i]['category']['slug']);

            let subCategoryRoute = "{{route('fe.subcat.properties',':slug')}}";
            subCategoryRoute = subCategoryRoute.replace(':slug', markers[i]['sub_category']['slug']);

            let displayContent = '<div class="info_content">' +
                '<img class="map-img-small" src="'+ imageSource+'" class="img-fluid map-img" alt="">' +
                '<h6 class="map-img-title"><a class="lalita" href='+singleRoute+'>'+ markers[i]['title']+'</a></h6>' +
                '<p class="map-desc-p">'+markers[i]['address']['address'] +'</p>' +
                '<p class="map-desc-p">Beds: '+markers[i]['bedrooms']+' Baths: '+markers[i]['bathrooms']+' '+markers[i]['area_size_postfix']+': '+markers[i]['area_size']+'</p>' +
                '<p class="map-category-p"><a href='+categoryRoute+' class="map-category lalita">'+markers[i]['category']['name']+'</a>' +
                '<a href='+subCategoryRoute+' class="map-category lalita">'+markers[i]['sub_category']['name']+'</a>' +
                '</p></div>';


            infoWindowContent.push(displayContent);

            bounds.extend(position);

            let newImageUrl = "{{asset('frontend/img/')}}"+'/'+markers[i]['sub_category']['slug']+'.png';
            image.url = newImageUrl;

            marker = new google.maps.Marker({
                position: position,
                map: map,
                icon: image,
                title: markers[i][0]
            });

            clusterMarkers.push(marker);

            google.maps.event.addListener(marker, 'click', (function(marker, i) {
                return function() {
                    infoWindow.setContent(infoWindowContent[i]);
                    infoWindow.open(map, marker);
                }
            })(marker, i));

        }

        var boundsListener = google.maps.event.addListener((map), 'bounds_changed', function(event) {
            this.setZoom(7);
            google.maps.event.removeListener(boundsListener);
        });


        var input = document.getElementById('pac-input');
        if (input && google.maps.places) {
            var searchBox = new google.maps.places.SearchBox(input);

            map.addListener('bounds_changed', function() {
                searchBox.setBounds(map.getBounds());
            });

            searchBox.addListener('places_changed', function() {
                var places = searchBox.getPlaces();

                if (places.length === 0) {
                    return;
                }


                var bounds = new google.maps.LatLngBounds();
                places.forEach(function(place) {
                    if (!place.geometry) {
                        console.log("Returned place contains no geometry");
                        return;
                    }




                    if (place.geometry.viewport) {
                        bounds.union(place.geometry.viewport);
                    } else {
                        bounds.extend(place.geometry.location);
                    }
                });
                map.fitBounds(bounds);
            });
        }

        google.maps.event.addListener(map, "click", function(event) {
            infoWindow.close();
        });

        var markerCluster = new MarkerClusterer(map, clusterMarkers, {
            imagePath: '{{asset('frontend/img/map/m')}}',

            maxZoom:10,
        });

        
    }

    function knowYourLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var pos = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };

                customInfoWindow.setPosition(pos);
                customInfoWindow.setContent('Location found.');
                customInfoWindow.open(map);
                map.setCenter(pos);
                map.setZoom(16);
            }, function() {
                handleLocationError(true, customInfoWindow, map.getCenter());
            });
        } else {
            handleLocationError(false, customInfoWindow, map.getCenter());
        }
    }
    function handleLocationError(browserHasGeolocation, infoWindow, pos) {
        infoWindow.setPosition(pos);
        infoWindow.open(map);
    }


</script>

<script>
    $('#know').on('click',function () {
        knowYourLocation();
    });

    $(document).on('click', '.lalita', function(e) {
        var href = $(this).attr('href');
        window.location.href = href;
    });

</script>