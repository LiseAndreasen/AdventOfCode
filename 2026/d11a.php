<?php

///////////////////////////////////////////////////////////////////////////
// constants

$file = './d11input.txt';
printf("File processed: %s\n", $file);
$input = file_get_contents($file, true);

$ACC_BEGINNING_VALUE = 2026;
$PLUS_MINUS = 3;
$PLUS_VALUE = 4;
$MINUS_VALUE = 2;
$IF = 5;
$GTLT = 7;
$GTLT_THIS = 8;

///////////////////////////////////////////////////////////////////////////
// functions

function get_input($input) {
	$empty_lines = 0;
	// absorb input file, line by line
	foreach(preg_split("/((\r?\n)|(\r\n?))/", $input) as $line) {
		if(strlen($line)>0) {
			$data[] = explode(" ", $line);
		} else {
			$empty_lines++;
		}
	}
	printf("%d empty lines skipped\n\n", $empty_lines);
	return $data;
}

function calculate_forwards($acc, $data) {
	global $IF, $GTLT, $GTLT_THIS, $PLUS_MINUS, $PLUS_VALUE, $MINUS_VALUE;

	foreach($data as $instruction) {
		if(isset($instruction[$IF])) {
			// if included
			if($instruction[$GTLT] == "<") {
				if(!($acc < $instruction[$GTLT_THIS])) {
					continue;
				}
			} else {
				if(!($acc > $instruction[$GTLT_THIS])) {
					continue;
				}
			}
		}
		// run instruction
		if($instruction[$PLUS_MINUS] == "+") {
			$acc = $acc + $instruction[$PLUS_VALUE];
		} else {
			$acc = $instruction[$MINUS_VALUE] - $acc;
		}
	}
	return $acc;
}

///////////////////////////////////////////////////////////////////////////
// main program

$data = get_input($input);

$acc = $ACC_BEGINNING_VALUE;

$acc = calculate_forwards($acc, $data);

printf("Result 1: %d\n\n", $acc);

///////////////////////////////////////////////////////////////////////////

// do the same, but backwards

$data = array_reverse($data);

$q_step1 = [$ACC_BEGINNING_VALUE];

echo "The time is " . date("h:i:sa" . "\n");
printf("There will be %d steps\n\n", sizeof($data));

foreach($data as $id => $instruction) {
	if($id % 5 == 0) {
		echo "The time is " . date("h:i:sa" . "\n");
		printf("In step %3d, %15d items in q\n", $id, sizeof($q_step1));
	}
	$q_step0 = [];
	foreach($q_step1 as $acc_step1) {
		// run instruction
		if($instruction[$PLUS_MINUS] == "+") {
			$acc_step0 = $acc_step1 - $instruction[$PLUS_VALUE];
		} else {
			$acc_step0 = $instruction[$MINUS_VALUE] - $acc_step1;
		}
		if(isset($instruction[$IF])) {
			// if acc_step0 fits condition, keep it
			// if acc_step1 doesn't fit condition, keep it
			if($instruction[$GTLT] == "<") {
				if($acc_step0 < $instruction[$GTLT_THIS]) {
					$q_step0[$acc_step0] = $acc_step0;
				}
				if(!($acc_step1 < $instruction[$GTLT_THIS])) {
					$q_step0[$acc_step1] = $acc_step1;
				}
			} else {
				if($acc_step0 > $instruction[$GTLT_THIS]) {
					$q_step0[$acc_step0] = $acc_step0;
				}
				if(!($acc_step1 > $instruction[$GTLT_THIS])) {
					$q_step0[$acc_step1] = $acc_step1;
				}
			}
		} else {
			$q_step0[$acc_step0] = $acc_step0;
		}
	}
	$q_step1 = $q_step0;
}

printf("Result 2: %d\n", sizeof($q_step1));

?>
