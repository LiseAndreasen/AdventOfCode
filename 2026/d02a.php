<?php

///////////////////////////////////////////////////////////////////////////
// constants

$input = file_get_contents('./d02input5.txt', true);
$WAYPOINTS = str_split("roygbv");
$WAYPOINTS_NO = sizeof($WAYPOINTS);

///////////////////////////////////////////////////////////////////////////
// functions

function get_input($input) {
	// absorb input file, line by line
	foreach(preg_split("/((\r?\n)|(\r\n?))/", $input) as $line) {
		if(strlen($line)>2) {
			$data[] = $line;
		}
	}
	return $data;
}

///////////////////////////////////////////////////////////////////////////
// main program

$data = get_input($input);

// replace letters with numbered positions
foreach($WAYPOINTS as $id => $letter) {
	$data[0] = str_replace($letter, $id, $data[0]);
}
$data2 = str_split($data[0]);

$here = 0;
$step_sum = 0;

foreach($data2 as $step) {
	if($here < $step) {
		$step_sum += $step - $here;
		$here = $step;
	} else {
		$step_sum += $WAYPOINTS_NO + $step - $here;
		$here = $step;
	}
}

printf("Result 1: %d\n", $step_sum);

///////////////////////////////////////////////////////////////////////////

// count how many times each position occurs
$data3 = array_count_values($data2);
print_r($data3);

$here = 0;
$prev = $WAYPOINTS_NO;
$step_sum = 0;

// handle position 0 seperately
if(isset($data3[0])) {
	$step_sum += $data3[0] * $WAYPOINTS_NO;
}

// handle each of the remaining positions in descending order
for($i=$WAYPOINTS_NO-1;0<$i;$i--) {
	if(isset($data3[$i])) {
		$step_sum += $WAYPOINTS_NO + $i - $prev;
		$step_sum += ($data3[$i] - 1) * $WAYPOINTS_NO;
		$prev = $i;
	}
}

printf("Result 2: %d\n", $step_sum);

?>
