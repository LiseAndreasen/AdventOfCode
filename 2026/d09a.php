<?php

///////////////////////////////////////////////////////////////////////////
// constants

$file = './d09input_ex1.txt';
printf("File processed: %s\n", $file);
$input = file_get_contents($file, true);

$OBSTRUCTION = "#";
$DAMAGED = ".";
$VERTICAL = "|";
$HORIZONTAL = "-";
$BELOW_RIGHT = "F";
$BELOW_LEFT = "7";
$ABOVE_RIGHT = "L";
$ABOVE_LEFT = "J";
// the below group expects to connect below etc.
$BELOW_GROUP = [$VERTICAL, $BELOW_LEFT, $BELOW_RIGHT];
$RIGHT_GROUP = [$HORIZONTAL, $BELOW_RIGHT, $ABOVE_RIGHT];
$LEFT_GROUP = [$HORIZONTAL, $BELOW_LEFT, $ABOVE_LEFT];
$ABOVE_GROUP = [$VERTICAL, $ABOVE_LEFT, $ABOVE_RIGHT];
// the not below group can't connect below etc.
$BELOW_NOT_GROUP = [$OBSTRUCTION, $HORIZONTAL, $ABOVE_RIGHT, $ABOVE_LEFT];
$RIGHT_NOT_GROUP = [$OBSTRUCTION, $VERTICAL, $ABOVE_LEFT, $BELOW_LEFT];
$LEFT_NOT_GROUP = [$OBSTRUCTION, $VERTICAL, $ABOVE_RIGHT, $BELOW_RIGHT];
$ABOVE_NOT_GROUP = [$OBSTRUCTION, $HORIZONTAL, $BELOW_LEFT, $BELOW_RIGHT];

$INFINITY = 1000000;

///////////////////////////////////////////////////////////////////////////
// functions

function get_input($input) {
	$empty_lines = 0;
	// absorb input file, line by line
	foreach(preg_split("/((\r?\n)|(\r\n?))/", $input) as $line) {
		if(strlen($line)>0) {
			$data[] = str_split($line);
		} else {
			$empty_lines++;
		}
	}
	printf("%d empty lines skipped\n", $empty_lines);
	return $data;
}

// add extra space around the map
function fillup($map) {
	global $OBSTRUCTION;

	$h = sizeof($map);
	$w = sizeof($map[0]);

	for($c=-1;$c<=$w;$c++) {
		$map[-1][$c] = $OBSTRUCTION;
		$map[$h][$c] = $OBSTRUCTION;
	}
	for($r=-1;$r<=$h;$r++) {
		$map[$r][-1] = $OBSTRUCTION;
		$map[$r][$w] = $OBSTRUCTION;
		ksort($map[$r]);
	}
	ksort($map);
	return $map;
}

function print_map($map) {
	foreach($map as $r => $row) {
		foreach($map[0] as $c => $column) {
			echo $map[$r][$c];
		}
		echo "\n";
	}
	for($i=0;$i<sizeof($map[0]);$i++) {
		echo "=";
	}
	echo "\n";
}

function fill_in($board) {
	global $OBSTRUCTION, $DAMAGED, $VERTICAL, $HORIZONTAL,
		$BELOW_RIGHT, $BELOW_LEFT, $ABOVE_RIGHT, $ABOVE_LEFT,
		$ABOVE_GROUP, $BELOW_GROUP, $LEFT_GROUP, $RIGHT_GROUP,
		$ABOVE_NOT_GROUP, $BELOW_NOT_GROUP, $LEFT_NOT_GROUP, $RIGHT_NOT_GROUP;

	$h = sizeof($board) - 2;
	$w = sizeof($board[0]) - 2;

	for($r=0;$r<$h;$r++) {
		for($c=0;$c<$w;$c++) {
			// fix damaged trace, if possible
			if($board[$r][$c] != $DAMAGED) {
				continue;
			}
			$above = $board[$r-1][$c];
			$below = $board[$r+1][$c];
			$left = $board[$r][$c-1];
			$right = $board[$r][$c+1];
			// 1: true
			// the cases where it has to go a certain way
			if(in_array($above, $BELOW_GROUP) && in_array($below, $ABOVE_GROUP)) {
				$board[$r][$c] = $VERTICAL;
				continue;
			}
			if(in_array($above, $BELOW_GROUP) && in_array($left, $RIGHT_GROUP)) {
				$board[$r][$c] = $ABOVE_LEFT;
				continue;
			}
			if(in_array($above, $BELOW_GROUP) && in_array($right, $LEFT_GROUP)) {
				$board[$r][$c] = $ABOVE_RIGHT;
				continue;
			}
			if(in_array($below, $ABOVE_GROUP) && in_array($left, $RIGHT_GROUP)) {
				$board[$r][$c] = $BELOW_LEFT;
				continue;
			}
			if(in_array($below, $ABOVE_GROUP) && in_array($right, $LEFT_GROUP)) {
				$board[$r][$c] = $BELOW_RIGHT;
				continue;
			}
			if(in_array($left, $RIGHT_GROUP) && in_array($right, $LEFT_GROUP)) {
				$board[$r][$c] = $HORIZONTAL;
				continue;
			}
			// the cases where it can't go the other way
			if(in_array($above, $BELOW_NOT_GROUP) && in_array($below, $ABOVE_NOT_GROUP)) {
				$board[$r][$c] = $HORIZONTAL;
				continue;
			}
			if(in_array($above, $BELOW_NOT_GROUP) && in_array($left, $RIGHT_NOT_GROUP)) {
				$board[$r][$c] = $BELOW_RIGHT;
				continue;
			}
			if(in_array($above, $BELOW_NOT_GROUP) && in_array($right, $LEFT_NOT_GROUP)) {
				$board[$r][$c] = $BELOW_LEFT;
				continue;
			}
			if(in_array($below, $ABOVE_NOT_GROUP) && in_array($left, $RIGHT_NOT_GROUP)) {
				$board[$r][$c] = $ABOVE_RIGHT;
				continue;
			}
			if(in_array($below, $ABOVE_NOT_GROUP) && in_array($right, $LEFT_NOT_GROUP)) {
				$board[$r][$c] = $ABOVE_LEFT;
				continue;
			}
			if(in_array($left, $RIGHT_NOT_GROUP) && in_array($right, $LEFT_NOT_GROUP)) {
				$board[$r][$c] = $VERTICAL;
				continue;
			}
		}
	}

	// count how many damaged traces are still left
	$arr2 = array_merge(...$board);
	$arr3 = array_count_values($arr2);
	if(isset($arr3[$DAMAGED])) {
		$no = $arr3[$DAMAGED];
	} else {
		$no = 0;
	}

	return [$board, $no];
}

function count_traces($board) {
	global $OBSTRUCTION, $DAMAGED, $VERTICAL, $HORIZONTAL,
		$BELOW_RIGHT, $BELOW_LEFT, $ABOVE_RIGHT, $ABOVE_LEFT;

	$h = sizeof($board) - 2;
	$w = sizeof($board[0]) - 2;

	$sum = 0;
	for($r=0;$r<$h;$r++) {
		for($c=0;$c<$w;$c++) {
			switch($board[$r][$c]) {
				case $OBSTRUCTION:
				case $DAMAGED:
					$cost = 0;
					break;
				case $VERTICAL:
					$cost = 2;
					break;
				case $HORIZONTAL:
					$cost = 3;
					break;
				case $BELOW_RIGHT:
					$cost = 5;
					break;
				case $BELOW_LEFT:
					$cost = 7;
					break;
				case $ABOVE_RIGHT:
					$cost = 11;
					break;
				case $ABOVE_LEFT:
					$cost = 13;
					break;
			}
			$cost = $cost * (1 + $r + 1000 * $c);
			$sum += $cost;
		}
	}
	return $sum;
}

///////////////////////////////////////////////////////////////////////////
// main program

$data = fillup(get_input($input));

$filled_in_board = $data;
$damaged_traces_before = $INFINITY;
$damaged_traces = $INFINITY / 2;
while($damaged_traces < $damaged_traces_before) {
	$damaged_traces_before = $damaged_traces;
	[$filled_in_board, $damaged_traces] = fill_in($filled_in_board);
}

$cost = count_traces($filled_in_board);

printf("Result 1: %d\n", $cost);

?>
