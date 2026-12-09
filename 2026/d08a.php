<?php

///////////////////////////////////////////////////////////////////////////
// constants

$file = './d08input_ex1.txt';
printf("File processed: %s\n", $file);
$input = file_get_contents($file, true);
$START_EXTENSION = 100000000000000;

///////////////////////////////////////////////////////////////////////////
// functions

function get_input($input) {
	$empty_lines = 0;
	// absorb input file, line by line
	foreach(preg_split("/((\r?\n)|(\r\n?))/", $input) as $line) {
		if(strlen($line)>0) {
			$data2 = explode(": ", $line);
			$data[$data2[0]] = $data2[1];
		} else {
			$empty_lines++;
		}
	}
	printf("%d empty lines skipped\n", $empty_lines);
	return $data;
}

///////////////////////////////////////////////////////////////////////////
// main program

$data = get_input($input);

$seed = $data["Seed"];
$start = $data["Password start"];
$length = $data["Password length"];

$string = $seed;
$N = 1;
// create string of at least length start + length
while(strlen($string) < $start + $length) {
	$string_to_add = strrev(substr($string, $N-1, $N));
	$string .= $string_to_add;
	$N++;
}

// extract length letter from string, beginning at position start
$password = substr($string, $start-1, $length);

printf("Result 1: %s\n", $password);

///////////////////////////////////////////////////////////////////////////

// this approach doesn't work!

$string = $seed;
$start += $START_EXTENSION;
$N = 1;
// create string of at least length start + length
while(strlen($string) < $start + $length) {
	// progress
	if($N % 100 == 0) {
		printf("Step %d, strlen %d\n", $N, strlen($string));
	}
	$string_to_add = strrev(substr($string, $N-1, $N));
	$string .= $string_to_add;
	$N++;
}

// extract length letter from string, beginning at position start
$password = substr($string, $start-1, $length);

printf("Result 2: %s\n", $password);

?>
