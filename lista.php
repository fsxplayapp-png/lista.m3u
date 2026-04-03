<?php
$api_url = "http://213.199.56.115/database/838/table/5474/8398";
$json = file_get_contents($api_url);
$data = json_decode($json, true);

echo "#EXTM3U\n";

foreach($data['results'] as $item){
    echo '#EXTINF:-1 group-title="'.$item['Categoria'].'",'.$item['Nome']."\n";
    echo $item['URL']."\n";
}
?>