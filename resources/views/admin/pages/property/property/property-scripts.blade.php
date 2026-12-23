<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>

<script>

    $(document).ready(function () {

        $('#form').validate({ 
            rules: {
                title:{
                    required: true,
                },
                property_type:"required",
                property_status:"required",
                description:"required",
                price:"required",
                area_size:"required",
                area_size_postfix:"required",
                featured_image:"required",
                address:"required",
                latitude:"required",
                longitude:"required",
                province:"required",
                district:"required",
                municipal:"required",
                user_id:{
                    required: true,
                },
                owner_name:"required",
                owner_address:"required",
                owner_contact:"required",
                ref_owner_name_1:'required',
                ref_owner_phone_1:'required',

            },
            messages: {
                title: {
                    required: "Title is required.",
                },

            },
            onfocusout: false,
            invalidHandler: function(form, validator) {
                var errors = validator.numberOfInvalids();
                if (errors) {
                    validator.errorList[0].element.focus();
                }
            }
        });

        $('#form-edit').validate({ 
            rules: {
                title:{
                    required: true,
                },
                property_type:"required",
                property_status:"required",
                description:"required",
                price:"required",
                area_size:"required",
                area_size_postfix:"required",
                address:"required",
                latitude:"required",
                longitude:"required",
                province:"required",
                district:"required",
                municipal:"required",


            },
            messages: {
                title: {
                    required: "Title is required.",
                },

            },
            onfocusout: false,
            invalidHandler: function(form, validator) {
                var errors = validator.numberOfInvalids();
                if (errors) {
                    validator.errorList[0].element.focus();
                }
            }
        });
    });
</script>

<script>

    let map;
    let cmarker;
    let latitude=  document.getElementById('latitude');
    let longitude=  document.getElementById('longitude');

    let latitudeValue=  document.getElementById('latitude').value;
    let longitudeValue=  document.getElementById('longitude').value;

    let geocoder;
    let infowindow;




    function initAutocomplete() {

        var defaultLocation = {lat: 28.3949, lng: 84.1240};
        var location = {lat: parseFloat(latitudeValue), lng: parseFloat(longitudeValue)};

        var mapOptions = {
            zoom: 7,
            scrollwheel: true,
            center: location,
        };


        map = new google.maps.Map(document.getElementById('map'),mapOptions);

         geocoder = new google.maps.Geocoder;
         infowindow = new google.maps.InfoWindow;

        cmarker = new google.maps.Marker({
            position: location,
            map: map,
            draggable: true,
            animation: google.maps.Animation.DROP,
        });

        cmarker.addListener('drag', function (event) {
            let newPosition = event.latLng;

            latitude.value = event.latLng.lat();
            longitude.value = event.latLng.lng();
            getPlaceName(newPosition);

        });

        map.addListener('click', function(e) {

            let newPosition = e.latLng;

            cmarker.setPosition(newPosition);

            map.panTo(newPosition);

            latitude.value = e.latLng.lat();
            longitude.value = e.latLng.lng();

            getPlaceName(newPosition);

        });

        if ( JSON.stringify(defaultLocation) !== JSON.stringify(location) ){
            map.setCenter(cmarker.getPosition());
            map.setZoom(16);
        }

        var input = document.getElementById('pac-input');
        var searchBox = new google.maps.places.SearchBox(input);

        map.addListener('bounds_changed', function() {
            searchBox.setBounds(map.getBounds());
        });

        searchBox.addListener('places_changed', function() {
            var places = searchBox.getPlaces();


            if (places.length === 0) {
                return;
            }

            bindSearchValueToAddressField(input.value);

            var bounds = new google.maps.LatLngBounds();
            places.forEach(function(place) {
                if (!place.geometry) {
                    console.log("Returned place contains no geometry");
                    return;
                }

                cmarker.setPosition(place.geometry.location);

                latitude.value=place.geometry.location.lat();
                longitude.value= place.geometry.location.lng();

                if (place.geometry.viewport) {
                    bounds.union(place.geometry.viewport);
                } else {
                    bounds.extend(place.geometry.location);
                }
            });
            map.fitBounds(bounds);
        });



    }

    function getPlaceName(newPosition){
        geocoder.geocode({'location': newPosition}, function(results, status) {
            if (status === 'OK') {
                if (results[0]) {
                    infowindow.setContent(results[0].formatted_address);
                    infowindow.open(map, cmarker);

                    bindSearchValueToAddressField(results[0].formatted_address);
                } else {
                    window.alert('No results found');
                }
            } else {
            }
        });
    }

    document.querySelectorAll(".lat-long").forEach(function (field) {
        field.addEventListener('keyup', function () {

            var latlng = new google.maps.LatLng(latitude.value, longitude.value);

            cmarker.setPosition(latlng);

            map.setCenter(cmarker.getPosition());

        });
    });

    function bindSearchValueToAddressField(value) {
        var address = document.getElementById('address');
        if (address) {
            address.value = value;
        }
    }

</script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCrPMYf0pq2cXXte1SxJOdMJR8F9dMxKdg&libraries=places&callback=initAutocomplete"
        async defer></script>

@include('admin.partials.summernote-scripts')

