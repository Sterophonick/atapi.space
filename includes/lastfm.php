<?php

// This file calls the REST API of ListenBrainz to provide live-ish updates of the music that I listen to.
// This, evidently, used to be LastFM but they shot themselves in the foot and made their API paid in December '26.
// Whatever. It just means that there's much work to be done for my music collection.

$lastFmKey = @trim(file_get_contents("/srv/.lb_key")); // Do not store this in my source code. Always use a way around it like an env var or systemd edit.
$lastFmUser = "Sterophonick"; // Of course, this can be what you want, but since this is my world, we use my user.

// Note to self: https://api.listenbrainz.org/1/user/Sterophonick/playing-now has "currently playing" data. Not that it has much metadata.
// I'll do something with that at some point
// This service is a considerable downgrade from LastFM but it's what we got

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
    
    $lastFmDataArray[0] = $lastFmDecode["payload"]["listens"][0]["track_metadata"]["track_name"] ?? $lastFmDataArray[0];
    
    $lastFmDataArray[1] = $lastFmDecode["payload"]["listens"][0]["track_metadata"]["artist_name"] ?? $lastFmDataArray[1];
    
    $albumText = trim($lastFmDecode["payload"]["listens"][0]["track_metadata"]["release_name"] ?? null); 
    if(!empty($albumText)) $lastFmDataArray[2] = $albumText;
    
    // ListenBrainz will deliver the data for unknown tracks but the JSON doesn't ship with of the release identifiers or anything.
    // So if it tries and doesn't get anything we just throw it away :P
    $caaMBID = $lastFmDecode["payload"]["listens"][0]["track_metadata"]["mbid_mapping"]["caa_release_mbid"] ?? null;
    $caaID = $lastFmDecode["payload"]["listens"][0]["track_metadata"]["mbid_mapping"]["caa_id"] ?? null;
    
    if($caaMBID !== null && $caaID !== null) {
        $imgUrl = "https://coverartarchive.org/release/" . $caaMBID . "/" . $caaID . "-48.jpg";
        $lastFmDataArray[3] = $imgUrl;
    }
    
    $lbMBID = $lastFmDecode["payload"]["listens"][0]["track_metadata"]["mbid_mapping"]["recording_mbid"] ?? null;
    if($lbMBID !== null) {
        $trackUrl = "https://listenbrainz.org/track/" . $lbMBID;
        $lastFmDataArray[4] = $trackUrl;
    }
    
    return $lastFmDataArray;
}

?>
