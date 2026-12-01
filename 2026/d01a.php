<?php

///////////////////////////////////////////////////////////////////////////
// constants

$input = file_get_contents('./d01input2.txt', true);
$LIST_CUTOFF = 3;

///////////////////////////////////////////////////////////////////////////
// functions

function get_input($input) {
	// absorb input file, line by line
	foreach(preg_split("/((\r?\n)|(\r\n?))/", $input) as $line) {
		if(strlen($line)>0) {
			$data[] = $line;
		}
	}
	return $data;
}

///////////////////////////////////////////////////////////////////////////
// main program

$data = get_input($input);

// count occurrences
$list1 = array_count_values($data);

// find highest counts
$list2 = $list1;
rsort($list2);
$list3 = $list2;		// for part 2
$list2 = array_slice($list2, 0, $LIST_CUTOFF);
$minimum_high_count = min($list2);

// multiply item ids for these counts
$product = 1;
foreach($list1 as $id => $item) {
	if($minimum_high_count <= $item) {
		$product *= $id;
	}
}

printf("Result 1: %d\n", $product);

///////////////////////////////////////////////////////////////////////////

// find lowest counts
$list3 = array_slice($list3, - $LIST_CUTOFF);
$maximum_low_count = max($list3);

// multiply item ids for these counts
$product = 1;
foreach($list1 as $id => $item) {
	if($item <= $maximum_low_count) {
		$product *= $id;
	}
}

printf("Result 2: %d\n", $product);

?>
