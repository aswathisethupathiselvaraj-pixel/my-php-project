<?php
function createToken($data) {
    return base64_encode(json_encode($data));
}

function decodeToken($token) {
    return json_decode(base64_decode($token), true);
}
?>
