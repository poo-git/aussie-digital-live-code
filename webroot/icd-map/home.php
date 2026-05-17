<?php 

	$servername = "localhost";
    $username = "root";
    $password = "~QpmHcQfj`A52~>=";
    $dbname = "aussie_live";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if (!$conn) {
		die("Connection failed: " . mysqli_connect_error());
	}

	$sql = "SELECT * FROM address";
	$result = $conn->query($sql);
	$result_1 = $conn->query($sql);
	$result_2 = $conn->query($sql);
	$final_arr1 = [];
	$final_arr2 = [];
	$final_arr_addr = [];

?>

<!DOCTYPE html>
<html>
  <head>
    <title>Marker Animations</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="img/favicon.ico" type="image/gif" sizes="100x100">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 
    <link rel="stylesheet" href="css/style.css">
    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    <!-- jsFiddle will insert css and js -->
  </head>
  <style type="text/css">
      /* Always set the map height explicitly to define the size of the div
       * element that contains the map. */
#map {
  height: 100vh;
}

/* Optional: Makes the sample page fill the window. */
html,
body {
  height: 100vh;
  margin: 0;
  padding: 0;
}
  </style>
  <body>


  	<nav class="navbar navbar-inverse nav_bar"> 
        <div class="container-fluid">
            <div class="navbar-header">
			
			 <span class="openBtn" onclick="openNav()">&#9776;</span><!-- mobile view buton -->
			 
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>                        
					</button>
                <a class="navbar-brand fw-bold" href="home.php"><img src="img/logo.png"/></a>
                <a class="navbar-brand fw-bold fontLogo" href="home.php"><span>CLUSTER & ICD'S</span></a>
            </div>
            <div class="collapse navbar-collapse" id="myNavbar">
                <ul class="nav navbar-nav">
                	<?php   // LOOP TILL END OF DATA 
						$i = 1;
	                		while($rows=$result_2->fetch_assoc())
	                		{
	                			array_push($final_arr1,$rows["lat"]);
	                			array_push($final_arr2,$rows["lng"]);
	                			$rows = array_map('utf8_encode', $rows);
	                			array_push($final_arr_addr,$rows["address"]);

	                			if($i < 8){
	             		?>
	             		
						<li>
							<a class="dropdown-toggle" href = "javascript:loadMap('<?php echo $rows["lat"];?>','<?php echo $rows["lng"];?>', <?php echo $i ?>)"><?php echo $rows['icd'] ?> </a>
						</li>
						<?php
						$i++;
					}
	                		}
	             		?>
					 
                </ul>
            </div>
        </div>
    </nav>

    <section class="map-section">
		<div class="container-fluid">
		<div class="row">
				<div class="col-md-3">
				<div class="LeftMenu">
				<div class="search"><input type="text" placeholder="All ICD'S" class="form-control"/> <span class="glyphicon glyphicon-search"></span></div>
					<div id="mySidenav" class="MapMnu sidenav">
						<span class="mobclu">CLUSTER & ICD'S</span>
						<a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
						<ul>


		                	<li>
								<a class = "active" id = "check" href = "javascript:initMap()" class = ""><p>All ICD and Cluster</p><span></span></a>
							</li>


							<?php   // LOOP TILL END OF DATA 
							$i = 1;
		                		while($rows=$result->fetch_assoc())
		                		{
		             		?>
		             		
							<li>
								<a id = "check_<?php echo $i ?>" href = "javascript:loadMap('<?php echo $rows["lat"];?>','<?php echo $rows["lng"];?>', <?php echo $i ?>)" class="<?php if($i == 1){  ?>  <?php } ?>"><p><?php echo $rows['icd'] ?></p> <span><?php echo $rows['address'] ?></span>
								</a>
							</li>
							<?php
							$i++;
		                		}
		             		?>
						</ul>
					</div>
				</div>
				</div>
				<div class="col-md-9">
				<div class="mapcls">
					<p id = "location_select">All ICD and Cluster</p>
					<p id = "location_address" style = "display:none">Agra Container Corporation of India Ltd., Inland Container Depot., Rear Taj View Road, Moti Mahal, Jamuna Bridge, Agra</p>
				</div>
					<div id="mapdiv">
					
					</div>
					<div id="map"></div>
				</div>
			
			</div>
			</div>
	</section>



	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!-- Async script executes immediately and must be after any DOM elements used in callback. -->
    <script
      src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBi_rPFuYXG-77gPrtzAh-IHqqLmrlrrAs&callback=initMap&libraries=&v=weekly"
      async
    ></script>
  </body>
</html>
<script type="text/javascript">


	function openNav() {
  document.getElementById("mySidenav").style.width = "330px";
}

function closeNav() {
  document.getElementById("mySidenav").style.width = "0";
}


if ($(window).width() < 992) {
    //small screen, load other JS files
	
	$(document).ready(function(){
	// show/hide the menu when examples is clicked
	$(".openBtn").on("click", function () {
	  $("#mySidenav").toggle();
	});

	// hide the menu when an exmple is clicked
	$("li>a").on("click", function(){
		$("#mySidenav").hide(); 
		//alert("ok");
	});

	});
}
    
/*   
let marker;

function initMap() {
  const map = new google.maps.Map(document.getElementById("map"), {
    zoom: 17,
    center: { lat: 28.6228841, lng: 77.3784978 },
  });
   map.setCenter({lat: 28.6228841, lng: 77.3784978 })
    marker = new google.maps.Marker({
    draggable: true,
    animation: google.maps.Animation.DROP,
    position: { lat:  28.6228841, lng: 77.3784978 },
  });

  marker.addListener("click", toggleBounce);

}

function toggleBounce() {
  if (marker.getAnimation() !== null) {
    marker.setAnimation(null);
  } else {
    marker.setAnimation(google.maps.Animation.BOUNCE);
  }
}
*/
var map; // Declare map as global.

function initMap() {
	$('#check').addClass('active');
	$("#location_select").text('All ICD and Cluster');

  		var lat_arr = <?php echo json_encode($final_arr1); ?>;
	  	var lng_arr = <?php echo json_encode($final_arr2); ?>;
	  	var address = <?php echo json_encode($final_arr_addr,JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;

	  	 var latLng = new google.maps.LatLng(27.1879502, 78.0340642);
		  map = new google.maps.Map(document.getElementById('map'), {
			  zoom: 5,
			  center: latLng,
		      mapTypeId: google.maps.MapTypeId.ROADMAP
	  		});
	var laty = [];
	  for(i=1;i < lat_arr.length; i++){

	  	  laty[i] = new google.maps.LatLng(lat_arr[i], lng_arr[i]);
	  	 
		  var marker = new google.maps.Marker({
		    position: laty[i],
		    title: address[i],
		    map: map,
		    draggable: true
		  });

		}
} 

// Call addMarker on click of the button.
function loadMap(lat, lng, i = ''){

	if(i!=''){
		$('a').removeClass('active');
		$('#check_'+i).addClass('active');
	}

	$('#map').html('');

    		if(i != ''){
    			$('#location_select').text($('#check_'+i+' p').text())
    			$('#location_address').text($('#check_'+i+' span').text())
    		}
    		

	var latLng = new google.maps.LatLng(lat, lng);
		  map = new google.maps.Map(document.getElementById('map'), {
			  zoom: 7,
			  center: latLng,
		      mapTypeId: google.maps.MapTypeId.ROADMAP
	  		});

	  	 
		  var marker = new google.maps.Marker({
		    position: latLng,
		    title: $('#location_address').text(),
		    map: map,
		    draggable: true
		  });


}
</script>