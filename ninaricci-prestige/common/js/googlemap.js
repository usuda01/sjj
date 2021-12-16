var map;
var marker = [];
var data = [
    {
        name: '訪問看護ステーション',
		icon: 'https://maps.google.com/mapfiles/ms/icons/red-dot.png',
        lat: 35.4657235,
        lng: 139.48439940000003,
    }
];
      function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
          center: {lat: 35.46754103287267, lng: 139.48439940000003},
          zoom: 15
        });
		
		for (var i = 0; i < data.length; i++) {
        markerLatLng = {lat: data[i]['lat'], lng: data[i]['lng']}; 
		markarIcon = data[i]['icon']; 
        marker[i] = new google.maps.Marker({ 
            position: markerLatLng, 
           map: map,
		   icon: markarIcon
        });
    }
      }