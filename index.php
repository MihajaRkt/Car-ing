<?php
define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'));
define('ASSET_BASE_URL', rtrim(BASE_URL, '/') . '/public/');
// define('BASE_URL', '/app');

if (PHP_SAPI === 'cli-server') {
	$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
	$assetPath = \is_string($requestPath) ? realpath(__DIR__ . $requestPath) : false;
	$publicPath = realpath(__DIR__ . '/public');

	if (
		$assetPath !== false
		&& $publicPath !== false
		&& \is_file($assetPath)
		&& \strpos($assetPath, $publicPath . DIRECTORY_SEPARATOR) === 0
	) {
		return false;
	}
}

/*
 * FlightPHP Framework
 * @copyright   Copyright (c) 2024, Mike Cao <mike@mikecao.com>, n0nag0n <n0nag0n@sky-9.com>
 * @license     MIT, http://flightphp.com/license
                                                                  .____   __ _
     __o__   _______ _ _  _                                     /     /
     \    ~\                                                  /      /
       \     '\                                         ..../      .'
        . ' ' . ~\                                      ' /       /
       .  _    .  ~ \  .+~\~ ~ ' ' " " ' ' ~ - - - - - -''_      /
      .  <#  .  - - -/' . ' \  __                          '~ - \ 
       .. -           ~-.._ / |__|  ( )  ( )  ( )  0  o    _ _    ~ .
     .-'                                               .- ~    '-.    -.
    <                      . ~ ' ' .             . - ~             ~ -.__~_. _ _
      ~- .       N121PP  .          . . . . ,- ~
            ' ~ - - - - =.   <#>    .         \.._
                        .     ~      ____ _ .. ..  .- .
                         .         '        ~ -.        ~ -.
                           ' . . '               ~ - .       ~-.
                                                       ~ - .      ~ .
                                                              ~ -...0..~. ____
   Cessna 402  (Wings)
   by Dick Williams, rjw1@tyrell.net
*/

$ds = DIRECTORY_SEPARATOR;
require(__DIR__. $ds . 'app' . $ds . 'config' . $ds . 'bootstrap.php');