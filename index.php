<?php

require __DIR__ . '/vendor/autoload.php';

use TobiasRoeder\OpenGraph\OpenGraph;

$og = new OpenGraph();

$og->setTitle('Set the title here');

// dd($og->getTitle());
dd($og);
