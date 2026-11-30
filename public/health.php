<?php
// Health check endpoint for Render - completely independent of Laravel
// Returns 200 OK instantly without bootstrapping Laravel

http_response_code(200);
header('Content-Type: text/plain');
echo 'OK';