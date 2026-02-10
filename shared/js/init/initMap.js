
function initMap() {

    let input_search = $("#input_find_localization");
    let code = input_search.data("code");
    let search = $("#input_find_localization").val();
    let radius_val = $("#input_radius").val();

    zoom = 13;
    if (search == "") {
        search = "Brasil";
        zoom = 3;
    }

    $.post("https://maps.googleapis.com/maps/api/geocode/json?address=" + encodeURI(search) + "&key=" + code + "&sensor=false&language=en&language=br", function (request) {

        if (!request.results.length) {
            $("#localizationsPanel").trigger("localizationsPanel_OpenMessage", "A pesquisa não retornou resultados");
            return;
        }

        request = request.results[0];
        let formatted_address = request.formatted_address.split(",");
        let description_find = [];
        $(formatted_address).each(function(index, value) {
            description_find.push($.trim(value));
        });

        let data_result = {
            "description_find": description_find.join(","),
            "lat": request.geometry.location.lat,
            "lng": request.geometry.location.lng
        }

        
        var geocoder = new google.maps.Geocoder();
            geocoder.geocode({"address": request.formatted_address, "region": "BR"}, function(results, status){
            if(status == google.maps.GeocoderStatus.OK){
                
                data_result.description = results[0].formatted_address;

                $("#btn_localization_save").data("localization", data_result);
            } else {

                $("#localizationsPanel").trigger("localizationsPanel_OpenMessage", "Ocorreu um erro na sua pesquisa, tente novamente");
                return;
            }
        });

        let map = new google.maps.Map(document.getElementById("map"), {
            center: {
                lat: data_result.lat,
                lng: data_result.lng
            },
            zoom: zoom,
        });

        let pin = new google.maps.Marker({
            position: {
                lat: data_result.lat,
                lng: data_result.lng
            },
            map: map
        });

        if(radius_val != "") {
            data_result.radius = radius_val;

            radius_data = ((radius_val != "") ? radius_val : 0) * 1000;
            let radius = new google.maps.Circle({
                center: {
                    lat: request.geometry.location.lat,
                    lng: request.geometry.location.lng
                },
                radius: radius_data,
                strokeWeight: 1,
                strokeOpacity: .5,
                map: map
            });
        }
    })

}

window.initMap = initMap;