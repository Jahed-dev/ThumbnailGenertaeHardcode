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
    thumbnail("https://www.youtube.com/watch?v=9WN_3GhpdJ4");
   


?>