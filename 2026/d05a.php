<?php

///////////////////////////////////////////////////////////////////////////
// constants

$input = file_get_contents('./d05input2.txt', true);
$ROUNDS = 3;
$MAXIMUM_DISPLAY = 9999;

///////////////////////////////////////////////////////////////////////////
// functions

function get_input($input) {
	// absorb input file, line by line
	foreach(preg_split("/((\r?\n)|(\r\n?))/", $input) as $line) {
		if(strlen($line)>0) {
			$data = explode(" ", $line);
		}
	}
	// now remove [ and ]
	foreach($data as $id => $formula) {
		$data[$id] = str_replace("[", "", str_replace("]", "", $formula));
	}
	return $data;
}

// A, *A, /A, A->B, oct, bksp
function calculate($no, $formula) {
	if(strcmp($formula, "oct") == 0) {
		return decoct($no);
	}
	if(strcmp($formula, "bksp") == 0) {
		return floor($no / 10);
	}
	if(strpos($formula, "*") !== false) {
		$components = explode("*", $formula);
		return (int) $no * (int) $components[1];
	}
	if(strpos($formula, "/") !== false) {
		$components = explode("/", $formula);
		return floor($no / $components[1]);
	}
	if(strpos($formula, "->") !== false) {
		$components = explode("->", $formula);
		return (int) str_replace($components[0], $components[1], $no);
	}
	// it's just a digit
	return (int) ($no . $formula);
}

///////////////////////////////////////////////////////////////////////////
// tests

/*
printf("%d oct = %d\n", 123, calculate(123, "oct"));		// 173
printf("%d bksp = %d\n", 26, calculate(26, "bksp"));		// 2
printf("%d *11 = %d\n", 123, calculate(123, "*11"));		// 1353
printf("%d /7 = %d\n", 118, calculate(118, "/7"));			// 16
printf("%d 1->8 = %d\n", 101, calculate(101, "1->8"));		// 808
printf("%d 3 = %d\n", 0, calculate(0, "3"));				// 3
*/

///////////////////////////////////////////////////////////////////////////
// main program

$data = get_input($input);

// initially the display shows 0
$all_num[0] = 0;

// do ROUNDS rounds
// in each round add to the possible numbers
for($i=0;$i<$ROUNDS;$i++) {
	// combine all numbers already reached with all formulas
	foreach($all_num as $num) {
		foreach($data as $formula) {
			$new_num = calculate($num, $formula);
			$all_num[$new_num] = $new_num;
		}
	}
}

printf("Result 1: %d\n", array_sum($all_num));

///////////////////////////////////////////////////////////////////////////

// initially the display shows 0
$all_num = [];
$all_num[0] = 0;

$all_num_len = 0;
$all_num_len_new = sizeof($all_num);
// do a process where numbers are added to the array of possible numbers
// keep going until no new numbers are added
while($all_num_len < $all_num_len_new) {
	$all_num_len = $all_num_len_new;
	foreach($all_num as $num) {
		foreach($data as $formula) {
			$new_num = calculate($num, $formula);
			if($new_num <= $MAXIMUM_DISPLAY) {
				$all_num[$new_num] = $new_num;
			}
		}
	}
	$all_num_len_new = sizeof($all_num);
}

printf("Result 2: %d\n", array_sum($all_num));

?>
