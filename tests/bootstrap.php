<?php
/**
 * Load the shared WordPress test environment and the application fixtures.
 *
 * @package Evt
 */

// Keep application fixtures local while the kit loads the manifest.
require_once dirname( __DIR__ ) . '/vendor/ateeducacion/wp-snippet-app-kit/config/bootstrap.php';
require_once __DIR__ . '/EvtFixtures.php';
