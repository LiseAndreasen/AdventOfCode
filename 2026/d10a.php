<?php

include "dijkstra.php";

///////////////////////////////////////////////////////////////////////////
// constants

$file = './d10input_ex1.txt';
printf("File processed: %s\n", $file);
$input = file_get_contents($file, true);

$PATH = ".";
$CRYSTAL = "#";
$ROBOT = "@";
$SHELTER = "S";
$INFINITY = 1000000;
$DIRECTION["U"] = [-1,  0];
$DIRECTION["D"] = [ 1,  0];
$DIRECTION["L"] = [ 0, -1];
$DIRECTION["R"] = [ 0,  1];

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

function encode($positions) {
	$pos_flat = array_merge(...$positions);
	return implode("*", $pos_flat);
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

///////////////////////////////////////////////////////////////////////////

// method 1: do bfs of choices
// register the already seen configurations,
// and abort when encountering them again
// because we are looking for the shortest one

$product_of_shortest_path = 1;

foreach($data as $id => $map) {
	$robots_now = $robots[$id];
	$seen = [];
	$now_id = encode($robots_now);
	$q = [];
	$q[] = [$robots_now, 0];
	$d_old = 0;
	while(true) {
		[$robots_now, $d] = array_shift($q);
		// progress
		if($d_old < $d) {
			$d_old = $d;
			if(15 < $d) {
				printf("		Progress: d = %d\n", $d);
			}
		}
		$r_now_id = encode($robots_now);
		if(isset($seen[$r_now_id])) {
			// abort now
			continue;
		}
		// test, are all robots in shelters?
		$all_in_shelters = true;
		foreach($robots_now as $robot) {
			[$rob_r, $rob_c] = $robot;
			if($map[$rob_r][$rob_c] != $SHELTER) {
				$all_in_shelters = false;
				break;
			}
		}
		if($all_in_shelters) {
			printf("Map %d finds route with length %d\n", $id, $d);
			$product_of_shortest_path *= $d;
			break;
		}
		$seen[$r_now_id] = true;
		foreach($DIRECTION as $dir) {
			[$dx, $dy] = $dir;
			// try to move each robot in this direction
			$robots_next = $robots_now;
			foreach($robots_next as $id2 => $robot) {
				[$rob_r, $rob_c] = $robot;
				$rob_r += $dx;
				$rob_c += $dy;
				if($map[$rob_r][$rob_c] != $CRYSTAL) {
					$robots_next[$id2] = [$rob_r, $rob_c];
				}
			}
			$q[] = [$robots_next, $d +1];
		}
	}
}

printf("Result 2: %d\n", $product_of_shortest_path);

?>
