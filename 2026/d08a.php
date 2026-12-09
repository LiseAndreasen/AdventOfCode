<?php

///////////////////////////////////////////////////////////////////////////
// constants

$file = './d08input.txt';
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

// inspired by
// https://www.reddit.com/r/adventofcode/comments/1yfzghu/2026_day_8_word_pass/

// seed is at position 0 - <length of seed>
// at position <length of seed> will be the 1st letter of the seed
// arrived here in the 1st step
// STTTT			(seed)
// STTTTS
// 2nd step:
// TRSTTT
// TRSTTTSR
// 3rd step:
// TTXYZTTT
// TTXYZTTTZYX
// after N steps the string will have length
// <length of seed> + sum(1-N)
// trying to work backwards from position p
// we need <length of seed> + sum(1-(N-1)) < p <= <length of seed> + sum(1-N)

// let's try to find p = <length of seed> + sum(1-N)
// if this N isn't an integer, round N up

// p = los + sum(1-N)
// p = los + N(N+1)/2
// 2p = 2los + N^2 + N
// 0 = N^2 + N + 2los - 2p

function find_N($los, $p) {
	return ceil((- 1 + pow(8 * ($p + 1 - $los) + 1, 0.5)) / 2);
}

// next find how much of the string was here after the Nth step
function find_previous_string_length($los, $N) {
	return $los + $N * ($N + 1) / 2;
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

$seed_arr = str_split($seed);
$string = $seed;
$start += $START_EXTENSION;
$los = strlen($seed);

$password = "";

for($p=$start-1;$p<$start+$length-1;$p++) {
	$letter_pos_abs = $p;
	$N = find_N($los, $letter_pos_abs);
	while($los <= $letter_pos_abs) {
		$fpsl = find_previous_string_length($los, $N-1);
		// position in the new part of the string
		$letter_pos = $letter_pos_abs - $fpsl;
		// remember this new bit was reversed
		$letter_pos_reversed = $N - $letter_pos - 1;
		// this letter originally had this position
		$letter_pos_org = $N - 1 + $letter_pos_reversed;
		// prepare for the next time through the loop
		$N = find_N($los, $letter_pos_org);
		$letter_pos_abs = $letter_pos_org;
	}
	// letter found
	$password .= $seed_arr[$letter_pos_org];
}

printf("Result 2: %s\n", $password);

?>
