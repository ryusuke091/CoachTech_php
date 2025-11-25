<?php
function judgement($score1, $score2, $score3){
    $total = $score1 + $score2 + $score3;
    if($total > 210){
        echo "合計点は" . $total . "なので合格です";
    }else{
        echo "合計点は" . $total . "なので不合格です";
    }
}
judgement(70, 70, 71);