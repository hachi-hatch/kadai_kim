<?php
    //A1.正の整数を20個生成
    for ($i = 0; $i < 20; $i++) {
      $array_num[] = mt_rand(20, 30000);
    }

    //A2-1 データを昇順に並べ替え
    sort($array_num);

    foreach ($array_num as $n) {
      echo $n . '<br>';
    }

    //A2-2 最大値と最小値
    //最大値
    $max = max($array_num);

    //最小値
    $min = min($array_num);

    echo "最大値は{$max}、最小値は{$min}<br>";


    //A2-3 中央値

    //A2-4　平均値と標準偏差
    //平均値
    $sum = array_sum($array_num);
    $avg = $sum / count($array_num);

    echo "平均値は{$avg}です<br>";

    //A2-5　5を含むデータすべてを抽出
    echo '5が含まれるデータは以下の通りです<br>';
    foreach ($array_num as $n) {
      if (preg_match('/5/', (string)$n)) {
        echo $n . '<br>';
      }
    }
    
?>