<?php
// Our example array (can be indexed or associative)
$fruits = array('a' => 'apple', 'b' => 'banana', 'c' => 'cherry', 'd' => 'date');
$target_value = 'cherry';

// Use array_search to find the key/index
$index = array_search($target_value, $fruits); //

// Check if the value was found (it returns false if not found)
if ($index !== false) {
    echo "The index of '{$target_value}' is: " . $index;
} else {
    echo "Value '{$target_value}' not found in the array.";
}
?>
