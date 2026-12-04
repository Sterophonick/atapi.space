<?php

// Call the LastFM REST API to get the stats of my LastFM acc because I can't trust many other services to do exactly what I want.

$lastFmKey = @trim(file_get_contents("/srv/.lb_key")); // Do not store this in my source code. Always use a way around it like an env var or systemd edit.
$lastFmUser = "Sterophonick"; // Of course, this can be what you want, but since this is my world, we use my user.

// This will return an array with four things:
// 1: Song Name
// 2: Song Artist
// 3: Song Album
// 4: URL to album artwork.
// 5: LastFm URL
function getLastFmData() {
    global $lastFmUser;
    global $lastFmKey;
    
    $lastFmDataArray = array("Failed to get ListenBrainz data.", "", "", "/assets/img/home/lastfmicons/empty.png", "https://listenbrainz.org/user/Sterophonick/");
    
    // get ListenBrainz Data
    $lastFmFetch = @file_get_contents("https://api.listenbrainz.org/1/user/" . $lastFmUser . "/listens");
    
    // if the server returns an http error, we just cancel it and give up lol
    if ($lastFmFetch === FALSE) {
        return $lastFmDataArray;
    }
    
    $lastFmDecode = json_decode($lastFmFetch, true);
    
    $lastFmDataArray[0] = $lastFmDecode["payload"]["listens"][0]["track_metadata"]["track_name"];
    
    $lastFmDataArray[1] = $lastFmDecode["payload"]["listens"][0]["track_metadata"]["artist_name"];
    
    $albumText = trim($lastFmDecode["payload"]["listens"][0]["track_metadata"]["release_name"]); 
    if(!empty($albumText)) $lastFmDataArray[2] = $albumText;
    
    // ListenBrainz will deliver the data for unknown tracks but the JSON doesn't ship with of the release identifiers or anything.
    // So if it tries and doesn't get anything we just throw it away :P
    try {
        $caaMBID = $lastFmDecode["payload"]["listens"][0]["track_metadata"]["mbid_mapping"]["caa_release_mbid"];
        $caaID = $lastFmDecode["payload"]["listens"][0]["track_metadata"]["mbid_mapping"]["caa_id"];
        
        $imgUrl = "https://coverartarchive.org/release/" . $caaMBID . "/" . $caaID . "-48.jpg";
        $lastFmDataArray[3] = $imgUrl;
    } catch (\Throwable $e) {
        // truthfully just do nothing with it
    }
    
    try {
        $lbMBID = $lastFmDecode["payload"]["listens"][0]["track_metadata"]["mbid_mapping"]["recording_mbid"];
        
        $trackUrl = "https://listenbrainz.org/track/" . $lbMBID;
        $lastFmDataArray[4] = $trackUrl;
        
    } catch (\Throwable $e) {
        // truthfully just do nothing with it
    }
    
    return $lastFmDataArray;
}

?>
