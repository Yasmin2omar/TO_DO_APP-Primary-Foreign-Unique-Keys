<?php 

function validateRequired($value){
    return(empty($value))?"This field is required":null;
}