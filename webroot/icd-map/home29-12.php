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
			
			 <span class="openBtn" onclick="openNav()">&#9776;</span><!-- mobile view buton -->
			 
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>                        
					</button>
                <a class="navbar-brand fw-bold" href="home.php">CLUSTER & ICD'S</a>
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
					<div id="mySidenav" class="MapMnu sidenav">
						<a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
						<ul>
							<?php   // LOOP TILL END OF DATA 
							$i = 1;
		                		while($rows=$result->fetch_assoc())
		                		{
		             		?>
		             		
							<li>
								<a id = "check_<?php echo $i ?>" href = "javascript:loadMap('<?php echo $rows["lat"];?>','<?php echo $rows["lng"];?>', <?php echo $i ?>)" class="<?php if($i == 1){  ?> active <?php } ?>"><p><?php echo $rows['icd'] ?></p> <span><?php echo $rows['address'] ?></span>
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
					<p>Icd Agra (U.P.)</p>
				</div>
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
<script>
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




</script>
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
	          
	    var zoom=12;

	    var markers = new OpenLayers.Layer.Markers( "Markers" );
	    map.addLayer(markers);
	 
	    markers.addMarker(new OpenLayers.Marker(lonLat));
	  
	    markers.addMarker(new OpenLayers.Marker(lonLat2));
	    
	    map.setCenter (lonLat, zoom);
	}
    </script>
	<style>
	
.sidenav {
  height: auto;
  width: 100%;
  position: static;
  z-index: 9999;
  top: 0;
  left: 0;
  background-color: #f3f3f3;
  overflow-x: hidden;
  transition: 0.5s;
  padding-top: 0px;
}
.closebtn, .openBtn{display:none;}

.mapcls p{display:none;}

@media (max-width: 992px) {
	
.mapcls {position:relative;}	
.mapcls p{
	display: block;
    position: absolute;
    top: 20px;
    left: 10px;
    z-index: 999;
    background-color: #1c1c1cb8;
    color: #fff;
    padding: 5px 10px;
    border-radius: 6px;
	}	

.closebtn, .openBtn{display:block;}
.openBtn{font-size: 30px; cursor: pointer; float: right; padding: 5px 15px;}
	
.sidenav {
  height: 100%;
  width: 0;
  position: fixed;
  z-index: 9999;
  top: 0;
  left: 0;
  background-color: #fff;
  overflow-x: hidden;
  transition: 0.5s;
  padding-top: 40px;
}

.sidenav a {
  padding: 0px 0px 0px 0px;
  text-decoration: none;
  font-size: 25px;
  color: #818181;
  display: block;
  transition: 0.3s;
}

.sidenav a:hover {color: #d21d48;}
.MapMnu ul p { font-size: 14px;line-height: 12px;}
.sidenav .closebtn {
     position: absolute;
    top: -10px;
    right: 19px;
    font-size: 48px;
    margin-left: 0px;
    left: 0px;
    background-color: #f2f2f2;
    height: 55px;
    width: 100%;
    padding-left: 10px;
    color: #d21d48;
	text-align: right;
    padding-right: 15px;
}
.MapMnu ul a { margin-right: 10px;}
.MapMnu ul a {font-size: 12px;}

}

@media(max-width:768px){
	.MapMnu ul li span{display:none}
	.navbar-inverse .navbar-toggle { display: none;}
}

@media screen and (max-height: 450px) {
  .sidenav {padding-top: 15px;}
  .sidenav a {font-size: 18px;}
}
</style>
	 
</html>