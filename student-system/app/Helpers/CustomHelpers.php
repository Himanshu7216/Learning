<?php

if(!function_exists('format_date')){
    function format_date($format , $date){
        $formated_date= date($format, strtotime($date));
        // echo "Date : ".$formated_date;
        return $formated_date;
    }
}

if(!function_exists('calculate_persantage')){
    function calculate_persantage($total_marks,$max_marks){
        return ($total_marks / $max_marks) * 100;
    }
}

if (!function_exists('currency')) {

    function currency($amount)
    {
        return '₹' . number_format($amount, 2);
    }
}
