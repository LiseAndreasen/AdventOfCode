<?php

///////////////////////////////////////////////////////////////////////////
// constants

$input = file_get_contents('./d04input2.txt', true);
$UNKNOWN = "?";
$WILDCARD = "*";

///////////////////////////////////////////////////////////////////////////
// functions

function get_input($input) {
	// absorb input file, line by line
	foreach(preg_split("/((\r?\n)|(\r\n?))/", $input) as $line) {
		if(strlen($line)>0) {
			$data[] = str_split($line);
		}
	}
	return $data;
}

function find_shortest($line) {
	global $UNKNOWN, $WILDCARD;

	$line_len = sizeof($line);
	// test all instruction lengths, from 1 and up
	for($instruction_length=1;$instruction_length<=$line_len;
	$instruction_length++) {
		// test this length of instructions
		// first let all instructions be possible at all positions
		$instructions = array_fill(0, $instruction_length, $WILDCARD);
		// initiate position in line and in instructions
		$pos = 0;
		$instructions_pos = 0;
		// look at all positions in line
		while($pos < $line_len) {
			if(!($line[$pos] == $UNKNOWN)) {
				if($line[$pos] == $instructions[$instructions_pos]
				|| $WILDCARD == $instructions[$instructions_pos]) {
					// the letter in the line was actually a letter
					// and instructions matched or has a wildcard
					// so save this letter
					$instructions[$instructions_pos] = $line[$pos];
				} else {
					// test failed
					break;
				}
			}
			$pos++;
			// if necessary wrap to the beginning of the instructions
			$instructions_pos =
				($instructions_pos + 1) % $instruction_length;
		}
		if($pos == $line_len) {
			// test succeeded
			return $instruction_length;
		}
	}
}

///////////////////////////////////////////////////////////////////////////
// main program

$data = get_input($input);

// find shortest instruction for each line and sum
$shortest_sum = 0;
foreach($data as $line) {
	$shortest = find_shortest($line);
	$shortest_sum += $shortest;
}

printf("Result 1: %d\n", $shortest_sum);

///////////////////////////////////////////////////////////////////////////

// combine all lines into 1 long line
$long_line = array_merge(...$data);
$shortest = find_shortest($long_line);

printf("Result 2: %d\n", $shortest);

?>
