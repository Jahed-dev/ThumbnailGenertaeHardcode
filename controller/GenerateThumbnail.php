<?php

function thumbnail($url){
   $urlArray = explode("?si=",$url);
   if(count($urlArray) == 1){
   $baseUrl = explode("watch?v=",$url);
   }
   
   else{
       $baseUrl = explode("youtu.be/",$urlArray[0]);
       }
     $youtubeId = end($baseUrl);
    $api = "https://img.youtube.com/vi/$youtubeId/maxresdefault.jpg";
    print_r( "<img src=$api>") ;
  }
  if(empty($_REQUEST["Youtube_url"])){//when data empty from $request that time we used empty that means bitore ichu nai.
    echo  "use proper url";
    exit();
    return false;//exit or return false any used.that means 
  }
    thumbnail($_REQUEST["Youtube_url"]);
   
    ?>

