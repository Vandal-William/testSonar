<?php

function calc($a,$b,$c,$d){
    
    $e=0;
    if($a!=null){
        if($b==1){
            if($c>0){
                $e=$a-($a*$c/100);
            }else{
                $e=$a;
            }
        }else{
            if($b==2){
                if($d){
                    $e=($a*1.2);
                }else{
                    $e=$a;
                }
            }else{
                $e=$a;
            }
        }
    }else{
        $e=0;
    }
    return $e;
}
