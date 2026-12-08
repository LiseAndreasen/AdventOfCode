<?php

///////////////////////////////////////////////////////////////////////////
// constants

$file = './d07input.txt';
printf("File processed: %s\n", $file);
$input = file_get_contents($file, true);

$AT_FROM_BETWEEN = 0;
$AT = "a";
$FROM = "f";
$BETWEEN = "b";
$THE_REST = 1;
$ME = 1;
// at
$X = 2;
$Y = 3;
// from
$DX = 2;
$DY = 3;
$FROM1 = 4;
// between
$BETWEEN1 = 2;
$BETWEEN2 = 3;

///////////////////////////////////////////////////////////////////////////
// functions

function get_input($input) {
	global $AT, $FROM, $BETWEEN;

	$empty_lines = 0;
	$lines = 0;
	// absorb input file, line by line
	foreach(preg_split("/((\r?\n)|(\r\n?))/", $input) as $line) {
		if(strlen($line)>0) {
			if(preg_match('/([A-Z]+) is at (\d+),(\d+)/', $line, $matches)) {
				$data[$matches[1]][] = [$AT, $matches];
			}
			if(preg_match('/([A-Z]+) is ([+-]\d+),([+-]\d+) from ([A-Z]+)/', $line, $matches)) {
				$data[$matches[1]][] = [$FROM, $matches];
			}
			if(preg_match('/([A-Z]+) is between ([A-Z]+) and ([A-Z]+)/', $line, $matches)) {
				$data[$matches[1]][] = [$BETWEEN, $matches];
			}
			$lines++;
		} else {
			$empty_lines++;
		}
	}
	printf("%d lines handled\n", $lines);
	printf("%d empty lines skipped\n", $empty_lines);
	return $data;
}

function print_map($map) {
	foreach($map as $r => $row) {
		foreach($map[0] as $c => $column) {
			printf("%8.1f ", $map[$r][$c]);
		}
		echo "\n";
	}
	for($i=0;$i<sizeof($map[0]);$i++) {
		echo "=";
	}
	echo "\n";
}

/*
X is at 123,456
	means that location X is at coordinates 123,456.
Y is -2,+8 from X
	means that location Y's coordinates can be found by starting at
	location X and then going -2,+8 from there. (So, if X were at 123,456,
	then Y would be at 121,464.)
Z is between X and Y
	means that location Z is exactly halfway between locations X and Y.
	(So, if X were at 123,456 and Y were at 121,464, then Z would be at 122,460.)
*/
function find($data, $start) {
	global $AT_FROM_BETWEEN, $AT, $FROM, $BETWEEN, $THE_REST, $X, $Y,
		$FROM1, $DX, $DY, $BETWEEN1, $BETWEEN2;

	// assume there's always at least 1 formula for the start
	foreach($data[$start] as $data_point) {
		$my_pos = $data_point[$THE_REST];
		switch($data_point[$AT_FROM_BETWEEN]) {
			case $AT:
				return $my_pos;
				break;
			case $FROM:
				$other_pos = find($data, $my_pos[$FROM1]);
				$constructed_pos = [$AT, $start, $other_pos[$X] + $my_pos[$DX],
					$other_pos[$Y] + $my_pos[$DY]];
				return $constructed_pos;
				break;
			case $BETWEEN:
				$other_pos1 = find($data, $my_pos[$BETWEEN1]);
				$other_pos2 = find($data, $my_pos[$BETWEEN2]);
				$constructed_pos = [$AT, $start, ($other_pos1[$X] + $other_pos2[$X]) / 2,
					($other_pos1[$Y] + $other_pos2[$Y]) / 2];
				return $constructed_pos;
				break;
		}
	}

	// in case nothing was found on this path
	// apparently never happens
	return false;
}

///////////////////////////////////////////////////////////////////////////
// main program

$data = get_input($input);

$shovel_pos = find($data, "SHOVEL");

printf("Result 1: %d,%d\n", $shovel_pos[$X], $shovel_pos[$Y]);

?>
