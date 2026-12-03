<?php

///////////////////////////////////////////////////////////////////////////
// constants

$input = file_get_contents('./d03input2.txt', true);
$TREE = "#";
$GROUND = ".";

///////////////////////////////////////////////////////////////////////////
// functions

function get_input($input) {
	// absorb input file, line by line
	foreach(preg_split("/((\r?\n)|(\r\n?))/", $input) as $line) {
		if(strlen($line)>2) {
			$data[] = str_split($line);
		}
	}
	return $data;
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

function count_squares1($data) {
	global $TREE;

	$row_no = sizeof($data);
	$column_no = sizeof($data[0]);

	for($i=0;$i<$row_no-1;$i++) {
		print("p");
	}
	print("\n");

	$no_of_squares = 0;
	for($r1=0;$r1<$row_no-1;$r1++) {
		print("p");
		for($r2=$r1+1;$r2<$row_no;$r2++) {
			for($c1=0;$c1<$column_no-1;$c1++) {
				for($c2=$c1+1;$c2<$column_no;$c2++) {
					if($data[$r1][$c1] == $TREE
					&& $data[$r1][$c2] == $TREE
					&& $data[$r2][$c1] == $TREE
					&& $data[$r2][$c2] == $TREE
					&& $c2 - $c1 == $r2 - $r1) {
						$no_of_squares++;
					}
				}
			}
		}
	}
	print("\n");

	return $no_of_squares;
}

///////////////////////////////////////////////////////////////////////////
// main program

$data = get_input($input);

$no_of_squares = count_squares1($data);

printf("Result 1: %d\n", $no_of_squares);

?>
