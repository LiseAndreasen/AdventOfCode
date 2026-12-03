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
				if($data[$r1][$c1] != $TREE
				|| $data[$r2][$c1] != $TREE) {
					continue;
				}
				for($c2=$c1+1;$c2<$column_no;$c2++) {
					// is it a square?
					if($c2 - $c1 != $r2 - $r1) {
						continue;
					}

					if($data[$r1][$c2] != $TREE
					|| $data[$r2][$c2] != $TREE) {
						continue;
					}
					$no_of_squares++;
				}
			}
		}
	}
	print("\n");

	return $no_of_squares;
}

function count_squares2($data) {
	global $TREE;

	$row_no = sizeof($data);
	$column_no = sizeof($data[0]);

	for($i=0;$i<$row_no-1;$i++) {
		print("p");
	}
	print("\n");

	$no_of_squares = 0;
	// upper left corner
	for($r1=0;$r1<$row_no-1;$r1++) {
		print("p");
		for($c1=0;$c1<$column_no-1;$c1++) {
			// test corner 1
			if($data[$r1][$c1] != $TREE) {
				continue;
			}
			// vector
			for($r_vector=-$r1;$r_vector<$row_no-$r1;$r_vector++) {
				// -45 deg < vector <= 45 deg
				for($c_vector=max(abs($r_vector),1);$c_vector<$column_no-$c1;$c_vector++) {
					// to avoid duplicates
					$vector_slope = $r_vector / $c_vector;
					if(-1 <= $vector_slope && $vector_slope < 1) {
						// we're okay
					} else {
						continue;
					}
					
					// calculate and test other 3 corners
					// test for being within grid
					// and for being a tree
					$r2 = $r1 + $r_vector;
					$c2 = $c1 + $c_vector;
					if($data[$r2][$c2] != $TREE) {
						continue;
					}

					$r3 = $r2 + $c_vector;
					if($r3 < 0 || $row_no <= $r3) {
						continue;
					}
					$c3 = $c2 - $r_vector;
					if($c3 < 0 || $column_no <= $c3) {
						continue;
					}
					if($data[$r3][$c3] != $TREE) {
						continue;
					}

					$r4 = $r3 - $r_vector;
					if($r4 < 0 || $row_no <= $r4) {
						continue;
					}
					$c4 = $c3 - $c_vector;
					if($c4 < 0 || $column_no <= $c4) {
						continue;
					}
					if($data[$r4][$c4] != $TREE) {
						continue;
					}

					// it's a square
					$no_of_squares++;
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

echo "The time is " . date("h:i:sa" . "\n");

$no_of_squares = count_squares1($data);

echo "The time is " . date("h:i:sa" . "\n");

printf("Result 1: %d\n", $no_of_squares);

///////////////////////////////////////////////////////////////////////////

$no_of_squares = count_squares2($data);

echo "The time is " . date("h:i:sa" . "\n");

printf("Result 2: %d\n", $no_of_squares);

?>
