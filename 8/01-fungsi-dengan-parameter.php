<?php
// mmbuat fungsi
function perkenalan($nama, $salam){
  echo $salam." ";
  echo "Perkenalkan, nama saya ".$nama."<br/>";
  echo "Senang berkenalan dengan anda<br/>";
}

// memanggil fungsi yang sudah dibuat
perkenalan("ANDRA", "Hi selamat pagi");

  echo "<hr>";

  $saya = "TATANG";
  $ucapanSalam = "Selamat pagi";
  // memanggilnya lagiS
  perkenalan($saya, $ucapanSalam);
?>