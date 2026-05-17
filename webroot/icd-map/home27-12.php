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
	$final = [];

?>

<html lang="en">

<head>
    <title>ICD's MAP</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="img/favicon.ico" type="image/gif" sizes="100x100">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 
    <link rel="stylesheet" href="css/style.css">
    <!-- overide css -->
</head>

<body>
    <nav class="navbar navbar-inverse nav_bar"> 
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>                        
					</button>
                <a class="navbar-brand fw-bold" href="index.html">CLUSTER & ICD'S</a>
            </div>
            <div class="collapse navbar-collapse" id="myNavbar">
                <ul class="nav navbar-nav">
                	<?php   // LOOP TILL END OF DATA 
						$i = 1;
	                		while($rows=$result_2->fetch_assoc())
	                		{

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
	<!-- banner section start here -->

<section class="map-section">
		<div class="container-fluid">
		<div class="row">
				<div class="col-md-3">
				<div class="LeftMenu">
				<div class="search"><input type="text" placeholder="All ICD'S" class="form-control"/> <span class="glyphicon glyphicon-search"></span></div>
					<div class="MapMnu">
						
						<ul>
							<?php   // LOOP TILL END OF DATA 
							$i = 1;
		                		while($rows=$result->fetch_assoc())
		                		{
		             		?>
		             		
							<li>
								<a id = "check_<?php echo $i ?>" href = "javascript:loadMap('<?php echo $rows["lat"];?>','<?php echo $rows["lng"];?>', <?php echo $i ?>)" class="<?php if($i == 1){  ?> active <?php } ?>"><p><?php echo $rows['icd'] ?></p> <?php echo $rows['address'] ?>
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
					<div id="mapdiv">
					
					</div>
				</div>
			
			</div>
			</div>
	</section>


</body>
   <!-- Bootstrap Online CDN -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!-- Bootstrap Online CDN -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="open_layer.js"></script>
    <!-- Bootstrap Online CDN -->

    <script type="text/javascript">

    	$(document).ready(function(){

    		var lat = "<?php echo $result_1->fetch_assoc()['lat']; ?>"
    		var lng = "<?php echo $result_1->fetch_assoc()['lng']; ?>"
    		loadMap(lat,lng)
    	});

    	function loadMap(lat, lng, i = ''){
    		if(i!=''){
    			$('a').removeClass('active');
    			$('#check_'+i).addClass('active');
    		}

    		$('#mapdiv').html('');

    	map = new OpenLayers.Map("mapdiv");
	    map.addLayer(new OpenLayers.Layer.OSM());

	    var lonLat = new OpenLayers.LonLat( lng,lat )
	          .transform(
	            new OpenLayers.Projection("EPSG:4326"), // transform from WGS 1984
	            map.getProjectionObject() // to Spherical Mercator Projection
	          );
	      
	    var lonLat2 = new OpenLayers.LonLat( lng,lat )
	    .transform(
	    new OpenLayers.Projection("EPSG:4326"), // transform from WGS 1984
	    map.getProjectionObject() // to Spherical Mercator Projection
	    );
	          
	    var zoom=7;

	    var markers = new OpenLayers.Layer.Markers( "Markers" );
	    map.addLayer(markers);
	 
	    markers.addMarker(new OpenLayers.Marker(lonLat));
	  
	    markers.addMarker(new OpenLayers.Marker(lonLat2));
	    
	    map.setCenter (lonLat, zoom);
	}
    </script>
	
	 
</html>