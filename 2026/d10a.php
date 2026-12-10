<?php

include "dijkstra.php";

///////////////////////////////////////////////////////////////////////////
// constants

$file = './d10input.txt';
printf("File processed: %s\n", $file);
$input = file_get_contents($file, true);

$PATH = ".";
$CRYSTAL = "#";
$ROBOT = "@";
$SHELTER = "S";
$INFINITY = 1000000;

///////////////////////////////////////////////////////////////////////////
// functions

function get_input($input) {
	$empty_lines = 0;
	$data_tmp = [];
	// absorb input file, line by line
	foreach(preg_split("/((\r?\n)|(\r\n?))/", $input) as $line) {
		if(strlen($line)>0) {
			$data_tmp[] = str_split($line);
		} else {
			$data[] = $data_tmp;
			$data_tmp = [];
			$empty_lines++;
		}
	}
	printf("%d empty lines skipped\n", $empty_lines);
	return $data;
}

function convert_to_id($r, $c, $h, $w) {
    return $c + $w * $r;
}

function convert_map($map) {
	global $CRYSTAL, $INFINITY;

	$h = sizeof($map);
	$w = sizeof($map[0]);

	$graph_row = array_fill(0, $w*$h, $INFINITY);
	$graph = array_fill(0, $w*$h, $graph_row);

	// left right connections
	for($r=0;$r<$h;$r++) {
		for($c=0;$c<$w-1;$c++) {
			if($map[$r][$c] != $CRYSTAL && $map[$r][$c+1] != $CRYSTAL) {
				$left_id = convert_to_id($r, $c, $h, $w);
				$right_id = convert_to_id($r, $c+1, $h, $w);
				$graph[$left_id][$right_id] = 1;
				$graph[$right_id][$left_id] = 1;
			}
		}
	}
	// up down connections
	for($r=0;$r<$h-1;$r++) {
		for($c=0;$c<$w;$c++) {
			if($map[$r][$c] != $CRYSTAL && $map[$r+1][$c] != $CRYSTAL) {
				$up_id = convert_to_id($r, $c, $h, $w);
				$down_id = convert_to_id($r+1, $c, $h, $w);
				$graph[$up_id][$down_id] = 1;
				$graph[$down_id][$up_id] = 1;
			}
		}
	}
	return $graph;
}

// find a certain value in 2d array
function find_char($map, $char) {
	$positions = [];

	$h = sizeof($map);
	$w = sizeof($map[0]);

	for($r=0;$r<$h;$r++) {
		for($c=0;$c<$w;$c++) {
			if($map[$r][$c] == $char) {
				$positions[] = [$r, $c];
			}
		}
	}
	return $positions;
}


///////////////////////////////////////////////////////////////////////////
// main program

$data = get_input($input);

// convert all maps to graphs
$graphs = [];
foreach($data as $map) {
	$graphs[] = convert_map($map);
}

// find all robots and shelters
$robots = [];
$shelters = [];
foreach($data as $map) {
	$robots[] = find_char($map, $ROBOT);
	$shelters[] = find_char($map, $SHELTER);
}

// find a shortest route for each robot
$product = 1;
foreach($graphs as $id => $graph) {
	printf("Processing graph %d\n", $id);
	$sum = 0;
	$h = sizeof($data[$id]);
	$w = sizeof($data[$id][0]);
	foreach($robots[$id] as $robot) {
		[$robot_r, $robot_c] = $robot;
		$robot_pos = convert_to_id($robot_r, $robot_c, $h, $w);
		$distances = Dijkstra($graph, $robot_pos, $h*$w);
		$shortest = $INFINITY;
		foreach($shelters[$id] as $shelter) {
			[$shelter_r, $shelter_c] = $shelter;
			$shelter_pos = convert_to_id($shelter_r, $shelter_c, $h, $w);
			if($distances[$shelter_pos] < $shortest) {
				$shortest = $distances[$shelter_pos];
				break;
			}
		}
		$sum += $shortest;
	}
	$product *= $sum;
}

printf("Result 1: %d\n", $product);

?>
