<?php

function process_image_input($file)
{
	copy($file['tmp_name'], "temporary/temp"); 
	$filename = "temporary/temp"; 
	$image = fopen($filename, "r"); 
	$contents = fread($image, filesize($filename)); 
	fclose($image); 
	//unlink($filename);
	return chunk_split(base64_encode($contents));  
}

?>