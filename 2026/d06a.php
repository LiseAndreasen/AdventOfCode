<?php

///////////////////////////////////////////////////////////////////////////
// constants

$file = './d06input.txt';
printf("File processed: %s\n", $file);
$input = file_get_contents($file, true);

///////////////////////////////////////////////////////////////////////////
// functions

function get_input($input) {
	$empty_lines = 0;
	// absorb input file, line by line
	foreach(preg_split("/((\r?\n)|(\r\n?))/", $input) as $line) {
		if(strlen($line)>0) {
			$data2 = explode("-", $line);
			$data3 = explode(",", $data2[1]);
			$data[$data2[0]] = $data3;
		} else {
			$empty_lines++;
		}
	}
	printf("%d empty lines skipped\n", $empty_lines);
	return $data;
}

// https://stackoverflow.com/questions/34034730/how-to-enable-color-for-php-cli

// example
// output red text
// php -r 'echo "\033[31m some colored text \033[0m some white text \n";'
//Examples:
//formatPrint(['blue', 'bold', 'italic','strikethrough'], "Wohoo");

// absolute value - always positive
$pos = abs($value);

function formatPrint(array $format=[],string $text = '') {
	$codes=[
		'bold'=>1,
		'italic'=>3, 'underline'=>4, 'strikethrough'=>9,
		'black'=>30,   'red'=>31,   'green'=>32,   'yellow'=>33,   
		'blue'=>34,   'magenta'=>35,   'cyan'=>36,   'white'=>37,
		'blackbg'=>40, 'redbg'=>41, 'greenbg'=>42, 'yellowbg'=>43, 
		'bluebg'=>44, 'magentabg'=>45, 'cyanbg'=>46, 'lightgreybg'=>47
	];
	$formatMap = array_map(function ($v) use ($codes) {
		return $codes[$v]; 
		}, $format);
	return "\e[".implode(';',$formatMap).'m'.$text."\e[0m";
}

function print_map($map) {
	// mark the interesting numbers with red and magenta
	$red_row = [];
	$red_column = [];
	foreach($map as $r => $row) {
		foreach($row as $c => $column) {
			$cell = $map[$r][$c];
			if(in_array($cell, [1, 2, 3, 2026])) {
				$red_row[] = $r;
				$red_column[] = $c;
			}
		}
	}

	foreach($map as $r => $row) {
		foreach($row as $c => $column) {
			$cell = $map[$r][$c];
			if(in_array($r, $red_row) || in_array($c, $red_column)) {
				if(in_array($cell, [1, 2, 3, 2026])) {
					$text1 = sprintf("%4d", $cell);
					$text2 = formatPrint(['magentabg'], $text1);
					printf("%s ", $text2);
				} else {
					$text1 = sprintf("%4d", $cell);
					$text2 = formatPrint(['redbg'], $text1);
					printf("%s ", $text2);
				}
			} else {
				printf("%4d ", $map[$r][$c]);
			}
		}
		echo "\n";
	}
	for($i=0;$i<sizeof($map[0]);$i++) {
		echo "=";
	}
	echo "\n";
}

// data structure for all connections
// both ways are included
function add_connections($data) {
	$conn = $data;
	foreach($data as $id => $line) {
		foreach($line as $cell) {
			$conn[$cell][] = $id;
		}
	}

	return $conn;
}

// corners have 2 connections, edges have 3
// peel corners and edges, until only the middle is left
function peel_grid($conn) {
	while(1 < sizeof($conn)) {
		$corners = [];
		$edges = [];
		// make list with all corners and edges
		foreach($conn as $id => $list) {
			if(sizeof($list) == 2) {
				$corners[] = $id;
			}
			if(sizeof($list) == 3) {
				$edges[] = $id;
			}
		}
		// disconnect the edges
		foreach($edges as $edge) {
			$list = $conn[$edge];
			foreach($list as $neighb) {
				$pos = array_search($edge, $conn[$neighb]);
				if($pos !== false) {
					unset($conn[$neighb][$pos]);
				}
			}
		}
		// remove the edges
		foreach($edges as $edge) {
			unset($conn[$edge]);
		}
		// remove the corners
		foreach($corners as $corner) {
			unset($conn[$corner]);
		}
	}

	// cheeky
	foreach($conn as $id => $center) {
		return $id;
	}
}

function add_cell($conn, $grid) {
	// test whether we are done
	$left_lower_corner_row = max(array_keys($grid));
	$right_lower_corner_col = max(array_keys($grid[$left_lower_corner_row]));
	$old_id = $grid[$left_lower_corner_row][$right_lower_corner_col];
	// we have reached upper or lower right corner
	if(0 < $right_lower_corner_col && sizeof($conn[$old_id]) == 2) {
		return [$grid, false];
	}
	if(0 < $left_lower_corner_row) {
		$above_old_id = $grid[$left_lower_corner_row-1][$right_lower_corner_col];
		// we have reached right edge
		if(0 < $right_lower_corner_col && sizeof($conn[$old_id]) == 3
		&& sizeof($conn[$above_old_id]) <= 3) {
			return [$grid, false];
		}
	}
	// add new cell
	if(0 < $left_lower_corner_row) {
		// not top row
		$above_new_id = $grid[$left_lower_corner_row-1][$right_lower_corner_col+1];
		$list1 = $conn[$old_id];
		$list2 = $conn[$above_new_id];
		$new_id_list = array_intersect($list1, $list2);
		$new_id = array_shift($new_id_list);
		if(sizeof($new_id_list) == 1
		&& $new_id == $grid[$left_lower_corner_row-1][$right_lower_corner_col]) {
			$new_id = array_shift($new_id_list);
		}
		$grid[$left_lower_corner_row][$right_lower_corner_col+1] = $new_id;
		return [$grid, true];
	} else {
		// top row
		$list1 = $conn[$old_id];
		foreach($list1 as $possible_new_id) {
			if($possible_new_id != $grid[$left_lower_corner_row][$right_lower_corner_col-1]
			&& sizeof($conn[$possible_new_id]) <= 3) {
				$grid[$left_lower_corner_row][$right_lower_corner_col+1] = $possible_new_id;
				return [$grid, true];
			}
		}

	}
}

function add_row($conn, $grid) {
	// test whether we are done
	$left_lower_corner_row = max(array_keys($grid));
	$right_lower_corner_col = max(array_keys($grid[$left_lower_corner_row]));
	$left_lower_corner_neighb = $grid[$left_lower_corner_row][0];
	// lower left corner?
	if(0 < $left_lower_corner_row
	&& sizeof($conn[$left_lower_corner_neighb]) == 2) {
		return [$grid, false];
	}
	
	if(0 < $left_lower_corner_row || (0 == $left_lower_corner_row
	&& $right_lower_corner_col != 1)) {
		// add 1st cell in new row
		$list1 = $conn[$left_lower_corner_neighb];
		$list2 = [$grid[$left_lower_corner_row][1]];
		if(isset($grid[$left_lower_corner_row-1][0])) {
			$list2[] = $grid[$left_lower_corner_row-1][0];
		}
		foreach($list1 as $possible_new_id) {
			if(!in_array($possible_new_id, $list2)) {
				$grid[$left_lower_corner_row+1][0] = $possible_new_id;
				break;
			}
		}
	}

	$more_cells = true;
	while($more_cells) {
		[$grid, $more_cells] = add_cell($conn, $grid);
	}
	return [$grid, true];
}

function build_grid($conn) {
	// find a corner
	foreach($conn as $id => $list) {
		if(sizeof($list) == 2) {
			$corner = $id;
			break;
		}
	}

	// start building the grid from the corner
	$grid = [];

	// choose a neighb on the right randomly
	$right_neighb = $conn[$corner][0];
	$down_neighb = $conn[$corner][1];

	$grid[0][0] = $corner;
	$grid[0][1] = $right_neighb;

	$more_rows = true;
	while($more_rows) {
		[$grid, $more_rows] = add_row($conn, $grid);
	}

	return $grid;
}

///////////////////////////////////////////////////////////////////////////
// main program

$data = get_input($input);

$conn = add_connections($data);
$center = peel_grid($conn);

printf("Result 1: %d\n", $center);

///////////////////////////////////////////////////////////////////////////

$grid = build_grid($conn);

print_map($grid);

// the rest is done manually

?>
