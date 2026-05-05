<?php
function factorial($n) {
    if ($n == 0) {
        return 1;  // normal function
    }else{
        return $n * factorial($n -1); // function will call
    }
}
echo factorial(5);
?>